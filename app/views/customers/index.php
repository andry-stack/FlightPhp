<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 10px; flex-wrap: wrap; }
        .search-box { display: flex; gap: 10px; flex: 1; max-width: 400px; }
        .search-box input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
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
        .empty { text-align: center; padding: 40px; color: #666; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Clients</h1>
        
        <div class="toolbar">
            <form method="GET" action="/customers" class="search-box">
                <input type="search" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Rechercher (nom, email, téléphone)..." data-debounce-search>
                <button type="submit" class="btn">Rechercher</button>
                <?php if (!empty($search)): ?>
                    <a href="/customers" class="btn" style="background: #666;">Effacer</a>
                <?php endif; ?>
            </form>
            <?php if (in_array($_SESSION['user_role'] ?? null, ['user', 'manager'], true)): ?>
                <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/customers/create', $return_to), ENT_QUOTES, 'UTF-8') ?>" class="btn">Nouveau client</a>
            <?php endif; ?>
        </div>
        
        <?php if (empty($customers)): ?>
            <div class="empty">
                <?php if (!empty($search)): ?>
                    Aucun client trouvé pour "<?= htmlspecialchars($search) ?>"
                <?php else: ?>
                    Aucun client enregistré
                <?php endif; ?>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= htmlspecialchars($customer['nom']) ?></td>
                            <td><?= htmlspecialchars($customer['prenom'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($customer['email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($customer['telephone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($customer['ville'] ?? '-') ?></td>
                            <td>
                                <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/customers/' . (int) $customer['id'], $return_to), ENT_QUOTES, 'UTF-8') ?>" class="customer-link">Voir</a>
                                <?php if (in_array($_SESSION['user_role'] ?? null, ['user', 'manager'], true)): ?>
                                    <a href="<?= htmlspecialchars(\app\utils\NavigationHelper::withReturnTo('/customers/' . (int) $customer['id'] . '/edit', $return_to), ENT_QUOTES, 'UTF-8') ?>" class="customer-link">Modifier</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($pagination['last'] > 1): ?>
                <div class="pagination">
                    <?php if ($pagination['current'] > 1): ?>
                        <a href="?page=1&per_page=<?= $pagination['per_page'] ?>&search=<?= urlencode($search) ?>">«</a>
                        <a href="?page=<?= $pagination['current'] - 1 ?>&per_page=<?= $pagination['per_page'] ?>&search=<?= urlencode($search) ?>">‹</a>
                    <?php else: ?>
                        <span class="disabled">«</span>
                        <span class="disabled">‹</span>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $pagination['current'] - 2); $i <= min($pagination['last'], $pagination['current'] + 2); $i++): ?>
                        <?php if ($i == $pagination['current']): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>&per_page=<?= $pagination['per_page'] ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($pagination['current'] < $pagination['last']): ?>
                        <a href="?page=<?= $pagination['current'] + 1 ?>&per_page=<?= $pagination['per_page'] ?>&search=<?= urlencode($search) ?>">›</a>
                        <a href="?page=<?= $pagination['last'] ?>&per_page=<?= $pagination['per_page'] ?>&search=<?= urlencode($search) ?>">»</a>
                    <?php else: ?>
                        <span class="disabled">›</span>
                        <span class="disabled">»</span>
                    <?php endif; ?>
                </div>
                <p style="text-align: center; margin-top: 10px; color: #666;">
                    Page <?= $pagination['current'] ?> sur <?= $pagination['last'] ?> (<?= $pagination['total'] ?> clients)
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
