<?php

use app\controllers\ApiExampleController;
use app\controllers\AdminController;
use app\controllers\AuthController;
use app\controllers\CustomerController;
use app\controllers\OrderController;
use app\controllers\DashboardController;
use app\controllers\ArticleController;
use app\controllers\CategoryController;
use app\controllers\ProfileController;
use app\middlewares\VerifiedMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// Page 404 personnalisée
Flight::map('notFound', function() {
    Flight::render('404');
});

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		if (!isset($_SESSION['user_id'])) {
			Flight::redirect('/login');
			return;
		}

		$role = $_SESSION['user_role'] ?? null;
		if ($role === 'user') {
			Flight::redirect('/orders');
		} elseif (in_array($role, ['manager', 'admin'], true)) {
			Flight::redirect('/dashboard');
		} else {
			$app->halt(403, 'Accès non autorisé');
		}
	});

	// Routes d'authentification
	$router->get('/register', [ AuthController::class, 'registerForm' ]);
	$router->post('/register', [ AuthController::class, 'register' ]);
	$router->get('/login', [ AuthController::class, 'loginForm' ]);
	$router->post('/login', [ AuthController::class, 'login' ]);
	$router->get('/logout', [ AuthController::class, 'logout' ]);
	// Routes clients
	$router->group('/customers', function(Router $router) {
		$router->get('', [ CustomerController::class, 'index' ]);
		$router->get('/@id:[0-9]+', [ CustomerController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager']) ]);

	$router->group('/customers', function(Router $router) {
		$router->get('/create', [ CustomerController::class, 'createForm' ]);
		$router->post('/create', [ CustomerController::class, 'create' ]);
		$router->get('/@id:[0-9]+/edit', [ CustomerController::class, 'editForm' ]);
		$router->post('/@id:[0-9]+/edit', [ CustomerController::class, 'update' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager']) ]);
	$router->group('/customers', function(Router $router) {
		$router->post('/@id:[0-9]+/delete', [ CustomerController::class, 'delete' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['manager']) ]);

	// Routes commandes (A - andry-stack)
	$router->group('/orders', function(Router $router) {
		$router->get('', [ OrderController::class, 'index' ]);
		$router->get('/create', [ OrderController::class, 'createForm' ]);
		$router->get('/@id:[0-9]+', [ OrderController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin']) ]);

	$router->group('/orders', function(Router $router) {
		$router->post('/create', [ OrderController::class, 'create' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin']), VerifiedMiddleware::class ]);

	$router->group('/orders', function(Router $router) {
		$router->post('/@id:[0-9]+/cancel', [ OrderController::class, 'cancel' ]);
		$router->post('/@id:[0-9]+/delete', [ OrderController::class, 'delete' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['manager', 'admin']) ]);

	// Route tableau de bord (A - andry-stack)
	$router->group('/dashboard', function(Router $router) {
		$router->get('', [ DashboardController::class, 'index' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['manager', 'admin']) ]);

	// Route profil (B - Ranton1704)
	$router->group('/profile', function(Router $router) {
		$router->get('', [ ProfileController::class, 'index' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin']) ]);

	$router->group('/profile', function(Router $router) {
		$router->post('/update', [ ProfileController::class, 'updateProfile' ]);
		$router->post('/change-password', [ ProfileController::class, 'changePassword' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin']), VerifiedMiddleware::class ]);

	$router->group('/admin/trash', function(Router $router) {
		$router->get('', [ AdminController::class, 'trash' ]);
		$router->post('/purge', [ AdminController::class, 'purge' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['admin']) ]);

	// Routes articles (B - Ranton1704)
	$router->group('/articles', function(Router $router) {
		$router->get('', [ ArticleController::class, 'index' ]);
		$router->get('/@id:[0-9]+', [ ArticleController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin']) ]);

	$router->group('/articles', function(Router $router) {
		$router->get('/create', [ ArticleController::class, 'createForm' ]);
		$router->post('/create', [ ArticleController::class, 'create' ]);
		$router->get('/@id:[0-9]+/edit', [ ArticleController::class, 'editForm' ]);
		$router->post('/@id:[0-9]+/edit', [ ArticleController::class, 'update' ]);
		$router->post('/@id:[0-9]+/delete', [ ArticleController::class, 'delete' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['manager', 'admin']) ]);

	// Routes catégories (B - Ranton1704)
	$router->group('/categories', function(Router $router) {
		$router->get('', [ CategoryController::class, 'index' ]);
		$router->get('/@id:[0-9]+', [ CategoryController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin']) ]);

	$router->group('/categories', function(Router $router) {
		$router->get('/create', [ CategoryController::class, 'createForm' ]);
		$router->post('/create', [ CategoryController::class, 'create' ]);
		$router->get('/@id:[0-9]+/edit', [ CategoryController::class, 'editForm' ]);
		$router->post('/@id:[0-9]+/edit', [ CategoryController::class, 'update' ]);
		$router->post('/@id:[0-9]+/delete', [ CategoryController::class, 'delete' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['manager', 'admin']) ]);

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]+', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]+', [ ApiExampleController::class, 'updateUser' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware($app, ['admin']) ]);

}, [ SecurityHeadersMiddleware::class ]);

// Inclusion des routes séparées pour le niveau 3
// Routes pour la sécurité du compte (géré par Ranton1704)
require_once __DIR__ . '/routes_account.php';

// Routes pour l'administration et la traçabilité (géré par andry-stack)
require_once __DIR__ . '/routes_admin.php';

// Routes séparées pour les préférences et la corbeille (niveau 3, partie 2)
require_once __DIR__ . '/routes_prefs.php';
require_once __DIR__ . '/routes_trash.php';