<?php

namespace app\middlewares;

use flight\Engine;

class RoleMiddleware
{
    protected Engine $app;
    protected array $allowedRoles;

    public function __construct(Engine $app, array $allowedRoles)
    {
        $this->app = $app;
        $this->allowedRoles = $allowedRoles;
    }

    public function before(array $params): void
    {
        $userRole = $_SESSION['user_role'] ?? null;

        if (!in_array($userRole, $this->allowedRoles, true)) {
            $this->app->halt(403, 'Accès interdit', true);
        }
    }
}
