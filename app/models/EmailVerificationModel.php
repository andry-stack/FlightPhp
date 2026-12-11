<?php

namespace app\models;

use \Flight;
use flight\database\PdoWrapper;

class EmailVerificationModel
{
    private PdoWrapper $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function createToken(int $userId, string $email): string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 86400);

        $this->db->transaction(function ($db) use ($userId, $email, $tokenHash, $expiresAt): void {
            $db->runQuery(
                'UPDATE email_verifications SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL',
                [$userId]
            );
            $db->runQuery(
                'INSERT INTO email_verifications (user_id, email, token_hash, expires_at)
                 VALUES (?, ?, ?, ?)',
                [$userId, $email, $tokenHash, $expiresAt]
            );
        });

        return $token;
    }

    public function verify(string $token): ?array
    {
        if (preg_match('/\A[a-f0-9]{64}\z/i', $token) !== 1) {
            return null;
        }

        $tokenHash = hash('sha256', $token);

        return $this->db->transaction(function ($db) use ($tokenHash): ?array {
            $result = $db->fetchRow(
                'SELECT ev.id, ev.user_id, ev.email, u.email AS current_email
                 FROM email_verifications ev
                 INNER JOIN users u ON u.id = ev.user_id
                 WHERE ev.token_hash = ? AND ev.used_at IS NULL
                   AND ev.expires_at > CURRENT_TIMESTAMP AND u.deleted_at IS NULL AND u.actif = 1
                   AND (u.email = ev.email OR u.pending_email = ev.email)',
                [$tokenHash]
            );
            $row = $result instanceof \flight\util\Collection ? $result->getData() : $result;

            if (!is_array($row) || !isset($row['id'], $row['user_id'], $row['email'])) {
                return null;
            }

            $consumed = $db->runQuery(
                'UPDATE email_verifications SET used_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP',
                [(int) $row['id']]
            );
            if ($consumed->rowCount() !== 1) {
                return null;
            }

            $updated = $db->runQuery(
                'UPDATE users
                 SET email = ?, pending_email = NULL, email_verified_at = CURRENT_TIMESTAMP,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND deleted_at IS NULL AND actif = 1
                   AND (email = ? OR pending_email = ?)',
                [$row['email'], (int) $row['user_id'], $row['email'], $row['email']]
            );
            if ($updated->rowCount() !== 1) {
                return null;
            }

            return [
                'user_id' => (int) $row['user_id'],
                'email' => (string) $row['email'],
                'email_changed' => (string) $row['current_email'] !== (string) $row['email']
            ];
        });
    }
}
