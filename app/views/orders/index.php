<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #45a049; }
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        tr:hover { background: #f5f5f5; }
        .pagination { display: flex; justify-content: center; gap: 5px; margin-top: 20px; }
        .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #333; }
        .pagination a:hover { background: #4CAF50; color: white; border-color: #4CAF50; }
        .pagination .active { background: #4CAF50; color: white; border-color: #4CAF50; }
        .pagination .disabled { color: #ccc; cursor: not-allowed; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .status-en_cours { background: #fff3cd; color: #856404; }
        .status-payee { background: #d4edda; color: #155724; }
        .status-annulee { background: #f8d7da; color: #721c24; }
        .alert { padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .empty { text-align: center; padding: 40px; color: #666; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Commandes</h1>

        <?php $flashSuccess = \app\utils\FlashHelper::get('success'); ?>
        <?php $flashError = \app\utils\FlashHelper::get('error'); ?>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>
        
        <div class="toolbar">
            <a href="/orders/create" class="btn">Nouvelle commande</a>
        </div>
        
        <?php if (empty($orders)): ?>
            <div class="empty">Aucune commande</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Vendeur</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                            <td><?= htmlspecialchars($order['client_nom'] . ' ' . ($order['client_prenom'] ?? '')) ?></td>
                            <td><?= htmlspecialchars($order['vendeur_nom'] . ' ' . ($order['vendeur_prenom'] ?? '')) ?></td>
                            <td><?= number_format($order['total_ttc'], 2, ',', ' ') ?> €</td>
                            <td>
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
                            </td>
                            <td>
                                <a href="/orders/<?= $order['id'] ?>" style="color: #4CAF50; text-decoration: none;">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($pagination['last'] > 1): ?>
                <div class="pagination">
                    <?php if ($pagination['current'] > 1): ?>
                        <a href="?page=1&per_page=<?= $pagination['per_page'] ?>">«</a>
                        <a href="?page=<?= $pagination['current'] - 1 ?>&per_page=<?= $pagination['per_page'] ?>">‹</a>
                    <?php else: ?>
                        <span class="disabled">«</span>
                        <span class="disabled">‹</span>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $pagination['current'] - 2); $i <= min($pagination['last'], $pagination['current'] + 2); $i++): ?>
                        <?php if ($i == $pagination['current']): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>&per_page=<?= $pagination['per_page'] ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($pagination['current'] < $pagination['last']): ?>
                        <a href="?page=<?= $pagination['current'] + 1 ?>&per_page=<?= $pagination['per_page'] ?>">›</a>
                        <a href="?page=<?= $pagination['last'] ?>&per_page=<?= $pagination['per_page'] ?>">»</a>
                    <?php else: ?>
                        <span class="disabled">›</span>
                        <span class="disabled">»</span>
                    <?php endif; ?>
                </div>
                <p style="text-align: center; margin-top: 10px; color: #666;">
                    Page <?= $pagination['current'] ?> sur <?= $pagination['last'] ?> (<?= $pagination['total'] ?> commandes)
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
