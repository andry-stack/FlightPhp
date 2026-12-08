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

    /**
     * Récupère les commandes avec pagination
     */
    public function paginate(int $page = 1, int $perPage = 10, ?int $userId = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT c.*, cl.nom as client_nom, cl.prenom as client_prenom, u.nom as vendeur_nom
                FROM {$this->table} c
                LEFT JOIN clients cl ON c.client_id = cl.id
                LEFT JOIN users u ON c.utilisateur_id = u.id
                WHERE c.deleted_at IS NULL";
        
        $params = [];
        
        // Filtrer par utilisateur si spécifié (contrôle de propriété)
        if ($userId !== null) {
            $sql .= " AND c.utilisateur_id = ?";
            $params[] = $userId;
        }
        
        $sql .= " ORDER BY c.date_commande DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE deleted_at IS NULL";
        if ($userId !== null) {
            $countSql .= " AND utilisateur_id = ?";
        }
        $total = $this->db->fetchField($countSql, $userId !== null ? [$userId] : []);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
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
                $stockSql = "UPDATE articles SET stock = stock - ? WHERE id = ? AND stock >= ?";
                $this->db->runQuery($stockSql, [$line['quantite'], $line['article_id'], $line['quantite']]);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour le statut d'une commande
     */
    public function updateStatus(int $id, string $status): bool
    {
        $sql = "UPDATE {$this->table} SET statut = ? WHERE {$this->primaryKey} = ?";
        $statement = $this->db->runQuery($sql, [$status, $id]);
        return $statement->rowCount() > 0;
    }

    /**
     * Annule une commande et restaure le stock
     */
    public function cancel(int $id): bool
    {
        try {
            $this->db->beginTransaction();
            
            // Récupérer les lignes
            $linesSql = "SELECT article_id, quantite FROM lignes_commande WHERE commande_id = ?";
            $lines = $this->db->fetchAll($linesSql, [$id]);
            
            // Restaurer le stock
            foreach ($lines as $line) {
                $stockSql = "UPDATE articles SET stock = stock + ? WHERE id = ?";
                $this->db->runQuery($stockSql, [$line['quantite'], $line['article_id']]);
            }
            
            // Mettre à jour le statut
            $this->updateStatus($id, 'annulee');
            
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
    public function getSalesStats(string $period = 'day'): array
    {
        $dateCondition = match($period) {
            'day' => "DATE(date_commande) = DATE('now')",
            'month' => "strftime('%Y-%m', date_commande) = strftime('%Y-%m', 'now')",
            default => "1=1"
        };
        
        $sql = "SELECT 
                    COUNT(*) as nb_commandes,
                    COALESCE(SUM(total_ht), 0) as total_ht,
                    COALESCE(SUM(total_ttc), 0) as total_ttc
                FROM {$this->table}
                WHERE statut != 'annulee' 
                AND deleted_at IS NULL
                AND $dateCondition";
        
        $stats = $this->fetchOne($sql);
        if ($stats === null) {
            throw new \UnexpectedValueException('Les statistiques de ventes sont introuvables.');
        }

        return $stats;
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
}
