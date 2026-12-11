<?php

namespace app\middlewares;

use app\utils\FlashHelper;
use flight\Engine;

class VerifiedMiddleware
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['user_email_verified_at'])) {
            FlashHelper::error('Veuillez vérifier votre adresse e-mail avant cette action.');
            $this->app->response()->header('Location', '/verification-email');
            $this->app->halt(302, '', true);
        }
    }
}
