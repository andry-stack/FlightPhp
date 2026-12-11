<?php if (isset($_SESSION['user_id'])): ?>
    <form class="language-switcher" method="POST" action="/preferences">
        <?= \app\utils\CsrfHelper::field() ?>
        <input type="hidden" name="notifications_enabled" value="<?= !empty($_SESSION['notifications_enabled']) ? '1' : '0' ?>">
        <label for="quick-locale"><?= __('common.language') ?></label>
        <select id="quick-locale" name="locale" onchange="this.form.submit()">
            <option value="fr" <?= ($_SESSION['locale'] ?? 'fr') === 'fr' ? 'selected' : '' ?>>Français</option>
            <option value="mg" <?= ($_SESSION['locale'] ?? 'fr') === 'mg' ? 'selected' : '' ?>>Malagasy</option>
        </select>
        <noscript><button class="btn btn-secondary" type="submit"><?= __('common.save') ?></button></noscript>
    </form>
<?php endif; ?>
