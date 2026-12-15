<?php

namespace app\api;

class Reponse
{
    public static function ok($data, int $code = 200): void
    {
        Flight::json($data, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }

    public static function vide(int $code = 204): void
    {
        Flight::status($code);
        Flight::stop();
    }
}
