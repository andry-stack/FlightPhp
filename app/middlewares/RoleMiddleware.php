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
    private array $allowedRoles;

    public function __construct(array $allowedRoles)
    {
        $this->allowedRoles = $allowedRoles;
    }

    public function before(Engine $app)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
            return false;
        }

        if (!in_array($_SESSION['user_role'], $this->allowedRoles)) {
            Flight::halt(403, 'Accès non autorisé');
            return false;
        }

        return true;
    }
}
