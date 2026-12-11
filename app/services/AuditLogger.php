<?php

namespace app\services;

use app\models\AuditLog as AuditLogModel;

/**
 * Service de journalisation des actions sensibles (audit log)
 * Auteur : andry-stack (ETU 4371)
 */
class AuditLogger
{
    /**
     * Journalise une action dans la table audit_log
     * 
     * @param string $action Type d'action (login_failed, password_reset, etc.)
     * @param int|null $userId ID de l'utilisateur (null si non connecté)
     * @param string|null $entity Type d'entité concernée (users, orders, etc.)
     * @param int|null $entityId ID de l'entité
     * @param array $details Détails supplémentaires (JSON)
     * @return void
     */
    public static function log(string $action, ?int $userId, ?string $entity = null, ?int $entityId = null, array $details = []): void
    {
        $sensitiveKeys = ['password', 'password_hash', 'token', 'token_hash', 'csrf'];
        foreach ($sensitiveKeys as $key) {
            unset($details[$key]);
        }

        $auditLogModel = new AuditLogModel();
        
        $auditLogModel->create([
            'user_id' => $userId,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'details' => $details
        ]);
    }
}
