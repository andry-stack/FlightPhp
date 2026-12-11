<?php

namespace app\models;

use flight\database\PdoWrapper;
use \Flight;

class UserPreference
{
    private PdoWrapper $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getOrCreate(int $userId): array
    {
        if ($userId < 1) {
            throw new \InvalidArgumentException('Un identifiant utilisateur valide est requis.');
        }

        $this->db->runQuery(
            'INSERT OR IGNORE INTO user_preferences (user_id) VALUES (?)',
            [$userId]
        );

        $preferences = $this->fetchPreferences($userId);
        if ($preferences === null) {
            throw new \RuntimeException('Impossible de charger les préférences utilisateur.');
        }

        return $preferences;
    }

    public function update(int $userId, string $locale, bool $notificationsEnabled): void
    {
        if ($userId < 1 || !in_array($locale, ['fr', 'mg'], true)) {
            throw new \InvalidArgumentException('Les préférences utilisateur ne sont pas valides.');
        }

        $this->db->runQuery(
            'INSERT INTO user_preferences (user_id, locale, notifications_enabled, updated_at)
             VALUES (?, ?, ?, CURRENT_TIMESTAMP)
             ON CONFLICT(user_id) DO UPDATE SET
                 locale = excluded.locale,
                 notifications_enabled = excluded.notifications_enabled,
                 updated_at = CURRENT_TIMESTAMP',
            [$userId, $locale, $notificationsEnabled ? 1 : 0]
        );
    }

    private function fetchPreferences(int $userId): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT user_id, locale, notifications_enabled
             FROM user_preferences WHERE user_id = ?',
            [$userId]
        );
        if ($row instanceof \flight\util\Collection) {
            $row = $row->getData();
        }

        if (!is_array($row) || $row === []) {
            return null;
        }

        return [
            'user_id' => (int) $row['user_id'],
            'locale' => (string) $row['locale'],
            'notifications_enabled' => (bool) $row['notifications_enabled']
        ];
    }
}
