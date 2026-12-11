<?php

if (!function_exists('__')) {
    function __(string $key): string
    {
        static $catalogues = [];

        $parts = explode('.', $key, 2);
        $module = count($parts) === 2 ? $parts[0] : 'common';
        $label = count($parts) === 2 ? $parts[1] : $parts[0];
        if (preg_match('/\A[a-z0-9_-]+\z/i', $module) !== 1) {
            return $key;
        }

        $locale = $_SESSION['locale'] ?? 'fr';
        if (!in_array($locale, ['fr', 'mg'], true)) {
            $locale = 'fr';
        }

        foreach (array_unique([$locale, 'fr']) as $candidateLocale) {
            $cacheKey = $candidateLocale . '/' . $module;
            if (!array_key_exists($cacheKey, $catalogues)) {
                $file = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'lang'
                    . DIRECTORY_SEPARATOR . $candidateLocale
                    . DIRECTORY_SEPARATOR . $module . '.php';
                $catalogues[$cacheKey] = is_file($file) ? require $file : [];
                if (!is_array($catalogues[$cacheKey])) {
                    $catalogues[$cacheKey] = [];
                }
            }

            if (array_key_exists($label, $catalogues[$cacheKey])) {
                return (string) $catalogues[$cacheKey][$label];
            }
        }

        return $key;
    }
}
