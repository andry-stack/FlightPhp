<?php
$statusLabels = [
    'en_cours' => 'En cours',
    'payee' => 'Payée',
    'annulee' => 'Annulée'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #<?= (int) $order['id'] ?></title>
</head>
<body>
    <main>
        <h1>Commande #<?= (int) $order['id'] ?></h1>
        <p>Client : <?= htmlspecialchars(trim(($order['client_prenom'] ?? '') . ' ' . $order['client_nom'])) ?></p>
        <p>Date : <?= htmlspecialchars($order['date_commande']) ?></p>
        <p>Statut : <?= htmlspecialchars($statusLabels[$order['statut']] ?? $order['statut']) ?></p>
        <p>Total TTC : <?= number_format((float) $order['total_ttc'], 2, ',', ' ') ?> €</p>

        <h2>Articles</h2>
        <?php if (empty($lines)): ?>
            <p>Aucun article dans cette commande.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Article</th>
                        <th>Quantité</th>
                        <th>Prix unitaire HT</th>
                        <th>Total HT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lines as $line): ?>
                        <tr>
                            <td><?= htmlspecialchars($line['article_nom']) ?></td>
                            <td><?= (int) $line['quantite'] ?></td>
                            <td><?= number_format((float) $line['prix_unitaire_ht'], 2, ',', ' ') ?> €</td>
                            <td><?= number_format((float) $line['total_ht'], 2, ',', ' ') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
