<?php
$old = $old ?? $customer;
$errors = $errors ?? [];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le client - Gestion Quincaillerie</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; background: white; padding: 24px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { box-sizing: border-box; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .error { color: #b00020; margin-top: 5px; }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        .btn { padding: 10px 16px; border: 0; border-radius: 4px; background: #4caf50; color: white; text-decoration: none; cursor: pointer; }
        .btn-secondary { background: #666; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <div class="container">
        <h1>Modifier le client</h1>
        <?php if (isset($errors['general'])): ?>
            <p class="error"><?= $escape($errors['general']) ?></p>
        <?php endif; ?>

        <form method="POST" action="/customers/<?= (int) $customer['id'] ?>/edit" data-loading-form>
            <?= \app\utils\CsrfHelper::field() ?>
            <input type="hidden" name="return_to" value="<?= $escape($return_to ?? '/customers') ?>">
            <?php foreach ([
                'nom' => 'Nom',
                'prenom' => 'Prénom',
                'email' => 'Email',
                'telephone' => 'Téléphone',
                'adresse' => 'Adresse',
                'code_postal' => 'Code postal',
                'ville' => 'Ville'
            ] as $field => $label): ?>
                <div class="form-group">
                    <label for="<?= $field ?>"><?= $label ?><?= $field === 'nom' ? ' *' : '' ?></label>
                    <input
                        type="<?= $field === 'email' ? 'email' : 'text' ?>"
                        id="<?= $field ?>"
                        name="<?= $field ?>"
                        value="<?= $escape($old[$field] ?? '') ?>"
                        <?= $field === 'nom' ? 'required maxlength="100"' : '' ?>
                        <?= $field === 'email' ? 'maxlength="255"' : '' ?>
                    >
                    <?php if (isset($errors[$field])): ?>
                        <div class="error"><?= $escape($errors[$field]) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="4"><?= $escape($old['notes'] ?? '') ?></textarea>
                <?php if (isset($errors['notes'])): ?>
                    <div class="error"><?= $escape($errors['notes']) ?></div>
                <?php endif; ?>
            </div>

            <div class="actions">
                <button class="btn" type="submit">Enregistrer</button>
                <a class="btn btn-secondary" href="<?= $escape(\app\utils\NavigationHelper::withReturnTo('/customers/' . (int) $customer['id'], $return_to ?? '/customers')) ?>">Annuler</a>
            </div>
        </form>
    </div>
    <?php require __DIR__ . '/../partials/page-end.php'; ?>
</body>
</html>
