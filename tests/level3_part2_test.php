<?php

require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'helpers' . DIRECTORY_SEPARATOR . 'i18n.php';
require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'migrate_level3_part2.php';

use app\models\ArticleModel;
use app\models\OrderModel;
use app\models\UserPreference;
use app\utils\CsrfHelper;
use flight\database\PdoWrapper;
use flight\Engine;

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$engine = new Engine();
$engine->path(dirname(__DIR__));
Flight::setEngine($engine);
$engine->register('db', PdoWrapper::class, ['sqlite::memory:', null, null]);
$db = Flight::db();
$db->exec(file_get_contents(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql'));

$db->runQuery(
    "INSERT INTO users (email, password_hash, role, nom, prenom)
     VALUES ('seller@example.test', 'hash', 'user', 'Vendeur', 'Un'),
            ('manager@example.test', 'hash', 'manager', 'Gestionnaire', 'Deux')"
);
$db->runQuery("INSERT INTO categories (nom) VALUES ('Outillage')");
$categoryId = (int) $db->fetchField("SELECT id FROM categories WHERE nom = 'Outillage'");
$db->runQuery(
    'INSERT INTO articles (reference, nom, categorie_id, prix_achat, prix_vente, stock, stock_min, stock_threshold)
     VALUES (?, ?, ?, 1, 2, ?, 5, ?), (?, ?, ?, 1, 2, ?, 5, ?), (?, ?, ?, 1, 2, ?, 5, ?), (?, ?, ?, 1, 2, ?, 5, ?)',
    [
        'EQ-AT', 'Au seuil', $categoryId, 5, 5,
        'EQ-SO', 'Sous le seuil', $categoryId, 2, 5,
        'EQ-OK', 'Au-dessus', $categoryId, 6, 5,
        'EQ-DEL', 'Supprimé', $categoryId, 1, 5
    ]
);
$db->runQuery("UPDATE articles SET deleted_at = CURRENT_TIMESTAMP WHERE reference = 'EQ-DEL'");

$articleModel = new ArticleModel();
$lowStock = $articleModel->findLowStock();
expect(count($lowStock) === 2, 'Les articles au seuil et en dessous doivent être signalés, sans inclure les supprimés.');
$lowStockPage = $articleModel->paginate(1, 10, null, null, null, null, 'low');
expect((int) $lowStockPage['total'] === 2, 'Le filtre de liste stock bas doit correspondre aux alertes.');
expect(
    isset($articleModel->validate([
        'reference' => 'EQ-BAD',
        'nom' => 'Seuil négatif',
        'categorie_id' => $categoryId,
        'prix_achat' => 1,
        'prix_vente' => 2,
        'stock' => 1,
        'stock_threshold' => -1
    ])['stock_threshold']),
    'Un seuil négatif doit être rejeté.'
);

$sellerId = (int) $db->fetchField("SELECT id FROM users WHERE email = 'seller@example.test'");
$managerId = (int) $db->fetchField("SELECT id FROM users WHERE email = 'manager@example.test'");
$db->runQuery("INSERT INTO clients (nom) VALUES ('Client test')");
$clientId = (int) $db->fetchField("SELECT id FROM clients WHERE nom = 'Client test'");
$lateDate = date('Y-m-d H:i:s', time() - (50 * 3600));
$recentDate = date('Y-m-d H:i:s', time() - (12 * 3600));
$db->runQuery(
    'INSERT INTO commandes (client_id, utilisateur_id, date_commande, statut, deleted_at)
     VALUES (?, ?, ?, ?, NULL), (?, ?, ?, ?, NULL), (?, ?, ?, ?, NULL), (?, ?, ?, ?, CURRENT_TIMESTAMP)',
    [
        $clientId, $sellerId, $lateDate, 'en_cours',
        $clientId, $sellerId, $recentDate, 'en_cours',
        $clientId, $managerId, $lateDate, 'payee',
        $clientId, $sellerId, $lateDate, 'en_cours'
    ]
);

$orderModel = new OrderModel();
expect(count($orderModel->findLate()) === 1, 'Seule une commande en_cours de plus de 48 heures doit être en retard.');
expect(count($orderModel->findLate($sellerId)) === 1, 'Le filtre vendeur ne doit exposer que ses commandes en retard.');
$latePage = $orderModel->paginate(1, 10, null, 'all', 'all', '', 'late');
expect((int) $latePage['total'] === 1, 'Le filtre de liste des commandes en retard doit appliquer le seuil de 48 heures.');
$lateOrders = $orderModel->findLate();
$low_stock = $lowStock;
$late_orders = $lateOrders;
ob_start();
require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'views'
    . DIRECTORY_SEPARATOR . 'dashboard' . DIRECTORY_SEPARATOR . 'alerts.php';
$alertMarkup = ob_get_clean();
expect(
    strpos($alertMarkup, 'href="/articles?stock=low"') !== false
    && strpos($alertMarkup, 'href="/orders?filter=late"') !== false
    && strpos($alertMarkup, 'aria-hidden="true"') !== false,
    'Les alertes doivent afficher un texte/icône et pointer vers les deux listes filtrées.'
);

$preferences = new UserPreference();
$sellerPreferences = $preferences->getOrCreate($sellerId);
expect($sellerPreferences['locale'] === 'fr' && $sellerPreferences['notifications_enabled'], 'Les préférences doivent avoir des valeurs par défaut sûres.');
$preferences->update($sellerId, 'mg', false);
$persisted = $preferences->getOrCreate($sellerId);
$managerPreferences = $preferences->getOrCreate($managerId);
expect($persisted['locale'] === 'mg' && !$persisted['notifications_enabled'], 'Les préférences doivent être persistées pour leur utilisateur.');
expect($managerPreferences['locale'] === 'fr' && $managerPreferences['notifications_enabled'], 'Les préférences doivent rester isolées entre utilisateurs.');
$_SESSION['locale'] = 'mg';
expect(__('common.dashboard') === 'Tabilao ankapobeny', 'Le catalogue malgache doit être chargé selon la préférence.');
$_SESSION['locale'] = 'invalid';
expect(__('common.dashboard') === 'Tableau de bord', 'Une langue invalide doit retomber sur le français.');
$csrfToken = CsrfHelper::generateToken();
expect(CsrfHelper::validateToken($csrfToken), 'Un jeton CSRF valide doit être accepté.');
expect(!CsrfHelper::validateToken($csrfToken), 'Un jeton CSRF consommé doit être refusé.');

$legacyDb = new PDO('sqlite::memory:');
$legacyDb->exec('CREATE TABLE users (id INTEGER PRIMARY KEY)');
$legacyDb->exec('CREATE TABLE articles (id INTEGER PRIMARY KEY, stock INTEGER NOT NULL, stock_min INTEGER NOT NULL)');
$legacyDb->exec('INSERT INTO users (id) VALUES (1)');
$legacyDb->exec('INSERT INTO articles (id, stock, stock_min) VALUES (1, 2, 8)');
migrateLevel3Part2($legacyDb);
expect((int) $legacyDb->query('SELECT stock_threshold FROM articles WHERE id = 1')->fetchColumn() === 8, 'La migration doit reprendre le seuil historique stock_min.');
$legacyDb->exec('UPDATE articles SET stock_threshold = 3 WHERE id = 1');
migrateLevel3Part2($legacyDb);
expect((int) $legacyDb->query('SELECT stock_threshold FROM articles WHERE id = 1')->fetchColumn() === 3, 'La migration rejouée ne doit pas écraser un seuil personnalisé.');
expect(
    (int) $legacyDb->query('SELECT COUNT(*) FROM sqlite_master WHERE type = "table" AND name = "user_preferences"')->fetchColumn() === 1,
    'La migration doit créer la table des préférences.'
);

$stagedDb = new PDO('sqlite::memory:');
$stagedDb->exec('CREATE TABLE users (id INTEGER PRIMARY KEY)');
$stagedDb->exec(
    'CREATE TABLE articles (
        id INTEGER PRIMARY KEY,
        stock INTEGER NOT NULL,
        stock_min INTEGER NOT NULL,
        stock_threshold INTEGER NOT NULL DEFAULT 5
    )'
);
$stagedDb->exec('INSERT INTO users (id) VALUES (1)');
$stagedDb->exec(
    'INSERT INTO articles (id, stock, stock_min, stock_threshold)
     VALUES (1, 2, 8, 5), (2, 25, 5, 30)'
);
migrateLevel3Part2($stagedDb);
expect(
    (int) $stagedDb->query('SELECT stock_threshold FROM articles WHERE id = 1')->fetchColumn() === 8,
    'La migration doit reporter les seuils stock_min dans une base utilisant déjà la colonne.'
);
expect(
    (int) $stagedDb->query('SELECT stock_threshold FROM articles WHERE id = 2')->fetchColumn() === 30,
    'La migration ne doit pas écraser un seuil personnalisé.'
);

$seedDb = new PDO('sqlite::memory:');
$seedDb->exec(file_get_contents(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql'));
$seedDb->exec(file_get_contents(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'seed.sql'));
expect(
    (int) $seedDb->query("SELECT stock_threshold FROM articles WHERE reference = 'MART01'")->fetchColumn() === 30,
    'Le jeu de données doit inclure un seuil de démonstration personnalisé.'
);
expect(
    (int) $seedDb->query(
        "SELECT COUNT(*) FROM commandes
         WHERE statut = 'en_cours' AND deleted_at IS NULL
           AND date_commande < datetime('now', '-48 hours')"
    )->fetchColumn() > 0,
    'Les données de démonstration doivent contenir une commande en retard.'
);

fwrite(STDOUT, "OK: seuils, alertes de retard, préférences, langues et migration.\n");
