<?php

namespace app\models;

/**
 * Modèle pour la gestion des articles
 * Auteur : andry-stack (ETU 4371)
 */
class ArticleModel extends Model
{
    protected string $table = 'articles';
    protected bool $softDelete = true;

    /**
     * Récupère les articles avec pagination, tri, recherche et filtres
     */
    public function paginate(int $page = 1, int $perPage = 10, ?int $categoryId = null, ?string $sortBy = null, ?string $sortOrder = null, ?string $search = null, ?string $filterStock = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT a.*, c.nom as categorie_nom, 
                       (a.stock <= a.stock_threshold) as stock_bas
                FROM {$this->table} a
                LEFT JOIN categories c ON a.categorie_id = c.id
                WHERE a.deleted_at IS NULL";
        
        $params = [];
        
        if ($categoryId !== null) {
            $sql .= " AND a.categorie_id = ?";
            $params[] = $categoryId;
        }
        
        // Filtre stock
        if ($filterStock === 'low') {
            $sql .= " AND a.stock <= a.stock_threshold";
        } elseif ($filterStock === 'out') {
            $sql .= " AND a.stock = 0";
        }
        
        // Recherche
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $sql .= " AND (a.nom LIKE ? OR a.reference LIKE ?)";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Tri
        $sortBy = $sortBy ?? 'nom';
        $sortOrder = strtoupper($sortOrder ?? 'ASC');
        if (!in_array($sortOrder, ['ASC', 'DESC'], true)) {
            $sortOrder = 'ASC';
        }
        $allowedColumns = ['nom', 'reference', 'prix_vente', 'stock', 'created_at'];
        if (in_array($sortBy, $allowedColumns)) {
            $sql .= " ORDER BY a.$sortBy $sortOrder";
        } else {
            $sql .= " ORDER BY a.nom ASC";
        }
        
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE deleted_at IS NULL";
        $countParams = [];
        
        if ($categoryId !== null) {
            $countSql .= " AND categorie_id = ?";
            $countParams[] = $categoryId;
        }
        
        if ($filterStock === 'low') {
            $countSql .= " AND stock <= stock_threshold";
        } elseif ($filterStock === 'out') {
            $countSql .= " AND stock = 0";
        }
        
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $countSql .= " AND (nom LIKE ? OR reference LIKE ?)";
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
     * Récupère les articles avec stock bas
     */
    public function findLowStock(): array
    {
        $sql = "SELECT a.*, c.nom as categorie_nom
                FROM {$this->table} a
                LEFT JOIN categories c ON a.categorie_id = c.id
                WHERE a.deleted_at IS NULL AND a.stock <= a.stock_threshold
                ORDER BY (a.stock - a.stock_threshold) ASC";
        
        return $this->db->fetchAll($sql);
    }

    public function getLowStock(): array
    {
        return $this->findLowStock();
    }

    /**
     * Récupère les articles les plus vendus
     */
    public function getBestSellers(int $limit = 10): array
    {
        $sql = "SELECT a.*, SUM(lc.quantite) as total_vendu
                FROM {$this->table} a
                INNER JOIN lignes_commande lc ON a.id = lc.article_id
                INNER JOIN commandes c ON lc.commande_id = c.id
                WHERE a.deleted_at IS NULL AND c.deleted_at IS NULL AND c.statut != 'annulee'
                GROUP BY a.id
                ORDER BY total_vendu DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }

    /**
     * Recherche d'articles
     */
    public function search(string $query, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $searchTerm = '%' . $query . '%';
        
        $sql = "SELECT a.*, c.nom as categorie_nom
                FROM {$this->table} a
                LEFT JOIN categories c ON a.categorie_id = c.id
                WHERE a.deleted_at IS NULL 
                AND (a.nom LIKE ? OR a.reference LIKE ?)
                ORDER BY a.nom ASC
                LIMIT ? OFFSET ?";
        
        $data = $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $perPage, $offset]);
        
        $countSql = "SELECT COUNT(*) FROM {$this->table} 
                     WHERE deleted_at IS NULL 
                     AND (nom LIKE ? OR reference LIKE ?)";
        $total = $this->db->fetchField($countSql, [$searchTerm, $searchTerm]);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }

    /**
     * Validation des données article
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['reference'])) {
            $errors['reference'] = 'La référence est requise';
        } elseif (strlen($data['reference']) > 50) {
            $errors['reference'] = 'La référence ne peut pas dépasser 50 caractères';
        }

        if (empty($data['nom'])) {
            $errors['nom'] = 'Le nom est requis';
        } elseif (strlen($data['nom']) > 200) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 200 caractères';
        }

        $categoryId = filter_var($data['categorie_id'] ?? null, FILTER_VALIDATE_INT);
        if ($categoryId === false || $categoryId < 1) {
            $errors['categorie_id'] = 'La catégorie est requise';
        } elseif ((int) $this->db->fetchField(
            'SELECT COUNT(*) FROM categories WHERE id = ? AND deleted_at IS NULL',
            [$categoryId]
        ) === 0) {
            $errors['categorie_id'] = 'La catégorie sélectionnée n’est pas disponible';
        }

        if (!isset($data['prix_achat']) || !is_numeric($data['prix_achat']) || (float) $data['prix_achat'] < 0) {
            $errors['prix_achat'] = 'Le prix d\'achat doit être positif';
        }

        if (!isset($data['prix_vente']) || !is_numeric($data['prix_vente']) || (float) $data['prix_vente'] < 0) {
            $errors['prix_vente'] = 'Le prix de vente doit être positif';
        }

        if (!isset($data['stock']) || filter_var($data['stock'], FILTER_VALIDATE_INT) === false || (int) $data['stock'] < 0) {
            $errors['stock'] = 'Le stock doit être positif';
        }

        $stockThreshold = $data['stock_threshold'] ?? $data['stock_min'] ?? null;
        if ($stockThreshold === null || filter_var($stockThreshold, FILTER_VALIDATE_INT) === false || (int) $stockThreshold < 0) {
            $errors['stock_threshold'] = 'Le seuil de stock doit être un entier positif ou nul';
        }

        return $errors;
    }

    /**
     * Vérifie si la référence existe déjà
     */
    public function referenceExists(string $reference, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE reference = ?";
        $params = [$reference];
        
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        return $this->db->fetchField($sql, $params) > 0;
    }
}
