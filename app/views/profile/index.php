<?php
$old = $old ?? [];
$errors = $errors ?? [];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$returnPath = ($_SESSION['user_role'] ?? null) === 'user' ? '/orders' : '/dashboard';
$flashSuccess = \app\utils\FlashHelper::get('success');
$flashError = \app\utils\FlashHelper::get('error');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .profile-container { max-width: 760px; margin: 0 auto; }
        .profile-card { padding: 22px; margin-bottom: 20px; }
        .profile-card h2 { margin: 0 0 16px; }
        .profile-form { display: grid; gap: 14px; }
        .profile-form label { display: block; margin-bottom: 5px; font-weight: 700; }
        .profile-form input { width: 100%; }
        .profile-error { color: #8d2027; }
        .profile-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="profile-container">
        <h1>Mon profil</h1>
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success" role="status"><?= $escape($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error" role="alert"><?= $escape($flashError) ?></div>
        <?php endif; ?>
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error" role="alert"><?= $escape($errors['general']) ?></div>
        <?php endif; ?>

        <section class="card profile-card" id="profile-information" aria-labelledby="profile-information-title">
            <h2 id="profile-information-title">Informations personnelles</h2>
            <?php if (!empty($user['email_verified_at'])): ?>
                <p>Adresse e-mail vérifiée.</p>
            <?php else: ?>
                <p>Adresse e-mail non vérifiée. <a href="/verification-email">Renvoyer le lien de vérification</a>.</p>
            <?php endif; ?>
            <?php if (!empty($user['pending_email'])): ?>
                <p>Nouvelle adresse en attente de confirmation : <?= $escape($user['pending_email']) ?></p>
            <?php endif; ?>
            <form class="profile-form" method="POST" action="/profile/update" data-loading-form>
                <?= \app\utils\CsrfHelper::field() ?>
                <div>
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" maxlength="100" required
                           value="<?= $escape($old['nom'] ?? $user['nom']) ?>"
                           aria-describedby="<?= isset($errors['nom']) ? 'nom-error' : '' ?>">
                    <?php if (isset($errors['nom'])): ?>
                        <div class="profile-error" id="nom-error" role="alert"><?= $escape($errors['nom']) ?></div>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" maxlength="255" required
                           value="<?= $escape($old['email'] ?? $user['email']) ?>"
                           aria-describedby="<?= isset($errors['email']) ? 'email-error' : '' ?>">
                    <small>Un lien de confirmation sera envoyé à toute nouvelle adresse.</small>
                    <?php if (isset($errors['email'])): ?>
                        <div class="profile-error" id="email-error" role="alert"><?= $escape($errors['email']) ?></div>
                    <?php endif; ?>
                </div>
                <p>Rôle : <?= $escape([
                    'user' => 'Utilisateur',
                    'manager' => 'Gestionnaire',
                    'admin' => 'Administrateur'
                ][$user['role']] ?? $user['role']) ?>. Le rôle ne peut pas être modifié depuis le profil.</p>
                <div class="profile-actions">
                    <button class="btn" type="submit">Enregistrer les informations</button>
                </div>
            </form>
        </section>

        <section class="card profile-card" id="password" aria-labelledby="password-title">
            <h2 id="password-title">Changer le mot de passe</h2>
            <form class="profile-form" method="POST" action="/profile/change-password" data-loading-form>
                <?= \app\utils\CsrfHelper::field() ?>
                <div>
                    <label for="old_password">Ancien mot de passe *</label>
                    <input type="password" id="old_password" name="old_password" autocomplete="current-password" required>
                    <?php if (isset($errors['old_password'])): ?>
                        <div class="profile-error" role="alert"><?= $escape($errors['old_password']) ?></div>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="new_password">Nouveau mot de passe * (minimum 8 caractères)</label>
                    <input type="password" id="new_password" name="new_password" minlength="8" autocomplete="new-password" required>
                    <?php if (isset($errors['new_password'])): ?>
                        <div class="profile-error" role="alert"><?= $escape($errors['new_password']) ?></div>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="new_password_confirm">Confirmer le nouveau mot de passe *</label>
                    <input type="password" id="new_password_confirm" name="new_password_confirm" minlength="8" autocomplete="new-password" required>
                    <?php if (isset($errors['new_password_confirm'])): ?>
                        <div class="profile-error" role="alert"><?= $escape($errors['new_password_confirm']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="profile-actions">
                    <button class="btn" type="submit">Changer le mot de passe</button>
                    <a class="btn btn-secondary" href="<?= $escape($returnPath) ?>">Retour</a>
                </div>
            </form>
        </section>
    </div>
    <?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
