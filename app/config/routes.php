<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\CustomerController;
use app\controllers\OrderController;
use app\controllers\DashboardController;
use app\controllers\ArticleController;
use app\controllers\CategoryController;
use app\controllers\ProfileController;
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
	$router->get('/customers', [ CustomerController::class, 'index' ]);
	$router->get('/customers/@id:[0-9]', [ CustomerController::class, 'show' ]);

	// Routes commandes (A - andry-stack)
	$router->get('/orders', [ OrderController::class, 'index' ]);
	$router->get('/orders/create', [ OrderController::class, 'createForm' ]);
	$router->post('/orders/create', [ OrderController::class, 'create' ]);
	$router->get('/orders/@id:[0-9]', [ OrderController::class, 'show' ]);
	$router->post('/orders/@id:[0-9]/cancel', [ OrderController::class, 'cancel' ]);

	// Route tableau de bord (A - andry-stack)
	$router->get('/dashboard', [ DashboardController::class, 'index' ]);

	// Route profil (B - Ranton1704)
	$router->get('/profile', [ ProfileController::class, 'index' ]);
	$router->post('/profile/change-password', [ ProfileController::class, 'changePassword' ]);

	// Routes articles (B - Ranton1704)
	$router->get('/articles', [ ArticleController::class, 'index' ]);
	$router->get('/articles/create', [ ArticleController::class, 'createForm' ]);
	$router->post('/articles/create', [ ArticleController::class, 'create' ]);
	$router->get('/articles/@id:[0-9]', [ ArticleController::class, 'show' ]);
	$router->get('/articles/@id:[0-9]/edit', [ ArticleController::class, 'editForm' ]);
	$router->post('/articles/@id:[0-9]/edit', [ ArticleController::class, 'update' ]);
	$router->post('/articles/@id:[0-9]/delete', [ ArticleController::class, 'delete' ]);

	// Routes catégories (B - Ranton1704)
	$router->get('/categories', [ CategoryController::class, 'index' ]);
	$router->get('/categories/create', [ CategoryController::class, 'createForm' ]);
	$router->post('/categories/create', [ CategoryController::class, 'create' ]);
	$router->get('/categories/@id:[0-9]', [ CategoryController::class, 'show' ]);
	$router->get('/categories/@id:[0-9]/edit', [ CategoryController::class, 'editForm' ]);
	$router->post('/categories/@id:[0-9]/edit', [ CategoryController::class, 'update' ]);
	$router->post('/categories/@id:[0-9]/delete', [ CategoryController::class, 'delete' ]);

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	
}, [ SecurityHeadersMiddleware::class ]);