<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail catégorie - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 760px; margin: 0 auto; }
        .toolbar { margin-bottom: 15px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-primary:hover { background: #45a049; }
        .btn-secondary { background: #666; color: white; }
        .btn-secondary:hover { background: #555; }
        .btn-danger { background: #d32f2f; color: white; }
        .btn-danger:hover { background: #b71c1c; }
        .card { background: white; border-radius: 8px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { margin-bottom: 15px; color: #333; }
        .grid { display: grid; grid-template-columns: 220px 1fr; gap: 10px 16px; }
        .label { color: #666; font-weight: bold; }
        .value { color: #222; }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .note { margin-top: 12px; color: #856404; background: #fff3cd; border-radius: 6px; padding: 10px; }
        .actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <?php $canManage = in_array($_SESSION['user_role'] ?? null, ['manager', 'admin'], true); ?>
    <div class="container">
        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <a href="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">← Retour liste</a>
        </div>

        <div class="card">
            <h1><?= htmlspecialchars($category['nom']) ?></h1>

            <div class="grid">
                <div class="label">Description</div>
                <div class="value"><?= nl2br(htmlspecialchars($category['description'] ?? 'Aucune description')) ?></div>

                <div class="label">Articles associés</div>
                <div class="value"><?= (int) $article_count ?></div>
            </div>

            <?php if ((int) $article_count > 0): ?>
                <div class="note">Cette catégorie ne peut pas être supprimée tant qu'elle contient des articles.</div>
            <?php endif; ?>

            <div class="actions">
                <?php if ($canManage): ?>
                    <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/categories/' . (int) $category['id'] . '/edit', $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">Modifier</a>
                    <?php if ((int) $article_count === 0): ?>
                        <form method="POST" action="/categories/<?= (int) $category['id'] ?>/delete" onsubmit="return confirm('Placer cette catégorie dans la corbeille ?');" data-loading-form>
                            <?= \app\utils\CsrfHelper::field() ?>
                            <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
