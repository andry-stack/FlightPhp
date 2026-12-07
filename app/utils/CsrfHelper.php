<?php

namespace app\utils;

/**
 * Helper pour la protection CSRF et anti double soumission
 * Auteur : andry-stack (ETU 4371)
 */
class CsrfHelper
{
    /**
     * Génère un token CSRF et le stocke en session
     */
    public static function generateToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        $_SESSION['csrf_token_time'] = time();
        
        return $token;
    }

    /**
     * Récupère le token CSRF actuel
     */
    public static function getToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return $_SESSION['csrf_token'] ?? self::generateToken();
    }

    /**
     * Vérifie si le token CSRF est valide et consomme le token (anti double soumission)
     */
    public static function validateToken(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token']) || !isset($_SESSION['csrf_token_time'])) {
            return false;
        }
        
        // Token expiré après 1 heure
        if (time() - $_SESSION['csrf_token_time'] > 3600) {
            unset($_SESSION['csrf_token']);
            unset($_SESSION['csrf_token_time']);
            return false;
        }
        
        // Vérifier le token
        $valid = hash_equals($_SESSION['csrf_token'], $token ?? '');
        
        // Consommer le token pour éviter la double soumission
        if ($valid) {
            unset($_SESSION['csrf_token']);
            unset($_SESSION['csrf_token_time']);
        }
        
        return $valid;
    }

    /**
     * Génère le champ HTML caché pour le token
     */
    public static function field(): string
    {
        $token = self::getToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }

    /**
     * Régénère le token après utilisation (si non consommé)
     */
    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        unset($_SESSION['csrf_token']);
        unset($_SESSION['csrf_token_time']);
        self::generateToken();
    }
}
