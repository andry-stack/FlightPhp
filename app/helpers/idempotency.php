<?php

namespace app\helpers;

class IdempotencyHelper
{
    public static function generateKey(): string
    {
        return bin2hex(random_bytes(16));
    }

    public static function getKey(): string
    {
        if (!isset($_SESSION['idempotency_key'])) {
            $_SESSION['idempotency_key'] = self::generateKey();
        }
        return $_SESSION['idempotency_key'];
    }

    public static function clearKey(): void
    {
        unset($_SESSION['idempotency_key']);
    }
}
