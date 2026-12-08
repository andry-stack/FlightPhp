<?php

namespace app\middlewares;

use flight\Engine;

/**
 * Middleware de rôle
 * Vérifie que l'utilisateur a le rôle requis
 * Auteur : Ranton1704 (ETU 4242)
 */
class RoleMiddleware
{
    private Engine $app;
    private array $allowedRoles;

    public function __construct(Engine $app, array $allowedRoles)
    {
        $this->app = $app;
        $this->allowedRoles = $allowedRoles;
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

        if (!in_array($_SESSION['user_role'] ?? null, $this->allowedRoles, true)) {
            $this->app->halt(403, 'Accès non autorisé');
        }
    }
}
