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
     * Récupère la liste des clients avec pagination
     */
    public function paginate(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL 
                ORDER BY nom ASC, prenom ASC 
                LIMIT ? OFFSET ?";
        
        $data = $this->db->fetchAll($sql, [$perPage, $offset]);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE deleted_at IS NULL";
        $total = $this->db->fetchField($countSql);
        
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
    public function getOrders(int $clientId, ?int $sellerId = null): array
    {
        $sql = "SELECT c.*, COUNT(lc.id) as nb_articles 
                FROM commandes c
                LEFT JOIN lignes_commande lc ON c.id = lc.commande_id
                WHERE c.client_id = ? AND c.deleted_at IS NULL";
        $params = [ $clientId ];

        if ($sellerId !== null) {
            $sql .= " AND c.utilisateur_id = ?";
            $params[] = $sellerId;
        }

        $sql .= " GROUP BY c.id ORDER BY c.date_commande DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Calcule le total dû par un client
     */
    public function getTotalDue(int $clientId, ?int $sellerId = null): float
    {
        $sql = "SELECT COALESCE(SUM(total_ttc), 0) 
                FROM commandes 
                WHERE client_id = ? AND statut != 'annulee' AND deleted_at IS NULL";
        $params = [ $clientId ];

        if ($sellerId !== null) {
            $sql .= " AND utilisateur_id = ?";
            $params[] = $sellerId;
        }

        return (float) $this->db->fetchField($sql, $params);
    }

    /**
     * Validation des données client
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['nom'])) {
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

        if (!empty($data['telephone']) && !preg_match('/^[0-9\+\-\s]+$/', $data['telephone'])) {
            $errors['telephone'] = 'Le numéro de téléphone n\'est pas valide';
        }

        if (!empty($data['code_postal']) && !preg_match('/^[0-9]{5}$/', $data['code_postal'])) {
            $errors['code_postal'] = 'Le code postal doit contenir 5 chiffres';
        }

        return $errors;
    }
}
