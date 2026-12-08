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
    public function before(Engine $app)
    {
        // Démarrer la session si non démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
            return false;
        }

        return true;
    }
}
