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
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .filters { display: flex; align-items: end; gap: 10px; flex-wrap: wrap; }
        .filters label { display: block; font-weight: bold; margin-bottom: 4px; }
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
    <?php
    $queryParams = $_GET;
    unset($queryParams['page']);
    $queryParams['per_page'] = $pagination['per_page'];
    $queryString = http_build_query($queryParams);
    ?>
    <div class="container">
        <h1>Commandes</h1>
        
        <div class="toolbar">
            <form method="GET" action="/orders" class="filters">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label for="search">Recherche client ou numéro</label>
                    <input type="search" id="search" name="search" value="<?= htmlspecialchars($filters['search']) ?>" placeholder="Nom, prénom, numéro" data-debounce-search>
                </div>
                <div>
                    <label for="period">Période</label>
                    <select id="period" name="period">
                        <?php foreach (['all' => 'Toutes', 'day' => 'Aujourd’hui', 'week' => '7 derniers jours', 'month' => 'Ce mois', 'year' => 'Cette année'] as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $filters['period'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="status">Statut</label>
                    <select id="status" name="status">
                        <?php foreach (['all' => 'Tous', 'active' => 'Non annulées', 'en_cours' => 'En cours', 'payee' => 'Payées', 'annulee' => 'Annulées'] as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filter"><?= __('common.order_filter') ?></label>
                    <select id="filter" name="filter">
                        <option value="all" <?= $filters['filter'] === 'all' ? 'selected' : '' ?>><?= __('common.all_orders') ?></option>
                        <option value="late" <?= $filters['filter'] === 'late' ? 'selected' : '' ?>><?= __('common.late_orders') ?></option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">Filtrer</button>
            </form>
            <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/orders/create', $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn">Nouvelle commande</a>
        </div>

        <p class="orders-total" role="status">
            <?= (int) $totals['count'] ?> commande(s) — total filtré :
            <?= number_format((float) $totals['ht'], 2, ',', ' ') ?> € HT /
            <?= number_format((float) $totals['ttc'], 2, ',', ' ') ?> € TTC
        </p>
        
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
                                <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/orders/' . (int) $order['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>" style="color: #4CAF50; text-decoration: none;">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($pagination['last'] > 1): ?>
                <div class="pagination">
                    <?php if ($pagination['current'] > 1): ?>
                        <a href="?page=1&amp;<?= htmlspecialchars($queryString) ?>">«</a>
                        <a href="?page=<?= $pagination['current'] - 1 ?>&amp;<?= htmlspecialchars($queryString) ?>">‹</a>
                    <?php else: ?>
                        <span class="disabled">«</span>
                        <span class="disabled">‹</span>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $pagination['current'] - 2); $i <= min($pagination['last'], $pagination['current'] + 2); $i++): ?>
                        <?php if ($i == $pagination['current']): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>&amp;<?= htmlspecialchars($queryString) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($pagination['current'] < $pagination['last']): ?>
                        <a href="?page=<?= $pagination['current'] + 1 ?>&amp;<?= htmlspecialchars($queryString) ?>">›</a>
                        <a href="?page=<?= $pagination['last'] ?>&amp;<?= htmlspecialchars($queryString) ?>">»</a>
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
