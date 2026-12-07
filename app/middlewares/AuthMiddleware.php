<?php

namespace app\middlewares;

use flight\Engine;

class AuthMiddleware
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->app->response()->header('Location', '/login');
            $this->app->halt(302, '', true);
        }
    }
}
