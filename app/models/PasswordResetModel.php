<?php

namespace app\models;

use \Flight;
use flight\database\PdoWrapper;

class PasswordResetModel
{
    private PdoWrapper $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function createToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 1800);

        $this->db->transaction(function ($db) use ($userId, $tokenHash, $expiresAt): void {
            $db->runQuery(
                'UPDATE password_resets SET used_at = CURRENT_TIMESTAMP WHERE user_id = ? AND used_at IS NULL',
                [$userId]
            );
            $db->runQuery(
                'INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)',
                [$userId, $tokenHash, $expiresAt]
            );
        });

        return $token;
    }

    public function isTokenValid(string $token): bool
    {
        if (preg_match('/\A[a-f0-9]{64}\z/i', $token) !== 1) {
            return false;
        }

        return (int) $this->db->fetchField(
            'SELECT COUNT(*) FROM password_resets pr
             INNER JOIN users u ON u.id = pr.user_id
             WHERE pr.token_hash = ? AND pr.used_at IS NULL
               AND pr.expires_at > CURRENT_TIMESTAMP AND u.deleted_at IS NULL AND u.actif = 1',
            [hash('sha256', $token)]
        ) > 0;
    }

    public function resetPassword(string $token, string $password): ?int
    {
        if (preg_match('/\A[a-f0-9]{64}\z/i', $token) !== 1) {
            return null;
        }

        $tokenHash = hash('sha256', $token);
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        return $this->db->transaction(function ($db) use ($tokenHash, $passwordHash): ?int {
            $userId = $db->fetchField(
                'SELECT pr.user_id FROM password_resets pr
                 INNER JOIN users u ON u.id = pr.user_id
                 WHERE pr.token_hash = ? AND pr.used_at IS NULL
                   AND pr.expires_at > CURRENT_TIMESTAMP AND u.deleted_at IS NULL AND u.actif = 1',
                [$tokenHash]
            );

            if (!$userId) {
                return null;
            }

            $consumed = $db->runQuery(
                'UPDATE password_resets SET used_at = CURRENT_TIMESTAMP
                 WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP',
                [$tokenHash]
            );

            if ($consumed->rowCount() !== 1) {
                return null;
            }

            $updated = $db->runQuery(
                'UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND deleted_at IS NULL AND actif = 1',
                [$passwordHash, (int) $userId]
            );

            return $updated->rowCount() === 1 ? (int) $userId : null;
        });
    }
}
