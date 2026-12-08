<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gestion Quincaillerie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 40px 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;
        }
        input:focus { outline: none; border-color: #4CAF50; }
        .error { color: #d32f2f; font-size: 12px; margin-top: 5px; }
        .btn { display: inline-block; padding: 12px 24px; background: #4CAF50; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        .btn:hover { background: #45a049; }
        .link { text-align: center; margin-top: 15px; }
        .link a { color: #4CAF50; text-decoration: none; }
        .link a:hover { text-decoration: underline; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Inscription</h1>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="status"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="/register" id="registerForm">
            <?= \app\utils\CsrfHelper::field() ?>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" maxlength="255" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" maxlength="100" value="<?= htmlspecialchars($old['nom'] ?? '') ?>" required>
                <?php if (isset($errors['nom'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['nom']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" maxlength="100" value="<?= htmlspecialchars($old['prenom'] ?? '') ?>" required>
                <?php if (isset($errors['prenom'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['prenom']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe * (min. 8 caractères)</label>
                <input type="password" id="password" name="password" minlength="8" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe *</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
                <?php if (isset($errors['password_confirm'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['password_confirm']) ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn" id="submitBtn">S'inscrire</button>
        </form>
        
        <script>
            document.getElementById('registerForm').addEventListener('submit', function(e) {
                const btn = document.getElementById('submitBtn');
                const originalText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Envoi en cours...';

                // Réactiver le bouton en cas d'erreur réseau
                window.addEventListener('error', function handler() {
                    btn.disabled = false;
                    btn.textContent = originalText;
                    window.removeEventListener('error', handler);
                });

                // Réactiver le bouton si la page ne se recharge pas après 5 secondes
                setTimeout(function() {
                    if (btn.disabled) {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                }, 5000);
            });
        </script>
        
        <div class="link">
            <a href="/login">Déjà un compte ? Se connecter</a>
        </div>
    </div>
</body>
</html>
