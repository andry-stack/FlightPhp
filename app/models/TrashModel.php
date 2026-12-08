<?php

namespace app\models;

/**
 * Accès aux enregistrements supprimés logiquement.
 */
class TrashModel extends Model
{
    protected string $table = 'clients';

    private const ENTITIES = [
        'customers' => ['table' => 'clients', 'label' => "TRIM(COALESCE(nom, '') || ' ' || COALESCE(prenom, ''))", 'name' => 'Clients'],
        'articles' => ['table' => 'articles', 'label' => "reference || ' - ' || nom", 'name' => 'Articles'],
        'categories' => ['table' => 'categories', 'label' => 'nom', 'name' => 'Catégories'],
        'orders' => ['table' => 'commandes', 'label' => "'Commande #' || id", 'name' => 'Commandes'],
        'users' => ['table' => 'users', 'label' => 'email', 'name' => 'Utilisateurs'],
        'expenses' => ['table' => 'depenses', 'label' => 'description', 'name' => 'Dépenses']
    ];

    public function getDeletedEntries(): array
    {
        $entries = [];
        foreach (self::ENTITIES as $entity => $definition) {
            $rows = $this->db->fetchAll(
                "SELECT id, {$definition['label']} AS label, deleted_at
                 FROM {$definition['table']}
                 WHERE deleted_at IS NOT NULL
                 ORDER BY deleted_at DESC"
            );
            foreach ($rows as $row) {
                $entries[] = [
                    'entity' => $entity,
                    'entity_name' => $definition['name'],
                    'id' => (int) $row['id'],
                    'label' => trim((string) $row['label']),
                    'deleted_at' => $row['deleted_at']
                ];
            }
        }

        usort($entries, static function (array $left, array $right): int {
            return strcmp((string) $right['deleted_at'], (string) $left['deleted_at']);
        });

        return $entries;
    }

    public function forceDelete(string $entity, int $id): bool
    {
        if ($id < 1 || !isset(self::ENTITIES[$entity])) {
            throw new \InvalidArgumentException('Type ou identifiant de corbeille invalide.');
        }

        $table = self::ENTITIES[$entity]['table'];
        $statement = $this->db->runQuery(
            "DELETE FROM {$table} WHERE id = ? AND deleted_at IS NOT NULL",
            [$id]
        );

        return $statement->rowCount() === 1;
    }
}
