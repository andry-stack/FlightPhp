<?php

namespace app\api;

class DeprecationMiddleware
{
    public function before(): void
    {
        $response = \Flight::response();
        $response->header('Deprecation', 'true');
        $response->header('Sunset', 'Sun, 31 Dec 2026 23:59:59 GMT');
        $response->header('Link', '</api/v2/commandes>; rel="successor-version"');
    }
}
