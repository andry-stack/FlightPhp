<?php

namespace app\models;

/**
 * Modèle pour l'historique des statuts de commandes
 * Auteur : andry-stack (ETU 4371)
 */
class OrderStatusHistory extends Model
{
    protected string $table = 'order_status_history';
    protected bool $softDelete = false;

    /**
     * Transitions de statut autorisées
     * Format: [statut_depart => [statuts_autorisés => [roles_autorisés]]]
     */
    public const ALLOWED_TRANSITIONS = [
        'en_attente' => [
            'validee' => ['admin', 'manager'],
            'annulee' => ['admin', 'manager']
        ],
        'validee' => [
            'en_preparation' => ['admin', 'manager'],
            'annulee' => ['admin', 'manager']
        ],
        'en_preparation' => [
            'livree' => ['admin', 'manager']
        ],
        'livree' => [],
        'annulee' => []
    ];

    /**
     * Vérifie si une transition de statut est autorisée
     */
    public static function canTransition(string $from, string $to, string $role): bool
    {
        if (!isset(self::ALLOWED_TRANSITIONS[$from])) {
            return false;
        }

        if (!isset(self::ALLOWED_TRANSITIONS[$from][$to])) {
            return false;
        }

        $allowedRoles = self::ALLOWED_TRANSITIONS[$from][$to];
        return in_array($role, $allowedRoles, true);
    }

    /**
     * Enregistre un changement de statut dans l'historique
     */
    public function recordTransition(int $orderId, string $oldStatus, string $newStatus, int $userId): int
    {
        $sql = "INSERT INTO {$this->table} (order_id, old_status, new_status, user_id, changed_at)
                VALUES (?, ?, ?, ?, datetime('now'))";
        
        $this->db->runQuery($sql, [$orderId, $oldStatus, $newStatus, $userId]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Récupère l'historique d'une commande
     */
    public function getOrderHistory(int $orderId): array
    {
        $sql = "SELECT osh.*, u.nom as user_nom, u.prenom as user_prenom
                FROM {$this->table} osh
                LEFT JOIN users u ON osh.user_id = u.id
                WHERE osh.order_id = ?
                ORDER BY osh.changed_at ASC";
        
        return $this->db->fetchAll($sql, [$orderId]);
    }

    /**
     * Liste des statuts disponibles
     */
    public static function getAvailableStatuses(): array
    {
        return [
            'en_attente' => 'En attente',
            'validee' => 'Validée',
            'en_preparation' => 'En préparation',
            'livree' => 'Livrée',
            'annulee' => 'Annulée'
        ];
    }
}
