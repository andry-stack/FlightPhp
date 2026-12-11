<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Corbeille</h1>

        <?php if (empty($entries)): ?>
            <div class="empty">La corbeille est vide</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Élément</th>
                        <th>Supprimé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td><?= htmlspecialchars($entry['entity_name']) ?></td>
                            <td><?= htmlspecialchars($entry['label']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($entry['deleted_at'])) ?></td>
                            <td>
                                <form method="POST" action="/admin/trash/restore/<?= $entry['entity'] ?>/<?= $entry['id'] ?>" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= \app\utils\CsrfHelper::generateToken() ?>">
                                    <input type="hidden" name="return_to" value="/admin/trash">
                                    <button type="submit" class="btn btn-small">Restaurer</button>
                                </form>
                                <form method="POST" action="/admin/trash/destroy/<?= $entry['entity'] ?>/<?= $entry['id'] ?>" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cet élément ?');">
                                    <input type="hidden" name="csrf_token" value="<?= \app\utils\CsrfHelper::generateToken() ?>">
                                    <input type="hidden" name="return_to" value="/admin/trash">
                                    <button type="submit" class="btn btn-small btn-danger">Supprimer définitivement</button>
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
