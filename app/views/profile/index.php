<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h2 { color: #333; margin-bottom: 15px; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .info-item label { display: block; color: #666; font-size: 14px; margin-bottom: 5px; }
        .info-item span { color: #333; font-size: 16px; font-weight: 500; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus { outline: none; border-color: #4CAF50; }
        .error { color: #d32f2f; font-size: 12px; margin-top: 5px; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #45a049; }
        .btn-secondary { background: #666; }
        .btn-secondary:hover { background: #555; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .toolbar { display: flex; gap: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mon profil</h1>
        
        <div class="toolbar">
            <a href="/dashboard" class="btn btn-secondary">← Retour au tableau de bord</a>
            <a href="/logout" class="btn" style="background: #f44336;">Déconnexion</a>
        </div>
        
        <?php if (Flight::has('success')): ?>
            <div class="alert alert-success"><?= htmlspecialchars(Flight::get('success')) ?></div>
        <?php endif; ?>
        
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Informations personnelles</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nom</label>
                    <span><?= htmlspecialchars($user['nom']) ?></span>
                </div>
                <div class="info-item">
                    <label>Prénom</label>
                    <span><?= htmlspecialchars($user['prenom']) ?></span>
                </div>
                <div class="info-item">
                    <label>Email</label>
                    <span><?= htmlspecialchars($user['email']) ?></span>
                </div>
                <div class="info-item">
                    <label>Rôle</label>
                    <span>
                        <?php
                        $roleLabels = [
                            'user' => 'Utilisateur',
                            'manager' => 'Gestionnaire',
                            'admin' => 'Administrateur'
                        ];
                        echo htmlspecialchars($roleLabels[$user['role']] ?? $user['role']);
                        ?>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Changer le mot de passe</h2>
            <form method="POST" action="/profile/change-password" id="passwordForm">
                <?= \app\utils\CsrfHelper::field() ?>
                <div class="form-group">
                    <label for="old_password">Ancien mot de passe *</label>
                    <input type="password" id="old_password" name="old_password" required>
                    <?php if (isset($errors['old_password'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['old_password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="new_password">Nouveau mot de passe * (min. 8 caractères)</label>
                    <input type="password" id="new_password" name="new_password" required>
                    <?php if (isset($errors['new_password'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['new_password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="new_password_confirm">Confirmer le nouveau mot de passe *</label>
                    <input type="password" id="new_password_confirm" name="new_password_confirm" required>
                    <?php if (isset($errors['new_password_confirm'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['new_password_confirm']) ?></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn" id="submitBtn">Changer le mot de passe</button>
            </form>
            
            <script>
                document.getElementById('passwordForm').addEventListener('submit', function(e) {
                    const btn = document.getElementById('submitBtn');
                    const originalText = btn.textContent;
                    btn.disabled = true;
                    btn.textContent = 'Envoi en cours...';

                    window.addEventListener('error', function handler() {
                        btn.disabled = false;
                        btn.textContent = originalText;
                        window.removeEventListener('error', handler);
                    });

                    setTimeout(function() {
                        if (btn.disabled) {
                            btn.disabled = false;
                            btn.textContent = originalText;
                        }
                    }, 5000);
                });
            </script>
        </div>
    </div>
</body>
</html>
