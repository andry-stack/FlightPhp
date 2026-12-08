<?php

namespace app\utils;

/**
 * Helper de messages flash persistants entre redirections.
 */
class FlashHelper
{
    private static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [];
        }
    }

    public static function set(string $key, mixed $value): void
    {
        self::ensureSession();
        $_SESSION['_flash'][$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::ensureSession();

        if (!array_key_exists($key, $_SESSION['_flash'])) {
            return $default;
        }

        $value = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);

        return $value;
    }

    public static function success(string $message): void
    {
        self::set('success', $message);
    }

    public static function error(string $message): void
    {
        self::set('error', $message);
    }

    public static function withForm(array $errors, array $old): void
    {
        self::set('errors', $errors);
        self::set('old', $old);
    }
}