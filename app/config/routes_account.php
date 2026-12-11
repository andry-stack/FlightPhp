<?php

use app\controllers\EmailVerificationController;
use app\controllers\PasswordResetController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;

/** @var Router $router */
$router->group('', function (Router $router): void {
    $router->get('/mot-de-passe-oublie', [PasswordResetController::class, 'showForm']);
    $router->post('/mot-de-passe-oublie', [PasswordResetController::class, 'request']);
    $router->get('/reinitialiser/@token', [PasswordResetController::class, 'showResetForm']);
    $router->post('/reinitialiser/@token', [PasswordResetController::class, 'reset']);

    $router->get('/verification-email', [EmailVerificationController::class, 'showNotice']);
    $router->post('/renvoyer-verification', [EmailVerificationController::class, 'resend']);
    $router->get('/verifier-email/@token', [EmailVerificationController::class, 'verify']);

    $router->get('/forgot-password', [PasswordResetController::class, 'showForm']);
    $router->post('/forgot-password', [PasswordResetController::class, 'request']);
    $router->get('/reset-password/@token', [PasswordResetController::class, 'showResetForm']);
    $router->post('/reset-password/@token', [PasswordResetController::class, 'reset']);
}, [SecurityHeadersMiddleware::class]);
