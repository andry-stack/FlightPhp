<?php

namespace app\models;

/**
 * Modèle pour la gestion des clients
 * Auteur : Ranton1704 (ETU 4242)
 */
class CustomerModel extends Model
{
    protected string $table = 'clients';
    protected bool $softDelete = true;

    /**
     * Récupère la liste des clients avec pagination, tri et filtres
     */
    public function paginate(int $page = 1, int $perPage = 10, ?string $sortBy = null, ?string $sortOrder = null, ?string $search = null, ?string $filterVille = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL";
        $params = [];
        
        // Filtre ville
        if ($filterVille) {
            $sql .= " AND ville LIKE ?";
            $params[] = '%' . $filterVille . '%';
        }
        
        // Recherche
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $sql .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?)";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Tri
        $sortBy = $sortBy ?? 'nom';
        $sortOrder = strtoupper($sortOrder ?? 'ASC');
        if (!in_array($sortOrder, ['ASC', 'DESC'], true)) {
            $sortOrder = 'ASC';
        }
        $allowedColumns = ['nom', 'prenom', 'email', 'ville', 'created_at'];
        if (in_array($sortBy, $allowedColumns)) {
            $sql .= " ORDER BY $sortBy $sortOrder";
        } else {
            $sql .= " ORDER BY nom ASC, prenom ASC";
        }
        
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE deleted_at IS NULL";
        $countParams = [];
        
        if ($filterVille) {
            $countSql .= " AND ville LIKE ?";
            $countParams[] = '%' . $filterVille . '%';
        }
        
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $countSql .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?)";
            $countParams[] = $searchTerm;
            $countParams[] = $searchTerm;
            $countParams[] = $searchTerm;
            $countParams[] = $searchTerm;
        }
        
        $total = $this->db->fetchField($countSql, $countParams);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }

    /**
     * Recherche de clients par nom, prénom, email ou téléphone
     */
    public function search(string $query, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $searchTerm = '%' . $query . '%';
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE deleted_at IS NULL 
                AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?)
                ORDER BY nom ASC, prenom ASC 
                LIMIT ? OFFSET ?";
        
        $data = $this->db->fetchAll($sql, [
            $searchTerm, $searchTerm, $searchTerm, $searchTerm,
            $perPage, $offset
        ]);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} 
                     WHERE deleted_at IS NULL 
                     AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?)";
        $total = $this->db->fetchField($countSql, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }

    /**
     * Récupère les commandes d'un client
     */
    public function getOrders(int $clientId): array
    {
        $sql = "SELECT c.*, COUNT(lc.id) as nb_articles 
                FROM commandes c
                LEFT JOIN lignes_commande lc ON c.id = lc.commande_id
                WHERE c.client_id = ? AND c.deleted_at IS NULL
                GROUP BY c.id
                ORDER BY c.date_commande DESC";
        
        return $this->db->fetchAll($sql, [$clientId]);
    }

    /**
     * Calcule le total dû par un client
     */
    public function getTotalDue(int $clientId): float
    {
        $sql = "SELECT COALESCE(SUM(total_ttc), 0) 
                FROM commandes 
                WHERE client_id = ? AND statut != 'annulee' AND deleted_at IS NULL";
        
        return (float) $this->db->fetchField($sql, [$clientId]);
    }

    /**
     * Validation des données client
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est requis';
        } elseif (strlen($data['nom']) > 100) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 100 caractères';
        }

        if (!empty($data['prenom']) && strlen($data['prenom']) > 100) {
            $errors['prenom'] = 'Le prénom ne peut pas dépasser 100 caractères';
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        }
        if (!empty($data['email']) && strlen($data['email']) > 255) {
            $errors['email'] = 'L\'email ne peut pas dépasser 255 caractères';
        }

        if (!empty($data['telephone']) && !preg_match('/^[0-9\+\-\s]+$/', $data['telephone'])) {
            $errors['telephone'] = 'Le numéro de téléphone n\'est pas valide';
        }
        if (!empty($data['telephone']) && strlen($data['telephone']) > 20) {
            $errors['telephone'] = 'Le numéro de téléphone ne peut pas dépasser 20 caractères';
        }

        if (!empty($data['code_postal']) && !preg_match('/^[0-9]{5}$/', $data['code_postal'])) {
            $errors['code_postal'] = 'Le code postal doit contenir 5 chiffres';
        }

        foreach ([ 'ville' => 100, 'code_postal' => 10 ] as $field => $maxLength) {
            if (!empty($data[$field]) && strlen($data[$field]) > $maxLength) {
                $errors[$field] = 'Ce champ ne peut pas dépasser ' . $maxLength . ' caractères';
            }
        }

        return $errors;
    }
}
