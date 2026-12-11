<?php

namespace app\controllers;

use app\models\EmailVerificationModel;
use app\models\UserModel;
use app\services\AuditLogger;
use app\services\Mailer;
use app\services\RateLimiter;
use app\utils\CsrfHelper;
use app\utils\FlashHelper;
use app\utils\PublicUrl;
use \Flight;

class EmailVerificationController
{
    private EmailVerificationModel $emailVerificationModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->emailVerificationModel = new EmailVerificationModel();
        $this->userModel = new UserModel();
    }

    public function showNotice(): void
    {
        $old = FlashHelper::get('old', []);
        $old = is_array($old) ? $old : [];
        Flight::render('auth/verify_notice', [
            'email' => FlashHelper::get('verification_email', $old['email'] ?? ''),
            'success' => FlashHelper::get('success'),
            'error' => FlashHelper::get('error'),
            'errors' => FlashHelper::get('errors', [])
        ]);
    }

    public function verify(string $token): void
    {
        $verified = $this->emailVerificationModel->verify($token);
        if ($verified === null) {
            FlashHelper::error('Ce lien de vérification est invalide, expiré ou déjà utilisé.');
            Flight::redirect('/verification-email');
            return;
        }

        if ((int) ($_SESSION['user_id'] ?? 0) === $verified['user_id']) {
            $_SESSION['user_email'] = $verified['email'];
            $_SESSION['user_email_verified_at'] = date('Y-m-d H:i:s');
        }

        if ($verified['email_changed']) {
            AuditLogger::log('email_changed', $verified['user_id'], 'users', $verified['user_id']);
        }

        FlashHelper::success('Votre adresse e-mail a été vérifiée.');
        Flight::redirect(isset($_SESSION['user_id']) ? '/profile' : '/login');
    }

    public function resend(): void
    {
        $data = Flight::request()->data->getData();
        $csrfToken = is_string($data['csrf_token'] ?? null) ? $data['csrf_token'] : null;
        if (!CsrfHelper::validateToken($csrfToken)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect('/verification-email');
            return;
        }

        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 255) {
            FlashHelper::withForm(
                ['email' => 'Veuillez saisir une adresse e-mail valide.'],
                ['email' => $email]
            );
            Flight::redirect('/verification-email');
            return;
        }

        $rateKey = 'verify:' . strtolower($email);
        if (!RateLimiter::tooManyAttempts($rateKey, 3, 900)) {
            RateLimiter::hit($rateKey, 900);
            $user = $this->userModel->findForEmailVerification($email);

            if (
                $user
                && (int) $user['actif'] === 1
                && (empty($user['email_verified_at']) || !empty($user['pending_email']))
            ) {
                $destination = !empty($user['pending_email']) ? $user['pending_email'] : $user['email'];
                $token = $this->emailVerificationModel->createToken((int) $user['id'], $destination);
                $link = PublicUrl::forPath('/verifier-email/' . $token);
                Mailer::send(
                    $destination,
                    'Vérification de votre adresse e-mail',
                    "Pour vérifier votre adresse, ouvrez ce lien (valable 24 heures) :\n" . $link
                );
            }
        }

        FlashHelper::set('verification_email', $email);
        FlashHelper::success('Si cette adresse nécessite une vérification, un nouveau lien a été envoyé.');
        Flight::redirect('/verification-email');
    }
}
