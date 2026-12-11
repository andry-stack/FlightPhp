<?php

namespace app\models;

class IdempotencyKey extends Model
{
    protected string $table = 'idempotency_keys';

    public function exists(string $key): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM {$this->table} WHERE \"key\" = ?",
            [$key]
        );
        return $row !== null;
    }

    public function create(string $key, int $userId, string $entity, ?int $entityId = null): void
    {
        $this->db->runQuery(
            "INSERT INTO {$this->table} (\"key\", user_id, entity, entity_id) VALUES (?, ?, ?, ?)",
            [$key, $userId, $entity, $entityId]
        );
    }

    public function findByKey(string $key): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE \"key\" = ?",
            [$key]
        );
    }

    public function deleteOldKeys(int $hours = 24): void
    {
        $this->db->runQuery(
            "DELETE FROM {$this->table} WHERE created_at < datetime('now', '-' || ? || ' hours')",
            [$hours]
        );
    }
}
