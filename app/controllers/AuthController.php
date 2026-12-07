<?php

namespace app\controllers;

use app\models\UserModel;
use flight\Engine;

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
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? []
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
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/register');
            return;
        }

        // Validation
        $errors = $this->validateRegister($data);

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/register');
            return;
        }

        // Vérifier si l'email existe déjà
        if ($this->userModel->emailExists($data['email'])) {
            $errors['email'] = 'Cet email est déjà utilisé';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/register');
            return;
        }

        // Créer l'utilisateur
        try {
            $userId = $this->userModel->register($data);
            Flight::set('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');
            Flight::redirect('/login');
        } catch (\Exception $e) {
            $errors['general'] = 'Une erreur est survenue lors de la création du compte.';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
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
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? []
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
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/login');
            return;
        }

        // Validation
        $errors = $this->validateLogin($data);

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/login');
            return;
        }

        // Vérifier les identifiants
        $user = $this->userModel->login($data['email'], $data['password']);

        if (!$user) {
            $errors['general'] = 'Email ou mot de passe incorrect';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/login');
            return;
        }

        // Créer la session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_role'] = $user['role'];

        Flight::set('success', 'Bienvenue ' . $user['prenom'] . ' !');
        Flight::redirect('/');
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
        session_destroy();
        Flight::redirect('/login');
    }

    /**
     * Validation des données d'inscription
     */
    private function validateRegister(array $data): array
    {
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'L\'email est requis';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Le mot de passe est requis';
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères';
        }

        if (empty($data['password_confirm'])) {
            $errors['password_confirm'] = 'La confirmation du mot de passe est requise';
        } elseif ($data['password'] !== $data['password_confirm']) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas';
        }

        if (empty($data['nom'])) {
            $errors['nom'] = 'Le nom est requis';
        }

        if (empty($data['prenom'])) {
            $errors['prenom'] = 'Le prénom est requis';
        }

        return $errors;
    }

    /**
     * Validation des données de connexion
     */
    private function validateLogin(array $data): array
    {
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'L\'email est requis';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Le mot de passe est requis';
        }

        return $errors;
    }
}
