<!DOCTYPE html>
<html lang="<?= htmlspecialchars($_SESSION['locale'] ?? 'fr', ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gestion Quincaillerie</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card h3 { color: #666; font-size: 14px; margin-bottom: 10px; }
        .stat-card .value { font-size: 32px; font-weight: bold; color: #4CAF50; }
        .stat-card .sub { font-size: 12px; color: #999; margin-top: 5px; }
        .charts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .chart-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .chart-card h2 { color: #333; margin-bottom: 15px; font-size: 18px; }
        .list-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .list-card h2 { color: #333; margin-bottom: 15px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; font-size: 12px; }
        .stock-low { color: #d32f2f; font-weight: bold; }
        .empty { text-align: center; padding: 20px; color: #666; }
    </style>
</head>
<body>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <?php
    $sellerLabels = array_map(static function (\flight\util\Collection $article): string {
        return substr((string) $article['nom'], 0, 20);
    }, $best_sellers);
    $sellerQuantities = array_map(static function (\flight\util\Collection $article): int {
        return (int) ($article['total_vendu'] ?? 0);
    }, $best_sellers);
    ?>
    <div class="container">
        <h1><?= __('common.dashboard') ?></h1>

        <?php if ($notifications_enabled): ?>
            <?php require __DIR__ . '/alerts.php'; ?>
        <?php endif; ?>

        <form method="GET" action="/dashboard" class="dashboard-period">
            <label for="period"><?= __('common.sales_period') ?></label>
            <select id="period" name="period">
                <?php foreach ([
                    'day' => __('common.period_day'),
                    'week' => __('common.period_week'),
                    'month' => __('common.period_month'),
                    'year' => __('common.period_year'),
                    'all' => __('common.period_all')
                ] as $value => $label): ?>
                    <option value="<?= $value ?>" <?= $selected_period === $value ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn"><?= __('common.show') ?></button>
        </form>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?= __('common.sales_today') ?></h3>
                <a class="value" href="/orders?period=day&amp;status=active"><?= number_format((float) $sales_day['total_ttc'], 2, ',', ' ') ?> €</a>
                <div class="sub"><?= sprintf(__('common.orders_count'), (int) $sales_day['nb_commandes']) ?></div>
            </div>
            <div class="stat-card">
                <h3><?= sprintf(__('common.sales_selected'), htmlspecialchars($selected_period_label)) ?></h3>
                <a class="value" href="/orders?period=<?= urlencode($selected_period) ?>&amp;status=active"><?= number_format((float) $sales_selected['total_ttc'], 2, ',', ' ') ?> €</a>
                <div class="sub"><?= sprintf(__('common.orders_not_cancelled'), (int) $sales_selected['nb_commandes']) ?></div>
            </div>
            <div class="stat-card">
                <h3><?= __('common.pending_orders') ?></h3>
                <a class="value" href="/orders?period=all&amp;status=en_cours"><?= (int) $pending_orders ?></a>
                <div class="sub"><?= __('common.to_process') ?></div>
            </div>
            <div class="stat-card">
                <h3><?= __('common.low_stock') ?></h3>
                <div class="value <?= count($low_stock) > 0 ? 'stock-low' : '' ?>"><?= count($low_stock) ?></div>
                <div class="sub"><?= __('common.to_replenish') ?></div>
            </div>
        </div>
        
        <div class="charts-grid">
            <div class="chart-card">
                <h2><?= __('common.best_sellers') ?></h2>
                <canvas id="bestSellersChart"></canvas>
            </div>
            <div class="chart-card">
                <h2><?= sprintf(__('common.sales_tax_comparison'), htmlspecialchars($selected_period_label)) ?></h2>
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        
        <div class="list-card">
            <h2><?= __('common.stock_low_title') ?></h2>
            <?php if (empty($low_stock)): ?>
                <div class="empty"><?= __('common.no_low_stock') ?></div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th><?= __('common.reference') ?></th>
                            <th><?= __('common.article') ?></th>
                            <th><?= __('common.current_stock') ?></th>
                            <th><?= __('common.stock_threshold') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($low_stock as $article): ?>
                            <tr>
                                <td><?= htmlspecialchars($article['reference']) ?></td>
                                <td><?= htmlspecialchars($article['nom']) ?></td>
                                <td class="stock-low"><?= $article['stock'] ?></td>
                                <td><?= (int) ($article['stock_threshold'] ?? $article['stock_min'] ?? 5) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="list-card">
            <h2><?= __('common.recent_orders') ?></h2>
            <?php if (empty($recent_orders)): ?>
                <div class="empty"><?= __('common.no_recent_orders') ?></div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th><?= __('common.date') ?></th>
                            <th><?= __('common.customer') ?></th>
                            <th><?= __('common.total_ttc') ?></th>
                            <th><?= __('common.status') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                                <td><?= htmlspecialchars($order['client_nom'] . ' ' . ($order['client_prenom'] ?? '')) ?></td>
                                <td><?= number_format($order['total_ttc'], 2, ',', ' ') ?> €</td>
                                <td><?= htmlspecialchars($order['statut']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Graphique des meilleurs vendeurs
        const bestSellersCtx = document.getElementById('bestSellersChart').getContext('2d');
        new Chart(bestSellersCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($sellerLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                datasets: [{
                    label: <?= json_encode(__('common.quantity_sold'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                    data: <?= json_encode($sellerQuantities) ?>,
                    backgroundColor: 'rgba(76, 175, 80, 0.8)',
                    borderColor: 'rgba(76, 175, 80, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
        
        // Graphique des ventes
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'bar',
            data: {
                labels: ['HT', 'TTC'],
                datasets: [{
                    label: <?= json_encode(__('common.period_sales_chart'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                    data: <?= json_encode([(float) $sales_selected['total_ht'], (float) $sales_selected['total_ttc']]) ?>,
                    backgroundColor: [
                        'rgba(33, 150, 243, 0.8)',
                        'rgba(76, 175, 80, 0.8)'
                    ],
                    borderColor: [
                        'rgba(33, 150, 243, 1)',
                        'rgba(76, 175, 80, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
<?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
