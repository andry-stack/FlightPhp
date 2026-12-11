<?php

/**
 * Routes pour l'administration et la traçabilité (journal d'audit)
 * Géré par : andry-stack (ETU 4371)
 */

use app\controllers\AdminJournalController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/** @var Router $router */
/** @var Engine $app */

// Journal d'audit (réservé à l'administrateur)
$router->group('/admin/journal', function(Router $router) {
    $router->get('', [ AdminJournalController::class, 'index' ]);
}, [ AuthMiddleware::class, new RoleMiddleware($app, ['admin']) ]);
