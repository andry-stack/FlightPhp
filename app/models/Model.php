<?php

namespace app\models;

use \Flight;
use flight\database\PdoWrapper;

/**
 * Classe de base pour tous les modèles
 * Fournit les méthodes communes pour l'accès aux données
 * Auteur : Ranton1704 (ETU 4242)
 */
abstract class Model
{
    protected PdoWrapper $db;
    protected string $table;
    protected string $primaryKey = 'id';
    protected bool $softDelete = false;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    /**
     * Récupère tous les enregistrements
     */
    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        return $this->db->fetchAll($sql);
    }

    /**
     * Récupère un enregistrement par son ID
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        return $this->fetchOne($sql, [$id]);
    }

    /**
     * Récupère avec pagination
     */
    public function paginate(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        $sql .= " LIMIT ? OFFSET ?";
        
        $data = $this->db->fetchAll($sql, [$perPage, $offset]);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table}";
        if ($this->softDelete) {
            $countSql .= " WHERE deleted_at IS NULL";
        }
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
     * Crée un nouvel enregistrement
     */
    public function create(array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") 
                VALUES (" . implode(', ', $placeholders) . ")";
        
        $this->db->runQuery($sql, array_values($data));
        return (int) $this->db->lastInsertId();
    }

    /**
     * Met à jour un enregistrement
     */
    public function update(int $id, array $data): bool
    {
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "$column = ?";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " 
                WHERE {$this->primaryKey} = ?";
        
        $params = array_values($data);
        $params[] = $id;
        
        $statement = $this->db->runQuery($sql, $params);
        return $statement->rowCount() > 0;
    }

    /**
     * Supprime un enregistrement
     */
    public function delete(int $id): bool
    {
        if ($this->softDelete) {
            // Suppression logique
            $sql = "UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP 
                    WHERE {$this->primaryKey} = ?";
            $statement = $this->db->runQuery($sql, [$id]);
        } else {
            // Suppression définitive
            $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
            $statement = $this->db->runQuery($sql, [$id]);
        }
        
        return $statement->rowCount() > 0;
    }

    /**
     * Exécute une requête SQL personnalisée
     */
    protected function query(string $sql, array $params = []): array
    {
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Exécute une requête et retourne une seule ligne
     */
    protected function queryOne(string $sql, array $params = []): ?array
    {
        return $this->fetchOne($sql, $params);
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->db->fetchRow($sql, $params);

        if ($result instanceof \flight\util\Collection) {
            $result = $result->getData();
        }

        if (!is_array($result)) {
            throw new \UnexpectedValueException('La base de données a retourné un résultat inattendu.');
        }

        return $result === [] ? null : $result;
    }

    /**
     * Vérifie si un enregistrement existe
     */
    public function exists(int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE {$this->primaryKey} = ?";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        return $this->db->fetchField($sql, [$id]) > 0;
    }
}
