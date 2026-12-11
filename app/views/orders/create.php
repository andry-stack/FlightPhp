<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle commande - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h2 { color: #333; margin-bottom: 15px; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        select, input[type="number"], input[type="text"] {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;
        }
        select:focus, input:focus { outline: none; border-color: #4CAF50; }
        .error { color: #d32f2f; font-size: 12px; margin-top: 5px; }
        .toolbar { display: flex; gap: 10px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #45a049; }
        .btn-secondary { background: #666; }
        .btn-secondary:hover { background: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .article-row { display: flex; align-items: center; gap: 10px; padding: 10px; border-bottom: 1px solid #eee; }
        .article-row input[type="checkbox"] { width: auto; }
        .article-row input[type="number"] { width: 80px; }
        .article-info { flex: 1; }
        .article-info small { color: #666; }
        .stock-low { color: #d32f2f; font-weight: bold; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Nouvelle commande</h1>

        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert" style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>
        
        <div class="toolbar">
            <a href="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">← Retour</a>
        </div>
        
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="/orders/create" id="orderForm" data-loading-form data-safe-submit>
            <?= \app\utils\CsrfHelper::field() ?>
            <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="idempotency_key" value="<?= \app\helpers\IdempotencyHelper::getKey() ?>">
            <div class="card">
                <h2>Client</h2>
                <div class="form-group">
                    <label for="client_id">Client *</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= $client['id'] ?>" <?= isset($old['client_id']) && $old['client_id'] == $client['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?>
                                <?php if (!empty($client['email'])): ?>(<?= htmlspecialchars($client['email']) ?>)<?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['client_id'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['client_id']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <h2>Articles</h2>
                <?php if (isset($errors['articles'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['articles']) ?></div>
                <?php endif; ?>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">Sélection</th>
                            <th>Article</th>
                            <th style="width: 100px;">Prix</th>
                            <th style="width: 100px;">Stock</th>
                            <th style="width: 100px;">Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr class="article-row">
                                <td>
                                    <input type="checkbox" name="articles[]" value="<?= $article['id'] ?>"
                                           <?= isset($old['articles']) && in_array($article['id'], $old['articles']) ? 'checked' : '' ?>>
                                </td>
                                <td class="article-info">
                                    <strong><?= htmlspecialchars($article['reference']) ?></strong> -
                                    <?= htmlspecialchars($article['nom']) ?>
                                    <?php if ($article['stock_bas']): ?>
                                        <span class="stock-low">(Stock bas)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= number_format($article['prix_vente'], 2, ',', ' ') ?> €</td>
                                <td class="<?= $article['stock_bas'] ? 'stock-low' : '' ?>">
                                    <?= $article['stock'] ?>
                                </td>
                                <td>
                                    <input type="number" name="quantites[<?= $article['id'] ?>]"
                                           value="<?= htmlspecialchars((string) ($old['quantites'][$article['id']] ?? 1)) ?>"
                                           min="1" max="<?= (int) $article['stock'] ?>" step="1">
                                    <?php if (isset($errors['quantites'][$article['id']])): ?>
                                        <div class="error"><?= htmlspecialchars($errors['quantites'][$article['id']]) ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn" id="submitBtn">Créer la commande</button>
        </form>

        <script>
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                const btn = document.getElementById('submitBtn');
                const originalText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Envoi en cours...';

                // Réactiver le bouton en cas d'erreur réseau
                window.addEventListener('error', function handler() {
                    btn.disabled = false;
                    btn.textContent = originalText;
                    window.removeEventListener('error', handler);
                });

                // Réactiver le bouton si la page ne se recharge pas après 5 secondes
                setTimeout(function() {
                    if (btn.disabled) {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                }, 5000);
            });
        </script>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
