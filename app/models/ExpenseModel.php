<?php

namespace app\models;

/**
 * Modèle pour la gestion des dépenses
 * Auteur : Ranton1704 (ETU 4242)
 */
class ExpenseModel extends Model
{
    protected string $table = 'depenses';
    protected bool $softDelete = true;

    /**
     * Récupère les dépenses avec pagination
     */
    public function paginate(int $page = 1, int $perPage = 10, ?string $sortBy = null, ?string $sortOrder = null, ?string $search = null, ?string $filterCategory = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT d.*, u.nom as utilisateur_nom, u.prenom as utilisateur_prenom
                FROM {$this->table} d
                LEFT JOIN users u ON d.utilisateur_id = u.id
                WHERE d.deleted_at IS NULL";
        
        $params = [];
        
        // Filtre catégorie
        if ($filterCategory) {
            $sql .= " AND d.categorie = ?";
            $params[] = $filterCategory;
        }
        
        // Recherche
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $sql .= " AND (d.description LIKE ? OR d.categorie LIKE ?)";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Tri
        $sortBy = $sortBy ?? 'date_depense';
        $sortOrder = $sortOrder ?? 'DESC';
        $allowedColumns = ['date_depense', 'montant', 'categorie', 'description'];
        if (in_array($sortBy, $allowedColumns)) {
            $sql .= " ORDER BY d.$sortBy $sortOrder";
        } else {
            $sql .= " ORDER BY d.date_depense DESC";
        }
        
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE deleted_at IS NULL";
        $countParams = [];
        
        if ($filterCategory) {
            $countSql .= " AND categorie = ?";
            $countParams[] = $filterCategory;
        }
        
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $countSql .= " AND (description LIKE ? OR categorie LIKE ?)";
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
     * Calcule le total des dépenses sur une période
     */
    public function getTotal(?string $startDate = null, ?string $endDate = null): float
    {
        $sql = "SELECT SUM(montant) FROM {$this->table} WHERE deleted_at IS NULL";
        $params = [];
        
        if ($startDate) {
            $sql .= " AND date_depense >= ?";
            $params[] = $startDate;
        }
        
        if ($endDate) {
            $sql .= " AND date_depense <= ?";
            $params[] = $endDate;
        }
        
        $total = $this->db->fetchField($sql, $params);
        return $total ? (float) $total : 0.0;
    }

    /**
     * Récupère les catégories de dépenses
     */
    public function getCategories(): array
    {
        $sql = "SELECT DISTINCT categorie FROM {$this->table} WHERE deleted_at IS NULL ORDER BY categorie";
        return $this->db->fetchAll($sql);
    }

    /**
     * Validation des données de dépense
     */
    public function validate(array $data): array
    {
        $errors = [];
        
        if (empty($data['description'])) {
            $errors['description'] = 'La description est requise';
        }
        
        if (empty($data['montant'])) {
            $errors['montant'] = 'Le montant est requis';
        } elseif (!is_numeric($data['montant']) || $data['montant'] <= 0) {
            $errors['montant'] = 'Le montant doit être un nombre positif';
        }
        
        if (empty($data['categorie'])) {
            $errors['categorie'] = 'La catégorie est requise';
        }
        
        if (empty($data['date_depense'])) {
            $errors['date_depense'] = 'La date est requise';
        } elseif (!is_string($data['date_depense'])
            || \DateTimeImmutable::createFromFormat('Y-m-d', $data['date_depense']) === false) {
            $errors['date_depense'] = 'La date doit respecter le format AAAA-MM-JJ';
        } elseif (\DateTimeImmutable::createFromFormat('Y-m-d', $data['date_depense'])->format('Y-m-d') !== $data['date_depense']) {
            $errors['date_depense'] = 'La date sélectionnée n’est pas valide';
        }
        
        return $errors;
    }
}
