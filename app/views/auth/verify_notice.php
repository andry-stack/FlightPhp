<?php
$errors = $errors ?? [];
$email = $email ?? '';
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérifier mon adresse e-mail - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .verification-card { max-width: 520px; margin: 48px auto; padding: 28px; }
        .verification-card h1 { margin-top: 0; }
        .verification-form { display: grid; gap: 14px; }
        .verification-form label { font-weight: 700; }
        .verification-form input { width: 100%; }
        .verification-error { color: #8d2027; }
        .verification-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <main class="card verification-card">
        <h1>Vérifier votre adresse e-mail</h1>
        <p>Consultez le message de vérification. Pour cet environnement, les e-mails simulés sont enregistrés dans <code>storage/logs/mail.log</code>.</p>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="status"><?= $escape($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert"><?= $escape($error) ?></div>
        <?php endif; ?>
        <?php if (isset($errors['email'])): ?>
            <div class="verification-error" role="alert"><?= $escape($errors['email']) ?></div>
        <?php endif; ?>

        <form class="verification-form" method="POST" action="/renvoyer-verification">
            <?= \app\utils\CsrfHelper::field() ?>
            <div>
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" maxlength="255" value="<?= $escape($email) ?>" required>
            </div>
            <div class="verification-actions">
                <button class="btn" type="submit">Renvoyer le lien</button>
                <a class="btn btn-secondary" href="/login">Retour à la connexion</a>
            </div>
        </form>
    </main>
</body>
</html>
