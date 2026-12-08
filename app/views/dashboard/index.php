<!DOCTYPE html>
<html lang="fr">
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
    <div class="container">
        <h1>Tableau de bord</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Ventes du jour</h3>
                <div class="value"><?= number_format($sales_day['total_ttc'], 2, ',', ' ') ?> €</div>
                <div class="sub"><?= $sales_day['nb_commandes'] ?> commande(s)</div>
            </div>
            <div class="stat-card">
                <h3>Ventes du mois</h3>
                <div class="value"><?= number_format($sales_month['total_ttc'], 2, ',', ' ') ?> €</div>
                <div class="sub"><?= $sales_month['nb_commandes'] ?> commande(s)</div>
            </div>
            <div class="stat-card">
                <h3>Articles en stock bas</h3>
                <div class="value <?= count($low_stock) > 0 ? 'stock-low' : '' ?>"><?= count($low_stock) ?></div>
                <div class="sub">À réapprovisionner</div>
            </div>
        </div>
        
        <div class="charts-grid">
            <div class="chart-card">
                <h2>Top 10 articles les plus vendus</h2>
                <canvas id="bestSellersChart"></canvas>
            </div>
            <div class="chart-card">
                <h2>Ventes du mois (HT vs TTC)</h2>
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        
        <div class="list-card">
            <h2>Stock bas</h2>
            <?php if (empty($low_stock)): ?>
                <div class="empty">Aucun article en stock bas</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Article</th>
                            <th>Stock actuel</th>
                            <th>Stock min</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($low_stock as $article): ?>
                            <tr>
                                <td><?= htmlspecialchars($article['reference']) ?></td>
                                <td><?= htmlspecialchars($article['nom']) ?></td>
                                <td class="stock-low"><?= $article['stock'] ?></td>
                                <td><?= $article['stock_min'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="list-card">
            <h2>Commandes récentes</h2>
            <?php if (empty($recent_orders)): ?>
                <div class="empty">Aucune commande récente</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Total TTC</th>
                            <th>Statut</th>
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
                labels: [
                    <?php foreach ($best_sellers as $article): ?>
                        '<?= htmlspecialchars(substr($article['nom'], 0, 20)) ?>',
                    <?php endforeach; ?>
                ],
                datasets: [{
                    label: 'Quantité vendue',
                    data: [
                        <?php foreach ($best_sellers as $article): ?>
                            <?= $article['total_vendu'] ?? 0 ?>,
                        <?php endforeach; ?>
                    ],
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
                    label: 'Ventes du mois',
                    data: [
                        <?= $sales_month['total_ht'] ?>,
                        <?= $sales_month['total_ttc'] ?>
                    ],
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
