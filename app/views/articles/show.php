<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail article - Gestion Quincaillerie</title>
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
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; }
        .badge-ok { background: #d4edda; color: #155724; }
        .badge-low { background: #fff3cd; color: #856404; }
        .badge-out { background: #f8d7da; color: #721c24; }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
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
            <h1><?= htmlspecialchars($article['nom']) ?></h1>

            <div class="grid">
                <div class="label">Référence</div>
                <div class="value"><?= htmlspecialchars($article['reference']) ?></div>

                <div class="label">Catégorie ID</div>
                <div class="value"><?= (int) $article['categorie_id'] ?></div>

                <div class="label">Prix d'achat</div>
                <div class="value"><?= number_format((float) $article['prix_achat'], 2, ',', ' ') ?> €</div>

                <div class="label">Prix de vente</div>
                <div class="value"><?= number_format((float) $article['prix_vente'], 2, ',', ' ') ?> €</div>

                <div class="label">Stock actuel</div>
                <div class="value"><?= (int) $article['stock'] ?></div>

                <div class="label"><?= __('common.stock_threshold') ?></div>
                <div class="value"><?= (int) ($article['stock_threshold'] ?? $article['stock_min'] ?? 5) ?></div>

                <div class="label">État</div>
                <div class="value">
                    <?php if ((int) $article['stock'] === 0): ?>
                        <span class="badge badge-out">Rupture</span>
                    <?php elseif ((int) $article['stock'] <= (int) ($article['stock_threshold'] ?? $article['stock_min'] ?? 5)): ?>
                        <span class="badge badge-low">Stock bas</span>
                    <?php else: ?>
                        <span class="badge badge-ok">Disponible</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="actions">
                <?php if ($canManage): ?>
                    <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/articles/' . (int) $article['id'] . '/edit', $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">Modifier</a>
                    <form method="POST" action="/articles/<?= (int) $article['id'] ?>/delete" onsubmit="return confirm('Placer cet article dans la corbeille ?');" data-loading-form>
                        <?= \app\utils\CsrfHelper::field() ?>
                        <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
