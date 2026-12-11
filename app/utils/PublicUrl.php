<?php

namespace app\utils;

class PublicUrl
{
    public static function forPath(string $path): string
    {
        if ($path === '' || $path[0] !== '/') {
            throw new \InvalidArgumentException('Le chemin d’URL doit commencer par /.');
        }

        $baseUrl = getenv('APP_URL');
        $baseUrl = $baseUrl === false || trim($baseUrl) === '' ? 'http://localhost:8000' : trim($baseUrl);
        $parts = parse_url($baseUrl);

        if (
            !is_array($parts)
            || !isset($parts['scheme'], $parts['host'])
            || !in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            || array_intersect(['user', 'pass', 'query', 'fragment'], array_keys($parts)) !== []
        ) {
            throw new \RuntimeException('APP_URL doit être une URL publique http(s) sans identifiants ni paramètres.');
        }

        return rtrim($baseUrl, '/') . $path;
    }
}
