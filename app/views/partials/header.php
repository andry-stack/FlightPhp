<?php
$pageTitle = $pageTitle ?? 'Gestion Quincaillerie';
$role = $_SESSION['user_role'] ?? null;
$flashSuccess = \app\utils\FlashHelper::get('success');
$flashError = \app\utils\FlashHelper::get('error');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <div class="site-header__inner">
        <a class="brand" href="/">Gestion Quincaillerie</a>
        <?php if ($role): ?>
            <nav class="main-nav" aria-label="Navigation principale">
                <a href="/dashboard">Tableau de bord</a>
                <a href="/orders">Commandes</a>
                <a href="/customers">Clients</a>
                <a href="/articles">Articles</a>
                <?php if (in_array($role, ['manager', 'admin'], true)): ?><a href="/categories">Catégories</a><?php endif; ?>
            </nav>
            <div class="user-menu"><span><?= htmlspecialchars($_SESSION['user_name'] ?? $role) ?></span><a href="/profile">Profil</a><a href="/logout">Déconnexion</a></div>
        <?php endif; ?>
    </div>
</header>
<main class="page-shell">
    <?php if ($flashSuccess): ?><div class="alert alert-success" role="status">✓ <?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-error" role="alert">⚠ <?= htmlspecialchars($flashError) ?></div><?php endif; ?>
