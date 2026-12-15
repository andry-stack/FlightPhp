<?php

namespace app\models;

/**
 * Modèle pour la gestion des commandes
 * Auteur : andry-stack (ETU 4371)
 */
class OrderModel extends Model
{
    protected string $table = 'commandes';
    protected bool $softDelete = true;

    // Liste des statuts autorisés pour validation
    public const STATUTS_AUTORISES = ['en_attente', 'en_cours', 'payee', 'annulee'];

    /**
     * Récupère les commandes avec pagination
     */
    public function paginate(
        int $page = 1,
        int $perPage = 10,
        ?int $userId = null,
        string $period = 'all',
        string $status = 'all',
        string $search = '',
        string $filter = 'all'
    ): array
    {
        $page = max(1, $page);
        $perPage = min(100, max(1, $perPage));
        $offset = ($page - 1) * $perPage;

        [$where, $params] = $this->buildFilters($userId, $period, $status, $search, $filter);
        $sql = "SELECT c.*, cl.nom as client_nom, cl.prenom as client_prenom, u.nom as vendeur_nom,
                       u.prenom as vendeur_prenom
                FROM {$this->table} c
                LEFT JOIN clients cl ON c.client_id = cl.id
                LEFT JOIN users u ON c.utilisateur_id = u.id
                WHERE {$where}
                ORDER BY c.date_commande DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);

