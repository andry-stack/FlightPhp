<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .trash-container { max-width: 1100px; margin: 0 auto; }
        .trash-table { margin-top: 16px; }
        .trash-actions { display: flex; justify-content: flex-end; }
        .trash-warning { margin: 0 0 16px; color: var(--danger); font-weight: 700; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="trash-container">
        <h1>Corbeille</h1>
        <p class="trash-warning">La suppression définitive est irréversible et réservée aux administrateurs.</p>

        <?php if ($entries === []): ?>
            <div class="empty">La corbeille est vide.</div>
        <?php else: ?>
            <table class="trash-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Élément</th>
                        <th>Supprimé le</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td><?= htmlspecialchars($entry['entity_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($entry['label'] !== '' ? $entry['label'] : 'Sans nom', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $entry['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <form class="trash-actions" method="POST" action="/admin/trash/purge"
                                      onsubmit="return confirm('Supprimer définitivement cet élément ? Cette action est irréversible.');">
                                    <?= \app\utils\CsrfHelper::field() ?>
                                    <input type="hidden" name="entity" value="<?= htmlspecialchars($entry['entity'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= (int) $entry['id'] ?>">
                                    <button class="btn btn-danger" type="submit">Supprimer définitivement</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
