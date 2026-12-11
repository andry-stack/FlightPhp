<?php

namespace app\controllers;

use app\models\PasswordResetModel;
use app\models\UserModel;
use app\services\AuditLogger;
use app\services\Mailer;
use app\services\RateLimiter;
use app\utils\CsrfHelper;
use app\utils\FlashHelper;
use app\utils\PublicUrl;
use \Flight;

class PasswordResetController
{
    private PasswordResetModel $passwordResetModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->passwordResetModel = new PasswordResetModel();
        $this->userModel = new UserModel();
    }

    public function showForm(): void
    {
        Flight::render('auth/forgot_password', [
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'success' => FlashHelper::get('success'),
            'error' => FlashHelper::get('error')
        ]);
    }

    public function request(): void
    {
        $data = Flight::request()->data->getData();
        $csrfToken = is_string($data['csrf_token'] ?? null) ? $data['csrf_token'] : null;
        if (!CsrfHelper::validateToken($csrfToken)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 255) {
            FlashHelper::withForm(
                ['email' => 'Veuillez saisir une adresse e-mail valide.'],
                ['email' => $email]
            );
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        $rateKey = 'reset:' . strtolower($email);
        if (!RateLimiter::tooManyAttempts($rateKey, 3, 900)) {
            RateLimiter::hit($rateKey, 900);
            $user = $this->userModel->findByEmail($email);

            if ($user && (int) $user['actif'] === 1) {
                $token = $this->passwordResetModel->createToken((int) $user['id']);
                $link = PublicUrl::forPath('/reinitialiser/' . $token);
                Mailer::send(
                    $email,
                    'Réinitialisation de votre mot de passe',
                    "Pour choisir un nouveau mot de passe, ouvrez ce lien (valable 30 minutes) :\n" . $link
                );
            }
        }

        FlashHelper::success('Si cette adresse correspond à un compte actif, un lien de réinitialisation a été envoyé.');
        Flight::redirect('/mot-de-passe-oublie');
    }

    public function showResetForm(string $token): void
    {
        if (!$this->passwordResetModel->isTokenValid($token)) {
            FlashHelper::error('Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        Flight::render('auth/reset_password', [
            'token' => $token,
            'errors' => FlashHelper::get('errors', []),
            'error' => FlashHelper::get('error')
        ]);
    }

    public function reset(string $token): void
    {
        $data = Flight::request()->data->getData();
        $csrfToken = is_string($data['csrf_token'] ?? null) ? $data['csrf_token'] : null;
        if (!CsrfHelper::validateToken($csrfToken)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect('/reinitialiser/' . rawurlencode($token));
            return;
        }

        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        $confirmation = is_string($data['password_confirm'] ?? null) ? $data['password_confirm'] : '';
        $errors = [];

        if (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($confirmation === '' || $password !== $confirmation) {
            $errors['password_confirm'] = 'La confirmation du mot de passe ne correspond pas.';
        }

        if ($errors !== []) {
            FlashHelper::set('errors', $errors);
            Flight::redirect('/reinitialiser/' . rawurlencode($token));
            return;
        }

        $userId = $this->passwordResetModel->resetPassword($token, $password);
        if ($userId === null) {
            FlashHelper::error('Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        AuditLogger::log('password_reset', $userId, 'users', $userId);
        FlashHelper::success('Votre mot de passe a été modifié. Vous pouvez maintenant vous connecter.');
        Flight::redirect('/login');
    }
}