        [$where, $countParams] = $this->buildFilters($userId, $period, $status, $search, $filter);
        $totals = $this->fetchOne(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(c.total_ht), 0) AS total_ht,
                    COALESCE(SUM(c.total_ttc), 0) AS total_ttc
             FROM {$this->table} c
             LEFT JOIN clients cl ON c.client_id = cl.id
             WHERE {$where}",
            $countParams
        );
        if ($totals === null) {
            throw new \UnexpectedValueException('Les totaux des commandes sont introuvables.');
        }

        return [
            'data' => $data,
            'total' => (int) $totals['total'],
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => (int) ceil((int) $totals['total'] / $perPage),
            'total_ht' => (float) $totals['total_ht'],
            'total_ttc' => (float) $totals['total_ttc']
        ];
    }

    public function findLate(?int $userId = null): array
    {
        $sql = "SELECT c.id, c.date_commande, c.statut
                FROM {$this->table} c
                WHERE c.deleted_at IS NULL
                  AND c.statut = 'en_cours'
                  AND c.date_commande < datetime('now', '-48 hours')";
        $params = [];

        if ($userId !== null) {
            $sql .= ' AND c.utilisateur_id = ?';
            $params[] = $userId;
        }

        $sql .= ' ORDER BY c.date_commande ASC';

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Récupère une commande avec ses lignes
     */
    public function findWithLines(int $id): ?array
    {
        $sql = "SELECT c.*, cl.nom as client_nom, cl.prenom as client_prenom, 
                       cl.email as client_email, cl.telephone as client_telephone,
                       u.nom as vendeur_nom, u.prenom as vendeur_prenom
                FROM {$this->table} c
                LEFT JOIN clients cl ON c.client_id = cl.id
                LEFT JOIN users u ON c.utilisateur_id = u.id
                WHERE c.id = ? AND c.deleted_at IS NULL";
        
        $order = $this->fetchOne($sql, [$id]);
        
        if (!$order) {
            return null;
        }
        
        // Récupérer les lignes
        $linesSql = "SELECT lc.*, a.reference, a.nom as article_nom, a.prix_vente
                    FROM lignes_commande lc
                    LEFT JOIN articles a ON lc.article_id = a.id
                    WHERE lc.commande_id = ?
                    ORDER BY lc.id";
        
        $order['lignes'] = $this->db->fetchAll($linesSql, [$id]);
        
        return $order;
    }

    /**
     * Crée une commande avec ses lignes (transaction)
     */
    public function createWithLines(array $orderData, array $lines): int
    {
        try {
            $this->db->beginTransaction();
            
            // Calculer le total
            $totalHt = 0;
            foreach ($lines as $line) {
                $totalHt += $line['quantite'] * $line['prix_unitaire_ht'];
            }
            
            $tva = $totalHt * 0.20; // TVA 20%
            $totalTtc = $totalHt + $tva;
            
            // Insérer la commande
            $orderSql = "INSERT INTO {$this->table} 
                        (client_id, utilisateur_id, total_ht, total_tva, total_ttc, statut) 
                        VALUES (?, ?, ?, ?, ?, ?)";
            
            $this->db->runQuery($orderSql, [
                $orderData['client_id'],
                $orderData['utilisateur_id'],
                $totalHt,
                $tva,
                $totalTtc,
                $orderData['statut'] ?? 'en_cours'
            ]);
            
            $orderId = (int) $this->db->lastInsertId();
            
            // Insérer les lignes et mettre à jour le stock
            $lineSql = "INSERT INTO lignes_commande 
                        (commande_id, article_id, quantite, prix_unitaire_ht, total_ht) 
                        VALUES (?, ?, ?, ?, ?)";
            
            foreach ($lines as $line) {
                $lineTotal = $line['quantite'] * $line['prix_unitaire_ht'];
                
                $this->db->runQuery($lineSql, [
                    $orderId,
                    $line['article_id'],
                    $line['quantite'],
                    $line['prix_unitaire_ht'],
                    $lineTotal
                ]);
                
                // Baisser le stock
                $stockSql = "UPDATE articles SET stock = stock - ?
                             WHERE id = ? AND stock >= ? AND deleted_at IS NULL";
                $stockUpdate = $this->db->runQuery($stockSql, [
                    $line['quantite'],
                    $line['article_id'],
                    $line['quantite']
                ]);
                if ($stockUpdate->rowCount() !== 1) {
                    throw new \DomainException('Le stock a changé pendant la création de la commande.');
                }
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour le statut d'une commande avec contrôle de transition et historique
     */
    public function updateStatus(int $id, string $status, string $userRole, int $userId): bool
    {
        $this->db->beginTransaction();

        try {
            // Récupérer le statut actuel
            $order = $this->fetchOne(
                "SELECT statut FROM {$this->table} WHERE id = ? AND deleted_at IS NULL",
                [$id]
            );

            if ($order === null) {
                $this->db->rollBack();
                return false;
            }

            $oldStatus = $order['statut'];

            // Vérifier si la transition est autorisée
            if (!\app\models\OrderStatusHistory::canTransition($oldStatus, $status, $userRole)) {
                $this->db->rollBack();
                return false;
            }

            // Mettre à jour le statut
            $sql = "UPDATE {$this->table} SET statut = ? WHERE {$this->primaryKey} = ?";
            $statement = $this->db->runQuery($sql, [$status, $id]);

            if ($statement->rowCount() === 0) {
                $this->db->rollBack();
                return false;
            }

            // Enregistrer dans l'historique
            $historyModel = new \app\models\OrderStatusHistory();
            $historyModel->recordTransition($id, $oldStatus, $status, $userId);

            $this->db->commit();
            return true;

        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Annule une commande et restaure le stock
     */
    public function cancel(int $id): bool
    {
        try {
            $this->db->beginTransaction();

            $order = $this->fetchOne(
                "SELECT statut FROM {$this->table} WHERE id = ? AND deleted_at IS NULL",
                [$id]
            );
            if ($order === null || $order['statut'] !== 'en_cours') {
                $this->db->rollBack();
                return false;
            }
            
            // Récupérer les lignes
            $linesSql = "SELECT article_id, quantite FROM lignes_commande WHERE commande_id = ?";
            $lines = $this->db->fetchAll($linesSql, [$id]);
            
            // Restaurer le stock
            foreach ($lines as $line) {
                $stockSql = "UPDATE articles SET stock = stock + ? WHERE id = ?";
                $this->db->runQuery($stockSql, [$line['quantite'], $line['article_id']]);
            }
            
            $statusUpdate = $this->db->runQuery(
                "UPDATE {$this->table} SET statut = 'annulee' WHERE id = ? AND statut = 'en_cours' AND deleted_at IS NULL",
                [$id]
            );
            if ($statusUpdate->rowCount() !== 1) {
                throw new \DomainException('La commande a déjà été modifiée.');
            }
            
            $this->db->commit();
            return true;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Récupère les statistiques de ventes
     */
    public function getSalesStats(string $period = 'day', ?int $userId = null): array
    {
        [$where, $params] = $this->buildFilters($userId, $period, 'active', '');
        $sql = "SELECT 
                    COUNT(*) AS nb_commandes,
                    COALESCE(SUM(c.total_ht), 0) AS total_ht,
                    COALESCE(SUM(c.total_ttc), 0) AS total_ttc
                FROM {$this->table} c
                LEFT JOIN clients cl ON c.client_id = cl.id
                WHERE {$where}";
        
        $stats = $this->fetchOne($sql, $params);
        if ($stats === null) {
            throw new \UnexpectedValueException('Les statistiques de ventes sont introuvables.');
        }

        return $stats;
    }

    public function getPendingOrdersCount(?int $userId = null): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE statut = 'en_cours' AND deleted_at IS NULL";
        $params = [];
        if ($userId !== null) {
            $sql .= ' AND utilisateur_id = ?';
            $params[] = $userId;
        }

        return (int) $this->db->fetchField($sql, $params);
    }

    private function buildFilters(
        ?int $userId,
        string $period,
        string $status,
        string $search,
        string $filter = 'all'
    ): array
    {
        $where = ['c.deleted_at IS NULL'];
        $params = [];

        if ($userId !== null) {
            $where[] = 'c.utilisateur_id = ?';
            $params[] = $userId;
        }

        switch ($period) {
            case 'day':
                $where[] = "date(c.date_commande) = date('now')";
                break;
            case 'week':
                $where[] = "date(c.date_commande) BETWEEN date('now', '-6 days') AND date('now')";
                break;
            case 'month':
                $where[] = "strftime('%Y-%m', c.date_commande) = strftime('%Y-%m', 'now')";
                break;
            case 'year':
                $where[] = "strftime('%Y', c.date_commande) = strftime('%Y', 'now')";
                break;
            case 'all':
            default:
                break;
        }

        if ($status === 'active') {
            $where[] = "c.statut != 'annulee'";
        } elseif (in_array($status, ['en_cours', 'payee', 'annulee'], true)) {
            $where[] = 'c.statut = ?';
            $params[] = $status;
        }

        if ($filter === 'late') {
            $where[] = "c.statut = 'en_cours'";
            $where[] = "c.date_commande < datetime('now', '-48 hours')";
        }

        $search = trim($search);
        if ($search !== '') {
            $where[] = '(cl.nom LIKE ? OR cl.prenom LIKE ? OR CAST(c.id AS TEXT) LIKE ?)';
            $term = '%' . $search . '%';
            array_push($params, $term, $term, $term);
        }

        return [implode(' AND ', $where), $params];
    }

    /**
     * Vérifie si une commande appartient à un utilisateur
     */
    public function belongsToUser(int $orderId, int $userId): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE id = ? AND utilisateur_id = ? AND deleted_at IS NULL";
        return $this->db->fetchField($sql, [$orderId, $userId]) > 0;
    }

    // Signatures finales pour l'API (socle 0)
    public function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $where = ['c.deleted_at IS NULL'];
        $params = [];

        if ($statut !== null) {
            $where[] = 'c.statut = ?';
            $params[] = $statut;
        }

        $sql = "SELECT c.* FROM {$this->table} c WHERE " . implode(' AND ', $where) . " ORDER BY c.id DESC";
        if ($limite !== null) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limite;
            $params[] = $decalage;
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function compter(?string $statut = null): int
    {
        $where = ['deleted_at IS NULL'];
        $params = [];

        if ($statut !== null) {
            $where[] = 'statut = ?';
            $params[] = $statut;
        }

        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE " . implode(' AND ', $where);
        return (int) $this->db->fetchField($sql, $params);
    }

    public function trouver(int $id): ?array
    {
        return $this->fetchOne("SELECT * FROM {$this->table} WHERE id = ? AND deleted_at IS NULL", [$id]);
    }

    public function creer(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (client_id, utilisateur_id, total_ht, total_tva, total_ttc, statut) VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->runQuery($sql, [
            $data['client_id'],
            $data['utilisateur_id'],
            $data['total_ht'] ?? 0,
            $data['total_tva'] ?? 0,
            $data['total_ttc'] ?? 0,
            $data['statut'] ?? 'en_cours'
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function modifier(int $id, array $data): bool
    {
        $set = [];
        $params = [];
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $set[] = "$key = ?";
                $params[] = $value;
            }
        }
        if (empty($set)) {
            return false;
        }
        $params[] = $id;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE id = ? AND deleted_at IS NULL";
        $statement = $this->db->runQuery($sql, $params);
        return $statement->rowCount() > 0;
    }

    public function supprimer(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET deleted_at = datetime('now') WHERE id = ? AND deleted_at IS NULL";
        $statement = $this->db->runQuery($sql, [$id]);
        return $statement->rowCount() > 0;
    }

    public function valider(array $data): array
    {
        $erreurs = [];

        // client_id obligatoire
        if (!isset($data['client_id']) || $data['client_id'] === '' || $data['client_id'] === null) {
            $erreurs['client_id'] = 'client : obligatoire';
        }

        // montant (total_ht) : entier positif
        if (isset($data['total_ht'])) {
            if (!is_numeric($data['total_ht']) || $data['total_ht'] < 0) {
                $erreurs['total_ht'] = 'total_ht : entier positif attendu';
            }
        }

        // statut : doit être dans la liste autorisée
        if (isset($data['statut']) && $data['statut'] !== '') {
            if (!in_array($data['statut'], self::STATUTS_AUTORISES, true)) {
                $erreurs['statut'] = 'statut : valeur non autorisée (' . implode(', ', self::STATUTS_AUTORISES) . ')';
            }
        }

        // date_commande : format AAAA-MM-JJ
        if (isset($data['date_commande']) && $data['date_commande'] !== '') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date_commande'])) {
                $erreurs['date_commande'] = 'date_commande : format AAAA-MM-JJ attendu';
            }
        }

        return $erreurs;
    }
}
