<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .toolbar { display: flex; justify-content: space-between; align-items: end; gap: 16px; margin-bottom: 20px; }
        .filters { display: flex; gap: 10px; align-items: end; flex-wrap: wrap; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { color: #555; font-size: 13px; }
        input, select { padding: 9px 10px; border: 1px solid #ddd; border-radius: 4px; background: #fff; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #45a049; }
        .btn-secondary { background: #666; }
        .btn-secondary:hover { background: #555; }
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; color: #333; }
        tr:hover { background: #f5f5f5; }
        .actions { display: flex; gap: 10px; }
        .link { text-decoration: none; color: #4CAF50; }
        .link-danger { color: #d32f2f; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; }
        .badge-ok { background: #d4edda; color: #155724; }
        .badge-low { background: #fff3cd; color: #856404; }
        .badge-out { background: #f8d7da; color: #721c24; }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .empty { text-align: center; padding: 40px; color: #666; background: #fff; border-radius: 8px; }
        .pagination { display: flex; justify-content: center; gap: 5px; margin-top: 20px; }
        .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #333; }
        .pagination a:hover { background: #4CAF50; color: white; border-color: #4CAF50; }
        .pagination .active { background: #4CAF50; color: white; border-color: #4CAF50; }
        .pagination .disabled { color: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Articles</h1>

        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <form method="GET" action="/articles" class="filters">
                <div class="field">
                    <label for="category">Catégorie</label>
                    <select id="category" name="category">
                        <option value="">Toutes</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= (string) $selected_category === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="per_page">Par page</label>
                    <select id="per_page" name="per_page">
                        <?php $perPage = (int) ($pagination['per_page'] ?? 10); ?>
                        <option value="10" <?= $perPage === 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $perPage === 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $perPage === 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">Filtrer</button>
            </form>

            <a href="/articles/create" class="btn">Nouvel article</a>
        </div>

        <?php if (empty($articles)): ?>
            <div class="empty">Aucun article trouvé.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix vente</th>
                        <th>Stock</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><?= htmlspecialchars($article['reference']) ?></td>
                            <td><?= htmlspecialchars($article['nom']) ?></td>
                            <td><?= htmlspecialchars($article['categorie_nom'] ?? 'Non classé') ?></td>
                            <td><?= number_format((float) $article['prix_vente'], 2, ',', ' ') ?> €</td>
                            <td><?= (int) $article['stock'] ?></td>
                            <td>
                                <?php if ((int) $article['stock'] === 0): ?>
                                    <span class="badge badge-out">Rupture</span>
                                <?php elseif (!empty($article['stock_bas'])): ?>
                                    <span class="badge badge-low">Stock bas</span>
                                <?php else: ?>
                                    <span class="badge badge-ok">OK</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="link" href="/articles/<?= (int) $article['id'] ?>">Voir</a>
                                    <a class="link" href="/articles/<?= (int) $article['id'] ?>/edit">Modifier</a>
                                    <form method="POST" action="/articles/<?= (int) $article['id'] ?>/delete" onsubmit="return confirm('Supprimer cet article ?');">
                                        <button type="submit" class="link link-danger" style="background:none;border:none;cursor:pointer;">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($pagination['last'] > 1): ?>
                <div class="pagination">
                    <?php $qs = '&per_page=' . (int) $pagination['per_page'] . ($selected_category ? '&category=' . urlencode((string) $selected_category) : ''); ?>
                    <?php if ($pagination['current'] > 1): ?>
                        <a href="?page=1<?= $qs ?>">«</a>
                        <a href="?page=<?= (int) $pagination['current'] - 1 ?><?= $qs ?>">‹</a>
                    <?php else: ?>
                        <span class="disabled">«</span>
                        <span class="disabled">‹</span>
                    <?php endif; ?>

                    <?php for ($i = max(1, $pagination['current'] - 2); $i <= min($pagination['last'], $pagination['current'] + 2); $i++): ?>
                        <?php if ($i === (int) $pagination['current']): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?><?= $qs ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($pagination['current'] < $pagination['last']): ?>
                        <a href="?page=<?= (int) $pagination['current'] + 1 ?><?= $qs ?>">›</a>
                        <a href="?page=<?= (int) $pagination['last'] ?><?= $qs ?>">»</a>
                    <?php else: ?>
                        <span class="disabled">›</span>
                        <span class="disabled">»</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
