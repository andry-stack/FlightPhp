<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier catégorie - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 760px; margin: 0 auto; }
        .card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .toolbar { margin-bottom: 15px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-primary:hover { background: #45a049; }
        .btn-secondary { background: #666; color: white; }
        .btn-secondary:hover { background: #555; }
        .btn-danger { background: #d32f2f; color: white; }
        .btn-danger:hover { background: #b71c1c; }
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; color: #555; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        textarea { min-height: 120px; resize: vertical; }
        .error { color: #d32f2f; font-size: 13px; margin-top: 6px; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .alert-success { background: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Modifier la catégorie</h1>

        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/categories/' . (int) $category['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">← Retour détail</a>
            <a href="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Liste</a>
        </div>

        <div class="card">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <form method="POST" action="/categories/<?= (int) $category['id'] ?>/edit" data-loading-form>
                <?= \app\utils\CsrfHelper::field() ?>
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" maxlength="100" required value="<?= htmlspecialchars($old['nom'] ?? $category['nom']) ?>">
                    <?php if (!empty($errors['nom'])): ?><div class="error"><?= htmlspecialchars($errors['nom']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($old['description'] ?? ($category['description'] ?? '')) ?></textarea>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/categories/' . (int) $category['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Annuler</a>
                </div>
            </form>

            <form method="POST" action="/categories/<?= (int) $category['id'] ?>/delete" onsubmit="return confirm('Placer cette catégorie dans la corbeille ?');" style="margin-top: 15px;" data-loading-form>
                <?= \app\utils\CsrfHelper::field() ?>
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-danger">Supprimer cette catégorie</button>
            </form>
        </div>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
