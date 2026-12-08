<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h2 { color: #333; margin-bottom: 15px; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; }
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
        .total-due { font-size: 18px; font-weight: bold; color: #4CAF50; }
        .empty { text-align: center; padding: 20px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Fiche Client</h1>
        
        <div class="toolbar">
            <a href="/customers" class="btn">← Retour à la liste</a>
            <a href="/customers/<?= $customer['id'] ?>/edit" class="btn btn-secondary">Modifier</a>
            <form method="POST" action="/customers/<?= (int) $customer['id'] ?>/delete" onsubmit="return confirm('Supprimer ce client ?');">
                <?= \app\utils\CsrfHelper::field() ?>
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Informations personnelles</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nom</label>
                    <span><?= htmlspecialchars($customer['nom']) ?></span>
                </div>
                <div class="info-item">
                    <label>Prénom</label>
                    <span><?= htmlspecialchars($customer['prenom'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <label>Email</label>
                    <span><?= htmlspecialchars($customer['email'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <label>Téléphone</label>
                    <span><?= htmlspecialchars($customer['telephone'] ?? '-') ?></span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Adresse</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Adresse</label>
                    <span><?= htmlspecialchars($customer['adresse'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <label>Code postal</label>
                    <span><?= htmlspecialchars($customer['code_postal'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <label>Ville</label>
                    <span><?= htmlspecialchars($customer['ville'] ?? '-') ?></span>
                </div>
            </div>
        </div>
        
        <?php if (!empty($customer['notes'])): ?>
            <div class="card">
                <h2>Notes</h2>
                <p><?= nl2br(htmlspecialchars($customer['notes'])) ?></p>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Commandes</h2>
            <p style="margin-bottom: 15px;">Total dû : <span class="total-due"><?= number_format($total_due, 2, ',', ' ') ?> €</span></p>
            
            <?php if (empty($orders)): ?>
                <div class="empty">Aucune commande</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Total TTC</th>
                            <th>Articles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                                <td>
                                    <?php
                                    $statusLabels = [
                                        'en_cours' => 'En cours',
                                        'payee' => 'Payée',
                                        'annulee' => 'Annulée'
                                    ];
                                    echo htmlspecialchars($statusLabels[$order['statut']] ?? $order['statut']);
                                    ?>
                                </td>
                                <td><?= number_format($order['total_ttc'], 2, ',', ' ') ?> €</td>
                                <td><?= $order['nb_articles'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
