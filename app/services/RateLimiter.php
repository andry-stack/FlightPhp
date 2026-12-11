<?php

namespace app\services;

/**
 * Service de limitation des requêtes (rate limiting)
 * Auteur : andry-stack (ETU 4371)
 */
class RateLimiter
{
    /**
     * Vérifie si trop de tentatives ont été faites pour une clé donnée
     * 
     * @param string $key Clé unique (ex: 'reset:user@example.com')
     * @param int $max Nombre maximum de tentatives autorisées
     * @param int $windowSeconds Fenêtre de temps en secondes
     * @return bool True si trop de tentatives, false sinon
     */
    public static function tooManyAttempts(string $key, int $max, int $windowSeconds): bool
    {
        // TODO: Implémenter la vérification dans la table rate_limits
        return false;
    }

    /**
     * Enregistre une tentative pour une clé donnée
     * 
     * @param string $key Clé unique
     * @param int $windowSeconds Fenêtre de temps en secondes
     * @return void
     */
    public static function hit(string $key, int $windowSeconds): void
    {
        // TODO: Implémenter l'incrémentation dans la table rate_limits
    }
}
