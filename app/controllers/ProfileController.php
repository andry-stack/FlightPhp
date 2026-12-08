<?php

namespace app\controllers;

use app\models\UserModel;
use \Flight;

/**
 * Contrôleur pour la gestion du profil utilisateur
 * Auteur : Ranton1704 (ETU 4242)
 */
class ProfileController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Page de profil
     */
    public function index()
    {
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->find($userId);

        if (!$user) {
            Flight::redirect('/login');
            return;
        }

        Flight::render('profile/index', [
            'user' => $user,
            'errors' => Flight::get('errors') ?? []
        ]);
    }

    /**
     * Changement de mot de passe
     */
    public function changePassword()
    {
        $data = Flight::request()->data->getData();
        $userId = $_SESSION['user_id'];

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/profile');
            return;
        }

        $errors = [];

        // Vérifier l'ancien mot de passe
        $user = $this->userModel->find($userId);
        if (!password_verify($data['old_password'], $user['password_hash'])) {
            $errors['old_password'] = 'L\'ancien mot de passe est incorrect';
        }

        if (empty($data['new_password'])) {
            $errors['new_password'] = 'Le nouveau mot de passe est requis';
        } elseif (strlen($data['new_password']) < 8) {
            $errors['new_password'] = 'Le mot de passe doit contenir au moins 8 caractères';
        }

        if (empty($data['new_password_confirm'])) {
            $errors['new_password_confirm'] = 'La confirmation du mot de passe est requise';
        } elseif ($data['new_password'] !== $data['new_password_confirm']) {
            $errors['new_password_confirm'] = 'Les mots de passe ne correspondent pas';
        }

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::redirect('/profile');
            return;
        }

        // Mettre à jour le mot de passe
        try {
            $this->userModel->updatePassword($userId, $data['new_password']);
            Flight::set('success', 'Mot de passe modifié avec succès');
            Flight::redirect('/profile');
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la modification du mot de passe';
            Flight::set('errors', $errors);
            Flight::redirect('/profile');
        }
    }
}
