<?php
$pageTitle = 'Journal d\'audit';
require __DIR__ . '/../partials/header.php';
?>
<div class="journal-container">
    <h1>Journal d'audit</h1>
    
    <!-- Formulaire de filtres -->
    <form class="filter-form" method="GET" action="/admin/journal">
        <div class="filter-row">
            <div class="filter-field">
                <label for="action">Action</label>
                <select name="action" id="action">
                    <option value="">Toutes</option>
                    <?php foreach ($available_actions as $act): ?>
                        <option value="<?= htmlspecialchars($act, ENT_QUOTES, 'UTF-8') ?>" 
                                <?= $filters['action'] === $act ? 'selected' : '' ?>>
                            <?= htmlspecialchars($act, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-field">
                <label for="date_from">Date début</label>
                <input type="date" name="date_from" id="date_from" 
                       value="<?= htmlspecialchars($filters['date_from'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="filter-field">
                <label for="date_to">Date fin</label>
                <input type="date" name="date_to" id="date_to" 
                       value="<?= htmlspecialchars($filters['date_to'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="/admin/journal" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </div>
    </form>

    <?php if ($entries === []): ?>
        <div class="empty">Aucune entrée dans le journal.</div>
    <?php else: ?>
        <div class="journal-stats">
            <span>Total: <?= (int) $pagination['total'] ?> entrées</span>
            <span>Page <?= (int) $pagination['page'] ?> / <?= (int) $pagination['last_page'] ?></span>
        </div>

        <table class="journal-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Utilisateur</th>
                    <th>Entité</th>
                    <th>Détails</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $entry['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge badge-<?= getActionBadgeClass($entry['action']) ?>">
                                <?= htmlspecialchars($entry['action'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($entry['user_id']): ?>
                                <?= htmlspecialchars(($entry['user_prenom'] ?? '') . ' ' . ($entry['user_nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                <small>(<?= htmlspecialchars($entry['user_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>)</small>
                            <?php else: ?>
                                <em>Non connecté</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($entry['entity']): ?>
                                <?= htmlspecialchars($entry['entity'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($entry['entity_id']): ?>
                                    #<?= (int) $entry['entity_id'] ?>
                                <?php endif; ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($entry['details']): ?>
                                <details>
                                    <summary>Voir détails</summary>
                                    <pre><?= htmlspecialchars(json_encode(json_decode($entry['details']), JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8') ?></pre>
                                </details>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($entry['ip_address'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($pagination['last_page'] > 1): ?>
            <div class="pagination">
                <?php if ($pagination['page'] > 1): ?>
                    <a href="?page=<?= $pagination['page'] - 1 ?>" class="btn btn-secondary">Précédent</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                    <?php if ($i === $pagination['page']): ?>
                        <span class="pagination-current"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?>" class="btn btn-secondary"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($pagination['page'] < $pagination['last_page']): ?>
                    <a href="?page=<?= $pagination['page'] + 1 ?>" class="btn btn-secondary">Suivant</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
    .journal-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    .filter-form { background: var(--bg-light); padding: 16px; border-radius: 8px; margin-bottom: 20px; }
    .filter-row { display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end; }
    .filter-field { flex: 1; min-width: 150px; }
    .filter-field label { display: block; margin-bottom: 8px; font-weight: 600; }
    .filter-field input, .filter-field select { width: 100%; padding: 8px; border: 1px solid var(--border); border-radius: 4px; }
    .filter-actions { display: flex; gap: 8px; }
    .journal-stats { display: flex; justify-content: space-between; margin-bottom: 16px; color: var(--text-muted); }
    .journal-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    .journal-table th, .journal-table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--border); }
    .journal-table th { background: var(--bg-light); font-weight: 600; }
    .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
    .badge-login_failed { background: #ffebee; color: #c62828; }
    .badge-password_reset { background: #e3f2fd; color: #1565c0; }
    .badge-email_changed { background: #fff3e0; color: #e65100; }
    .badge-soft_delete { background: #fce4ec; color: #ad1457; }
    .badge-hard_delete { background: #ffebee; color: #c62828; }
    .badge-role_changed { background: #f3e5f5; color: #6a1b9a; }
    .badge-order_status_changed { background: #e8f5e9; color: #2e7d32; }
    details { cursor: pointer; }
    details pre { background: var(--bg-light); padding: 8px; border-radius: 4px; margin-top: 8px; font-size: 12px; overflow-x: auto; }
    .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 20px; }
    .pagination-current { padding: 8px 16px; background: var(--primary); color: white; border-radius: 4px; }
</style>

<?php
require __DIR__ . '/../partials/page-end.php';

// Fonction helper pour la classe du badge
function getActionBadgeClass($action) {
    return match($action) {
        'login_failed' => 'login_failed',
        'password_reset' => 'password_reset',
        'email_changed' => 'email_changed',
        'soft_delete' => 'soft_delete',
        'hard_delete' => 'hard_delete',
        'role_changed' => 'role_changed',
        'order_status_changed' => 'order_status_changed',
        default => ''
    };
}
