<?php

namespace app\models;

/**
 * Modèle pour la gestion du journal d'audit
 * Auteur : andry-stack (ETU 4371)
 */
class AuditLog extends Model
{
    protected string $table = 'audit_log';
    protected bool $softDelete = false; // Pas de soft delete pour le journal d'audit

    /**
     * Crée une entrée dans le journal d'audit
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (user_id, action, entity, entity_id, details, ip_address, created_at)
                VALUES (?, ?, ?, ?, ?, ?, datetime('now'))";
        
        $this->db->runQuery($sql, [
            $data['user_id'] ?? null,
            $data['action'],
            $data['entity'] ?? null,
            $data['entity_id'] ?? null,
            !empty($data['details']) ? json_encode($data['details']) : null,
            $data['ip_address'] ?? $this->getClientIp()
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Récupère les entrées du journal avec pagination et filtres
     */
    public function paginate(int $page = 1, int $perPage = 50, ?string $action = null, ?int $userId = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT al.*, u.nom as user_nom, u.prenom as user_prenom, u.email as user_email
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if ($action) {
            $sql .= " AND al.action = ?";
            $params[] = $action;
        }
        
        if ($userId !== null) {
            $sql .= " AND al.user_id = ?";
            $params[] = $userId;
        }
        
        if ($dateFrom) {
            $sql .= " AND al.created_at >= ?";
            $params[] = $dateFrom . ' 00:00:00';
        }
        
        if ($dateTo) {
            $sql .= " AND al.created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }
        
        $sql .= " ORDER BY al.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $data = $this->db->fetchAll($sql, $params);
        
        // Compter le total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE 1=1";
        $countParams = [];
        
        if ($action) {
            $countSql .= " AND action = ?";
            $countParams[] = $action;
        }
        
        if ($userId !== null) {
            $countSql .= " AND user_id = ?";
            $countParams[] = $userId;
        }
        
        if ($dateFrom) {
            $countSql .= " AND created_at >= ?";
            $countParams[] = $dateFrom . ' 00:00:00';
        }
        
        if ($dateTo) {
            $countSql .= " AND created_at <= ?";
            $countParams[] = $dateTo . ' 23:59:59';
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
     * Récupère l'adresse IP du client
     */
    private function getClientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        // Vérifier les proxies
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown';
    }

    /**
     * Liste des actions disponibles pour les filtres
     */
    public static function getAvailableActions(): array
    {
        return [
            'login_failed',
            'password_reset',
            'email_changed',
            'soft_delete',
            'hard_delete',
            'role_changed',
            'order_status_changed'
        ];
    }
}
