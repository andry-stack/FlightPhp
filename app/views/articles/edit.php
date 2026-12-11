<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier article - Gestion Quincaillerie</title>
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
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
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
        <h1>Modifier l'article</h1>

        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/articles/' . (int) $article['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">← Retour détail</a>
            <a href="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Liste</a>
        </div>

        <div class="card">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <form method="POST" action="/articles/<?= (int) $article['id'] ?>/edit" data-loading-form>
                <?= \app\utils\CsrfHelper::field() ?>
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-group">
                    <label for="reference">Référence *</label>
                    <input type="text" id="reference" name="reference" maxlength="50" required value="<?= htmlspecialchars($old['reference'] ?? $article['reference']) ?>">
                    <?php if (!empty($errors['reference'])): ?><div class="error"><?= htmlspecialchars($errors['reference']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" maxlength="200" required value="<?= htmlspecialchars($old['nom'] ?? $article['nom']) ?>">
                    <?php if (!empty($errors['nom'])): ?><div class="error"><?= htmlspecialchars($errors['nom']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($old['description'] ?? ($article['description'] ?? '')) ?></textarea>
                    <?php if (!empty($errors['description'])): ?><div class="error"><?= htmlspecialchars($errors['description']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="categorie_id">Catégorie *</label>
                    <select id="categorie_id" name="categorie_id" required>
                        <option value="">Sélectionner</option>
                        <?php $selectedCategory = (string) ($old['categorie_id'] ?? $article['categorie_id']); ?>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= $selectedCategory === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['categorie_id'])): ?><div class="error"><?= htmlspecialchars($errors['categorie_id']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="prix_achat">Prix d'achat (€) *</label>
                    <input type="number" id="prix_achat" name="prix_achat" min="0" step="0.01" required value="<?= htmlspecialchars((string) ($old['prix_achat'] ?? $article['prix_achat'])) ?>">
                    <?php if (!empty($errors['prix_achat'])): ?><div class="error"><?= htmlspecialchars($errors['prix_achat']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="prix_vente">Prix de vente (€) *</label>
                    <input type="number" id="prix_vente" name="prix_vente" min="0" step="0.01" required value="<?= htmlspecialchars((string) ($old['prix_vente'] ?? $article['prix_vente'])) ?>">
                    <?php if (!empty($errors['prix_vente'])): ?><div class="error"><?= htmlspecialchars($errors['prix_vente']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="stock">Stock *</label>
                    <input type="number" id="stock" name="stock" min="0" required value="<?= htmlspecialchars((string) ($old['stock'] ?? $article['stock'])) ?>">
                    <?php if (!empty($errors['stock'])): ?><div class="error"><?= htmlspecialchars($errors['stock']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="stock_threshold"><?= __('common.stock_threshold') ?> *</label>
                    <input type="number" id="stock_threshold" name="stock_threshold" min="0" required value="<?= htmlspecialchars((string) ($old['stock_threshold'] ?? $article['stock_threshold'] ?? $article['stock_min'] ?? 5)) ?>">
                    <?php if (!empty($errors['stock_threshold'])): ?><div class="error"><?= htmlspecialchars($errors['stock_threshold']) ?></div><?php endif; ?>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/articles/' . (int) $article['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Annuler</a>
                </div>
            </form>

            <form method="POST" action="/articles/<?= (int) $article['id'] ?>/delete" onsubmit="return confirm('Placer cet article dans la corbeille ?');" style="margin-top: 15px;" data-loading-form>
                <?= \app\utils\CsrfHelper::field() ?>
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-danger">Supprimer cet article</button>
            </form>
        </div>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
