<?php

namespace app\middlewares;

use flight\Engine;

/**
 * Middleware d'authentification
 * Redirige vers la connexion si l'utilisateur n'est pas connecté
 * Auteur : Ranton1704 (ETU 4242)
 */
class AuthMiddleware
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            $this->app->response()->header('Location', '/login');
            $this->app->halt(302, '', true);
        }
    }
}
