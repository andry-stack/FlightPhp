<?php

namespace app\models;

/**
 * Modèle pour le journal des actions (AuditLog)
 * Auteur : Ranton1704 (ETU 4242)
 */
class AuditLogModel extends Model
{
    protected string $table = 'journal_actions';
    protected bool $softDelete = false;

    /**
     * Enregistre une action dans le journal
     */
    public function log(int $userId, string $action, string $entity, ?int $entityId = null, ?string $details = null): bool
    {
        $sql = "INSERT INTO {$this->table} (utilisateur_id, action, entite, entite_id, details) 
                VALUES (?, ?, ?, ?, ?)";
        
        try {
            $this->db->runQuery($sql, [$userId, $action, $entity, $entityId, $details]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Récupère le journal avec pagination
     */
    public function paginate(int $page = 1, int $perPage = 20, ?int $userId = null, ?string $action = null, ?string $entity = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT ja.*, u.nom as utilisateur_nom, u.prenom as utilisateur_prenom
                FROM {$this->table} ja
                LEFT JOIN users u ON ja.utilisateur_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if ($userId !== null) {
            $sql .= " AND ja.utilisateur_id = ?";
            $params[] = $userId;
        }
        
        if ($action !== null) {
            $sql .= " AND ja.action = ?";
            $params[] = $action;
        }
        
        if ($entity !== null) {
            $sql .= " AND ja.entite = ?";
            $params[] = $entity;
        }
        
        $sql .= " ORDER BY ja.date_action DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE 1=1";
        $countParams = [];
        
        if ($userId !== null) {
            $countSql .= " AND utilisateur_id = ?";
            $countParams[] = $userId;
        }
        
        if ($action !== null) {
            $countSql .= " AND action = ?";
            $countParams[] = $action;
        }
        
        if ($entity !== null) {
            $countSql .= " AND entite = ?";
            $countParams[] = $entity;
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
     * Récupère les actions récentes
     */
    public function getRecent(int $limit = 10): array
    {
        $sql = "SELECT ja.*, u.nom as utilisateur_nom, u.prenom as utilisateur_prenom
                FROM {$this->table} ja
                LEFT JOIN users u ON ja.utilisateur_id = u.id
                ORDER BY ja.date_action DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }

    /**
     * Actions disponibles
     */
    public static function getActions(): array
    {
        return [
            'create' => 'Création',
            'update' => 'Modification',
            'delete' => 'Suppression',
            'login' => 'Connexion',
            'logout' => 'Déconnexion',
            'cancel' => 'Annulation'
        ];
    }
}
