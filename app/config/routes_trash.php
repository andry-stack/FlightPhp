<?php

use app\controllers\TrashController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/** @var Router $router */
/** @var Engine $app */

// Routes de la corbeille (réservé à l'administrateur)
$router->group('/admin/trash', function(Router $router) {
    $router->get('', [ TrashController::class, 'index' ]);
    $router->post('/restore/@entity/@id', [ TrashController::class, 'restore' ]);
    $router->post('/destroy/@entity/@id', [ TrashController::class, 'destroy' ]);
}, [ AuthMiddleware::class, new RoleMiddleware($app, ['admin']) ]);
