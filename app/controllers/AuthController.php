<?php

namespace app\controllers;

use app\models\UserModel;
use app\utils\FlashHelper;
use flight\Engine;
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

        // Créer l'utilisateur
        try {
            $userId = $this->userModel->register($data);
            FlashHelper::success('Compte créé avec succès. Vous pouvez maintenant vous connecter.');
            Flight::redirect('/login');
        } catch (\Exception $e) {
            $errors['general'] = 'Une erreur est survenue lors de la création du compte.';
            FlashHelper::withForm($errors, $this->oldRegistrationInput($data));
            Flight::redirect('/register');
        }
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
            
            $errors['general'] = 'Email ou mot de passe incorrect';
            FlashHelper::withForm($errors, ['email' => trim((string) ($data['email'] ?? ''))]);
            Flight::redirect('/login');
            return;
        }

        // Créer la session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_name'] = trim($user['prenom'] . ' ' . $user['nom']);
        $_SESSION['user_role'] = $user['role'];

        FlashHelper::success('Bienvenue ' . $user['prenom'] . ' !');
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
     * Formulaire mot de passe oublié
     */
    public function forgotPasswordForm()
    {
        Flight::render('auth/forgot_password', [
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'error' => FlashHelper::get('error'),
            'success' => FlashHelper::get('success')
        ]);
    }

    /**
     * Traitement mot de passe oublié
     */
    public function forgotPassword()
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/forgot-password');
            return;
        }

        $errors = [];

        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        if ($email === '') {
            $errors['email'] = 'L\'email est requis';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        } elseif (strlen($email) > 255) {
            $errors['email'] = 'L\'email ne peut pas dépasser 255 caractères';
        }

        if (!empty($errors)) {
            FlashHelper::withForm($errors, ['email' => $email]);
            Flight::redirect('/forgot-password');
            return;
        }

        // Générer le token
        $token = $this->userModel->generateResetToken($email);

        if ($token) {
            // En développement, afficher le lien directement
            $resetLink = Flight::request()->base . '/reset-password/' . $token;
            FlashHelper::success('Lien de réinitialisation : ' . $resetLink);
        } else {
            // Pour la sécurité, ne pas révéler si l'email existe ou non
            FlashHelper::success('Si cet email existe, un lien de réinitialisation a été envoyé.');
        }

        Flight::redirect('/login');
    }

    /**
     * Formulaire réinitialisation mot de passe
     */
    public function resetPasswordForm(string $token)
    {
        if (!$this->userModel->validateResetToken($token)) {
            FlashHelper::error('Ce lien de réinitialisation est invalide ou a expiré.');
            Flight::redirect('/forgot-password');
            return;
        }

        Flight::render('auth/reset_password', [
            'token' => $token,
            'errors' => FlashHelper::get('errors', []),
            'error' => FlashHelper::get('error')
        ]);
    }

    /**
     * Traitement réinitialisation mot de passe
     */
    public function resetPassword(string $token)
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/reset-password/' . $token);
            return;
        }

        $errors = [];

        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        $confirmation = is_string($data['password_confirm'] ?? null) ? $data['password_confirm'] : '';
        if ($password === '') {
            $errors['password'] = 'Le mot de passe est requis';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères';
        }

        if ($confirmation === '') {
            $errors['password_confirm'] = 'La confirmation du mot de passe est requise';
        } elseif ($password !== $confirmation) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas';
        }

        if (!empty($errors)) {
            FlashHelper::set('errors', $errors);
            Flight::redirect('/reset-password/' . $token);
            return;
        }

        if ($this->userModel->resetPassword($token, $data['password'])) {
            FlashHelper::success('Mot de passe réinitialisé avec succès. Vous pouvez maintenant vous connecter.');
            Flight::redirect('/login');
        } else {
            FlashHelper::error('Ce lien de réinitialisation est invalide ou a expiré.');
            Flight::redirect('/forgot-password');
        }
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
