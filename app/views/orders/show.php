<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h2 { color: #333; margin-bottom: 15px; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .info-item label { display: block; color: #666; font-size: 14px; margin-bottom: 5px; }
        .info-item span { color: #333; font-size: 16px; font-weight: 500; }
        .toolbar { display: flex; gap: 10px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #45a049; }
        .btn-secondary { background: #2196F3; }
        .btn-secondary:hover { background: #1976D2; }
        .btn-danger { background: #f44336; }
        .btn-danger:hover { background: #d32f2f; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .total { font-size: 18px; font-weight: bold; text-align: right; margin-top: 15px; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .status-en_cours { background: #fff3cd; color: #856404; }
        .status-payee { background: #d4edda; color: #155724; }
        .status-annulee { background: #f8d7da; color: #721c24; }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <h1>Commande #<?= $order['id'] ?></h1>
        
        <div class="toolbar">
            <a href="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>" class="btn">← Retour à la liste</a>
            <?php if ($order['statut'] === 'en_cours' && ($_SESSION['user_role'] === 'manager' || $_SESSION['user_role'] === 'admin')): ?>
                <form method="POST" action="/orders/<?= $order['id'] ?>/cancel" id="cancelForm" onsubmit="return confirm('Annuler cette commande ? Le stock sera restauré.');">
                    <?= \app\utils\CsrfHelper::field() ?>
                    <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-danger" id="cancelBtn">Annuler la commande</button>
                </form>
                <script>
                    document.getElementById('cancelForm').addEventListener('submit', function(e) {
                        const btn = document.getElementById('cancelBtn');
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
            <?php endif; ?>
            <?php if ($order['statut'] === 'annulee' && in_array($_SESSION['user_role'] ?? null, ['manager', 'admin'], true)): ?>
                <form method="POST" action="/orders/<?= (int) $order['id'] ?>/delete"
                      onsubmit="return confirm('Placer cette commande annulée dans la corbeille ?');" data-loading-form>
                    <?= \app\utils\CsrfHelper::field() ?>
                    <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-secondary">Archiver la commande</button>
                </form>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h2>Informations</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Date</label>
                    <span><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Statut</label>
                    <span class="status status-<?= $order['statut'] ?>">
                        <?php
                        $statusLabels = [
                            'en_cours' => 'En cours',
                            'payee' => 'Payée',
                            'annulee' => 'Annulée'
                        ];
                        echo htmlspecialchars($statusLabels[$order['statut']] ?? $order['statut']);
                        ?>
                    </span>
                </div>
                <div class="info-item">
                    <label>Client</label>
                    <span><?= htmlspecialchars($order['client_nom'] . ' ' . ($order['client_prenom'] ?? '')) ?></span>
                </div>
                <div class="info-item">
                    <label>Vendeur</label>
                    <span><?= htmlspecialchars($order['vendeur_nom'] . ' ' . ($order['vendeur_prenom'] ?? '')) ?></span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Articles</h2>
            <table>
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Article</th>
                        <th>Quantité</th>
                        <th>Prix unitaire HT</th>
                        <th>Total HT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order['lignes'] as $ligne): ?>
                        <tr>
                            <td><?= htmlspecialchars($ligne['reference']) ?></td>
                            <td><?= htmlspecialchars($ligne['article_nom']) ?></td>
                            <td><?= $ligne['quantite'] ?></td>
                            <td><?= number_format($ligne['prix_unitaire_ht'], 2, ',', ' ') ?> €</td>
                            <td><?= number_format($ligne['total_ht'], 2, ',', ' ') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total">
                <p>Total HT : <?= number_format($order['total_ht'], 2, ',', ' ') ?> €</p>
                <p>TVA (20%) : <?= number_format($order['total_tva'], 2, ',', ' ') ?> €</p>
                <p style="color: #4CAF50; font-size: 22px;">Total TTC : <?= number_format($order['total_ttc'], 2, ',', ' ') ?> €</p>
            </div>
        </div>
        
        <?php if (!empty($status_history)): ?>
        <div class="card">
            <h2>Historique des statuts</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ancien statut</th>
                        <th>Nouveau statut</th>
                        <th>Modifié par</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($status_history as $entry): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($entry['changed_at'])) ?></td>
                            <td>
                                <?php
                                $statusLabels = [
                                    'en_attente' => 'En attente',
                                    'validee' => 'Validée',
                                    'en_preparation' => 'En préparation',
                                    'livree' => 'Livrée',
                                    'annulee' => 'Annulée',
                                    'en_cours' => 'En cours',
                                    'payee' => 'Payée'
                                ];
                                echo htmlspecialchars($statusLabels[$entry['old_status']] ?? $entry['old_status'] ?? '-');
                                ?>
                            </td>
                            <td>
                                <span class="status status-<?= $entry['new_status'] ?>">
                                    <?= htmlspecialchars($statusLabels[$entry['new_status']] ?? $entry['new_status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= htmlspecialchars(($entry['user_prenom'] ?? '') . ' ' . ($entry['user_nom'] ?? '')) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
