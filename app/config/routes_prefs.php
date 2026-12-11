<?php

use app\controllers\PreferenceController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/** @var Router $router */
/** @var Engine $app */
$router->group('/preferences', function (Router $router): void {
    $router->get('', [PreferenceController::class, 'edit']);
    $router->post('', [PreferenceController::class, 'update']);
}, [AuthMiddleware::class, new RoleMiddleware($app, ['user', 'manager', 'admin'])]);
