<?php
$errors = $errors ?? [];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="<?= $escape($preferences['locale']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('common.preferences_title') ?> - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .preferences-card { max-width: 720px; margin: 0 auto; padding: 24px; }
        .preferences-form { display: grid; gap: 18px; }
        .preferences-form label { display: block; font-weight: 700; margin-bottom: 6px; }
        .preferences-form select { min-width: 220px; }
        .preference-toggle { display: flex; align-items: flex-start; gap: 10px; }
        .preference-toggle input { margin-top: 5px; }
        .preference-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <section class="card preferences-card">
        <h1><?= __('common.preferences_title') ?></h1>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="status"><?= $escape($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert"><?= $escape($error) ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $message): ?>
            <div class="alert alert-error" role="alert"><?= $escape($message) ?></div>
        <?php endforeach; ?>

        <form class="preferences-form" method="POST" action="/preferences">
            <?= \app\utils\CsrfHelper::field() ?>
            <div>
                <label for="locale"><?= __('common.language') ?></label>
                <select id="locale" name="locale" required>
                    <option value="fr" <?= $preferences['locale'] === 'fr' ? 'selected' : '' ?>>Français</option>
                    <option value="mg" <?= $preferences['locale'] === 'mg' ? 'selected' : '' ?>>Malagasy</option>
                </select>
                <?php if (isset($errors['locale'])): ?>
                    <p class="field-error" role="alert"><?= $escape($errors['locale']) ?></p>
                <?php endif; ?>
            </div>
            <input type="hidden" name="notifications_enabled" value="0">
            <label class="preference-toggle" for="notifications_enabled">
                <input type="checkbox" id="notifications_enabled" name="notifications_enabled" value="1"
                       <?= $preferences['notifications_enabled'] ? 'checked' : '' ?>>
                <span>
                    <strong><?= __('common.notifications') ?></strong><br>
                    <?= __('common.notifications_description') ?>
                </span>
            </label>
            <?php if (isset($errors['notifications_enabled'])): ?>
                <p class="field-error" role="alert"><?= $escape($errors['notifications_enabled']) ?></p>
            <?php endif; ?>
            <div class="preference-actions">
                <button class="btn" type="submit"><?= __('common.save') ?></button>
                <a class="btn btn-secondary" href="<?= ($_SESSION['user_role'] ?? '') === 'user' ? '/orders' : '/dashboard' ?>">
                    <?= __('common.back') ?>
                </a>
            </div>
        </form>
    </section>
    <?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
