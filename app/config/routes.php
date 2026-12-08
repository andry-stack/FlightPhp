<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\CustomerController;
use app\controllers\OrderController;
use app\controllers\DashboardController;
use app\controllers\ArticleController;
use app\controllers\CategoryController;
use app\controllers\ProfileController;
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
		$app->render('welcome', [ 'message' => 'You are gonna do great things!' ]);
	});

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	// Routes d'authentification
	$router->get('/register', [ AuthController::class, 'registerForm' ]);
	$router->post('/register', [ AuthController::class, 'register' ]);
	$router->get('/login', [ AuthController::class, 'loginForm' ]);
	$router->post('/login', [ AuthController::class, 'login' ]);
	$router->get('/logout', [ AuthController::class, 'logout' ]);
	$router->get('/forgot-password', [ AuthController::class, 'forgotPasswordForm' ]);
	$router->post('/forgot-password', [ AuthController::class, 'forgotPassword' ]);
	$router->get('/reset-password/@token', [ AuthController::class, 'resetPasswordForm' ]);
	$router->post('/reset-password/@token', [ AuthController::class, 'resetPassword' ]);

	// Routes clients
	$router->group('/customers', function(Router $router) {
		$router->get('', [ CustomerController::class, 'index' ]);
		$router->get('/@id:[0-9]', [ CustomerController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['user', 'manager', 'admin']) ]);

	// Routes commandes (A - andry-stack)
	$router->group('/orders', function(Router $router) {
		$router->get('', [ OrderController::class, 'index' ]);
		$router->get('/create', [ OrderController::class, 'createForm' ]);
		$router->post('/create', [ OrderController::class, 'create' ]);
		$router->get('/@id:[0-9]', [ OrderController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['user', 'manager', 'admin']) ]);

	$router->group('/orders', function(Router $router) {
		$router->post('/@id:[0-9]/cancel', [ OrderController::class, 'cancel' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['manager', 'admin']) ]);

	// Route tableau de bord (A - andry-stack)
	$router->group('/dashboard', function(Router $router) {
		$router->get('', [ DashboardController::class, 'index' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['user', 'manager', 'admin']) ]);

	// Route profil (B - Ranton1704)
	$router->group('/profile', function(Router $router) {
		$router->get('', [ ProfileController::class, 'index' ]);
		$router->post('/change-password', [ ProfileController::class, 'changePassword' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['user', 'manager', 'admin']) ]);

	// Routes articles (B - Ranton1704)
	$router->group('/articles', function(Router $router) {
		$router->get('', [ ArticleController::class, 'index' ]);
		$router->get('/@id:[0-9]', [ ArticleController::class, 'show' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['user', 'manager', 'admin']) ]);

	$router->group('/articles', function(Router $router) {
		$router->get('/create', [ ArticleController::class, 'createForm' ]);
		$router->post('/create', [ ArticleController::class, 'create' ]);
		$router->get('/@id:[0-9]/edit', [ ArticleController::class, 'editForm' ]);
		$router->post('/@id:[0-9]/edit', [ ArticleController::class, 'update' ]);
		$router->post('/@id:[0-9]/delete', [ ArticleController::class, 'delete' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['manager', 'admin']) ]);

	// Routes catégories (B - Ranton1704)
	$router->group('/categories', function(Router $router) {
		$router->get('', [ CategoryController::class, 'index' ]);
		$router->get('/@id:[0-9]', [ CategoryController::class, 'show' ]);
		$router->get('/create', [ CategoryController::class, 'createForm' ]);
		$router->post('/create', [ CategoryController::class, 'create' ]);
		$router->get('/@id:[0-9]/edit', [ CategoryController::class, 'editForm' ]);
		$router->post('/@id:[0-9]/edit', [ CategoryController::class, 'update' ]);
		$router->post('/@id:[0-9]/delete', [ CategoryController::class, 'delete' ]);
	}, [ AuthMiddleware::class, new RoleMiddleware(['manager', 'admin']) ]);

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	
}, [ SecurityHeadersMiddleware::class ]);