<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\CustomerController;
use app\controllers\OrderController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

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

	// Routes clients (A - Ranton1704)
	$router->group('/customers', function(Router $router) {
		$router->get('', [ CustomerController::class, 'index' ]);
		$router->get('/@id:[0-9]', [ CustomerController::class, 'show' ]);
	}, [
		AuthMiddleware::class,
		new RoleMiddleware($app, [ 'user', 'manager', 'admin' ])
	]);

	$router->group('/orders', function(Router $router) {
		$router->get('/@id:[0-9]+', [ OrderController::class, 'show' ]);
	}, [
		AuthMiddleware::class,
		new RoleMiddleware($app, [ 'user', 'manager', 'admin' ])
	]);

	$router->group('/api', function(Router $router) use ($app) {
		$router->group('/users', function(Router $router) {
			$router->get('', [ ApiExampleController::class, 'getUsers' ]);
			$router->get('/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
			$router->post('/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
		}, [ new RoleMiddleware($app, [ 'admin' ]) ]);
	});
	
}, [ SecurityHeadersMiddleware::class ]);