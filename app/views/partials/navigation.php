<?php $role = $_SESSION['user_role'] ?? null; ?>
<?php $homeUrl = in_array($role, ['manager', 'admin'], true) ? '/dashboard' : '/orders'; ?>
<header class="site-header">
    <div class="site-header__inner">
        <a class="brand" href="<?= $homeUrl ?>">Gestion Quincaillerie</a>
        <?php if ($role): ?>
        <nav class="main-nav" aria-label="<?= __('common.primary_navigation') ?>">
            <?php if (in_array($role, ['manager', 'admin'], true)): ?><a href="/dashboard"><?= __('common.dashboard') ?></a><?php endif; ?>
            <a href="/orders"><?= __('common.orders') ?></a><?php if ($role !== 'admin'): ?><a href="/customers"><?= __('common.customers') ?></a><?php endif; ?><a href="/articles"><?= __('common.articles') ?></a>
            <?php if (in_array($role, ['manager', 'admin'], true)): ?><a href="/categories"><?= __('common.categories') ?></a><?php endif; ?>
            <?php if ($role === 'admin'): ?><a href="/admin/trash"><?= __('common.trash') ?></a><?php endif; ?>
        </nav>
        <div class="user-menu"><span><?= htmlspecialchars($_SESSION['user_name'] ?? $role) ?></span><a href="/preferences"><?= __('common.preferences_title') ?></a><a href="/profile"><?= __('common.profile') ?></a><a href="/logout"><?= __('common.logout') ?></a></div>
        <?php endif; ?>
    </div>
</header>
<?php require __DIR__ . '/lang_switcher.php'; ?>
<?php require __DIR__ . '/network_status.php'; ?>
<main class="page-shell">
<?php $flashSuccess = \app\utils\FlashHelper::get('success'); $flashError = \app\utils\FlashHelper::get('error'); ?>
<?php if ($flashSuccess): ?><div class="alert alert-success" role="status">✓ <?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>
<?php if ($flashError): ?><div class="alert alert-error" role="alert">⚠ <?= htmlspecialchars($flashError) ?></div><?php endif; ?>
<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$segments = array_values(array_filter(explode('/', trim($currentPath, '/')), 'strlen'));
$labels = [
    'dashboard' => 'Tableau de bord',
    'orders' => 'Commandes',
    'customers' => 'Clients',
    'articles' => 'Articles',
    'categories' => 'Catégories',
    'profile' => 'Profil',
    'admin' => 'Administration',
    'trash' => 'Corbeille',
    'create' => 'Création',
    'edit' => 'Modification'
];
$parentLabels = [
    'orders' => 'Commande',
    'customers' => 'Client',
    'articles' => 'Article',
    'categories' => 'Catégorie'
];
$crumbs = [];
$accumulatedPath = '';
foreach ($segments as $index => $segment) {
    $accumulatedPath .= '/' . rawurlencode($segment);
    if (ctype_digit($segment) && isset($segments[$index - 1])) {
        $label = ($parentLabels[$segments[$index - 1]] ?? 'Élément') . ' #' . $segment;
    } else {
        $label = $labels[$segment] ?? ucfirst($segment);
    }
    $crumbs[] = ['label' => $label, 'url' => $accumulatedPath];
}
?>
<?php if ($crumbs !== [] && $currentPath !== $homeUrl): ?>
    <nav class="breadcrumbs" aria-label="<?= __('common.breadcrumbs') ?>">
        <ol>
            <li><a href="<?= $homeUrl ?>"><?= __('common.home') ?></a></li>
            <?php foreach ($crumbs as $index => $crumb): ?>
                <li>
                    <?php if ($index === count($crumbs) - 1): ?>
                        <span aria-current="page"><?= htmlspecialchars($crumb['label']) ?></span>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
