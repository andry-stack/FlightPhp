<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #45a049; }
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; color: #333; }
        tr:hover { background: #f5f5f5; }
        .actions { display: flex; gap: 10px; }
        .link { text-decoration: none; color: #4CAF50; }
        .link-danger { color: #d32f2f; }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .empty { text-align: center; padding: 40px; color: #666; background: #fff; border-radius: 8px; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <?php $canManage = in_array($_SESSION['user_role'] ?? null, ['manager', 'admin'], true); ?>
    <div class="container">
        <h1>Catégories</h1>

        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <div></div>
            <?php if ($canManage): ?><a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/categories/create', $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn">Nouvelle catégorie</a><?php endif; ?>
        </div>

        <?php if (empty($categories)): ?>
            <div class="empty">Aucune catégorie disponible.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= htmlspecialchars($category['nom']) ?></td>
                            <td><?= htmlspecialchars($category['description'] ?? '-') ?></td>
                            <td>
                                <div class="actions">
                                    <a class="link" href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/categories/' . (int) $category['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>">Voir</a>
                                    <?php if ($canManage): ?>
                                        <a class="link" href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/categories/' . (int) $category['id'] . '/edit', $return_to), ENT_QUOTES, 'UTF-8') ?>">Modifier</a>
                                        <form method="POST" action="/categories/<?= (int) $category['id'] ?>/delete" onsubmit="return confirm('Placer cette catégorie dans la corbeille ?');" data-loading-form>
                                            <?= \app\utils\CsrfHelper::field() ?>
                                            <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="link link-danger">Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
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
