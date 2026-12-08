<?php

namespace app\utils;

class NavigationHelper
{
    public static function sanitizeReturnTo($candidate, string $fallback): string
    {
        if (!is_string($candidate) || $candidate === '' || str_contains($candidate, '\\')
            || str_contains($candidate, "\r") || str_contains($candidate, "\n")) {
            return $fallback;
        }

        $parts = parse_url($candidate);
        if ($parts === false || isset($parts['scheme']) || isset($parts['host'])
            || !isset($parts['path']) || !str_starts_with($parts['path'], '/')
            || str_starts_with($parts['path'], '//')) {
            return $fallback;
        }

        return $candidate;
    }

    public static function withReturnTo(string $url, string $returnTo): string
    {
        return $url . (str_contains($url, '?') ? '&' : '?') . 'return_to=' . rawurlencode($returnTo);
    }
}
