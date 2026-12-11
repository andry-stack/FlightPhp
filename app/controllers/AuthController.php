<?php

namespace app\controllers;

use app\models\UserModel;
use app\models\EmailVerificationModel;
use app\models\UserPreference;
use app\services\Mailer;
use app\utils\FlashHelper;
use app\utils\PublicUrl;
use \Flight;

/**
 * Contrôleur pour l'authentification
 * Auteur : Ranton1704 (ETU 4242)
 */
class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Page d'inscription
     */
    public function registerForm()
    {
        // Si déjà connecté, rediriger vers l'accueil
        if (isset($_SESSION['user_id'])) {
            Flight::redirect('/');
            return;
        }

        Flight::render('auth/register', [
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'success' => FlashHelper::get('success'),
            'error' => FlashHelper::get('error')
        ]);
    }

    /**
     * Traitement de l'inscription
     */
    public function register()
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/register');
            return;
        }

        // Validation
        $errors = $this->validateRegister($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $this->oldRegistrationInput($data));
            Flight::redirect('/register');
            return;
        }

        // Vérifier si l'email existe déjà
        if ($this->userModel->emailExists($data['email'])) {
            $errors['email'] = 'Cet email est déjà utilisé';
            FlashHelper::withForm($errors, $this->oldRegistrationInput($data));
            Flight::redirect('/register');
            return;
        }

        // Création du compte : l'adresse reste non vérifiée jusqu'à l'utilisation du lien.
        try {
            $userId = $this->userModel->register($data);
        } catch (\PDOException $e) {
            $errors['general'] = 'Une erreur est survenue lors de la création du compte.';
            FlashHelper::withForm($errors, $this->oldRegistrationInput($data));
            Flight::redirect('/register');
            return;
        }

        $email = trim((string) $data['email']);
        $token = (new EmailVerificationModel())->createToken($userId, $email);
        $link = PublicUrl::forPath('/verifier-email/' . $token);
        Mailer::send(
            $email,
            'Vérification de votre adresse e-mail',
            "Pour vérifier votre adresse, ouvrez ce lien (valable 24 heures) :\n" . $link
        );

        FlashHelper::set('verification_email', $email);
        FlashHelper::success('Compte créé. Consultez le message de vérification envoyé à votre adresse.');
        Flight::redirect('/verification-email');
    }

    /**
     * Page de connexion
     */
    public function loginForm()
    {
        // Si déjà connecté, rediriger vers l'accueil
        if (isset($_SESSION['user_id'])) {
            Flight::redirect('/');
            return;
        }

        Flight::render('auth/login', [
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'success' => FlashHelper::get('success'),
            'error' => FlashHelper::get('error')
        ]);
    }

    /**
     * Traitement de la connexion
     */
    public function login()
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/login');
            return;
        }

        // Validation
        $errors = $this->validateLogin($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, ['email' => trim((string) ($data['email'] ?? ''))]);
            Flight::redirect('/login');
            return;
        }

        // Vérifier les identifiants
        $email = trim((string) $data['email']);
        $password = (string) $data['password'];
        $user = $this->userModel->login($email, $password);

        if (!$user) {
            // Journaliser la connexion échouée
            \app\services\AuditLogger::log('login_failed', null, 'users', null, [
                'email' => $email
            ]);
            
            $errors['general'] = __('common.login_error');
            FlashHelper::withForm($errors, ['email' => trim((string) ($data['email'] ?? ''))]);
            Flight::redirect('/login');
            return;
        }

        $preferences = (new UserPreference())->getOrCreate((int) $user['id']);

        // Créer la session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_name'] = trim($user['prenom'] . ' ' . $user['nom']);
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email_verified_at'] = $user['email_verified_at'] ?? null;
        $_SESSION['locale'] = $preferences['locale'];
        $_SESSION['notifications_enabled'] = $preferences['notifications_enabled'];

        if (empty($user['email_verified_at'])) {
            FlashHelper::set('verification_email', $user['email']);
            FlashHelper::success(
                'Bienvenue ' . $user['prenom'] . ' ! Vérifiez votre adresse e-mail avant de créer une commande ou modifier votre profil.'
            );
        } else {
            FlashHelper::success('Bienvenue ' . $user['prenom'] . ' !');
        }
        Flight::redirect('/');
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        Flight::redirect('/login');
    }

    /**
     * Validation des données d'inscription
     */
    private function validateRegister(array $data): array
    {
        $errors = [];

        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        $nom = is_string($data['nom'] ?? null) ? trim($data['nom']) : '';
        $prenom = is_string($data['prenom'] ?? null) ? trim($data['prenom']) : '';

        if ($email === '') {
            $errors['email'] = 'L\'email est requis';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        } elseif (strlen($email) > 255) {
            $errors['email'] = 'L\'email ne peut pas dépasser 255 caractères';
        }

        if ($password === '') {
            $errors['password'] = 'Le mot de passe est requis';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères';
        }

        $confirmation = is_string($data['password_confirm'] ?? null) ? $data['password_confirm'] : '';
        if ($confirmation === '') {
            $errors['password_confirm'] = 'La confirmation du mot de passe est requise';
        } elseif ($password !== $confirmation) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas';
        }

        if ($nom === '') {
            $errors['nom'] = 'Le nom est requis';
        } elseif (strlen($nom) > 100) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 100 caractères';
        }

        if ($prenom === '') {
            $errors['prenom'] = 'Le prénom est requis';
        } elseif (strlen($prenom) > 100) {
            $errors['prenom'] = 'Le prénom ne peut pas dépasser 100 caractères';
        }

        return $errors;
    }

    /**
     * Validation des données de connexion
     */
    private function validateLogin(array $data): array
    {
        $errors = [];

        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';

        if ($email === '') {
            $errors['email'] = 'L\'email est requis';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        }

        if ($password === '') {
            $errors['password'] = 'Le mot de passe est requis';
        }

        return $errors;
    }

    private function oldRegistrationInput(array $data): array
    {
        return [
            'email' => trim((string) ($data['email'] ?? '')),
            'nom' => trim((string) ($data['nom'] ?? '')),
            'prenom' => trim((string) ($data['prenom'] ?? ''))
        ];
    }

}
