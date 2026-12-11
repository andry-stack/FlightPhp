<?php

namespace app\services;

use app\config\Database;

/**
 * Service de limitation des requêtes (rate limiting)
 * Auteur : andry-stack (ETU 4371)
 */
class RateLimiter
{
    private static $db;

    /**
     * Initialise la connexion à la base de données
     */
    private static function getDb()
    {
        if (!self::$db) {
            self::$db = Database::getInstance();
        }
        return self::$db;
    }

    /**
     * Nettoie les entrées expirées de la table rate_limits
     */
    private static function cleanExpired(): void
    {
        $sql = "DELETE FROM rate_limits WHERE window_start < datetime('now', '-' || (SELECT window_seconds FROM rate_limits WHERE rate_key = ? LIMIT 1) || ' seconds')";
        // Simplification: nettoyer tout ce qui est plus vieux que 1 heure
        $sql = "DELETE FROM rate_limits WHERE window_start < datetime('now', '-1 hour')";
        self::getDb()->runQuery($sql);
    }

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
        self::cleanExpired();

        $sql = "SELECT hits, window_start FROM rate_limits WHERE rate_key = ?";
        $record = self::getDb()->fetchOne($sql, [$key]);

        if (!$record) {
            return false;
        }

        // Vérifier si la fenêtre est expirée
        $windowStart = strtotime($record['window_start']);
        if (time() - $windowStart > $windowSeconds) {
            // Fenêtre expirée, on peut réinitialiser
            return false;
        }

        return $record['hits'] >= $max;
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
        self::cleanExpired();

        $sql = "SELECT hits, window_start FROM rate_limits WHERE rate_key = ?";
        $record = self::getDb()->fetchOne($sql, [$key]);

        if (!$record) {
            // Nouvelle entrée
            $insertSql = "INSERT INTO rate_limits (rate_key, hits, window_start) VALUES (?, 1, datetime('now'))";
            self::getDb()->runQuery($insertSql, [$key]);
        } else {
            // Vérifier si la fenêtre est expirée
            $windowStart = strtotime($record['window_start']);
            if (time() - $windowStart > $windowSeconds) {
                // Réinitialiser
                $updateSql = "UPDATE rate_limits SET hits = 1, window_start = datetime('now') WHERE rate_key = ?";
                self::getDb()->runQuery($updateSql, [$key]);
            } else {
                // Incrémenter
                $updateSql = "UPDATE rate_limits SET hits = hits + 1 WHERE rate_key = ?";
                self::getDb()->runQuery($updateSql, [$key]);
            }
        }
    }

    /**
     * Réinitialise le compteur pour une clé donnée
     * 
     * @param string $key Clé unique
     * @return void
     */
    public static function clear(string $key): void
    {
        $sql = "DELETE FROM rate_limits WHERE rate_key = ?";
        self::getDb()->runQuery($sql, [$key]);
    }
}
