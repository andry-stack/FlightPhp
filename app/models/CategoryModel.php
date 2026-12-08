<?php

namespace app\models;

/**
 * Modèle pour la gestion des catégories
 * Auteur : andry-stack (ETU 4371)
 */
class CategoryModel extends Model
{
    protected string $table = 'categories';
    protected bool $softDelete = true;

    /**
     * Récupère toutes les catégories
     */
    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY nom ASC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Validation des données catégorie
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['nom'])) {
            $errors['nom'] = 'Le nom est requis';
        } elseif (strlen($data['nom']) > 100) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 100 caractères';
        }

        return $errors;
    }

    /**
     * Vérifie si le nom existe déjà
     */
    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE nom = ?";
        $params = [$name];
        
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        return $this->db->fetchField($sql, $params) > 0;
    }

    /**
     * Compte le nombre d'articles dans une catégorie
     */
    public function countArticles(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) FROM articles 
                WHERE categorie_id = ? AND deleted_at IS NULL";
        return (int) $this->db->fetchField($sql, [$categoryId]);
    }
}
