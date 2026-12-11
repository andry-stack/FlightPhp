<?php

namespace app\controllers;

use app\models\UserModel;
use app\models\EmailVerificationModel;
use app\services\Mailer;
use app\utils\FlashHelper;
use app\utils\PublicUrl;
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

    public function index(): void
    {
        $user = $this->userModel->find((int) $_SESSION['user_id']);
        if (!$user) {
            FlashHelper::error('Votre session utilisateur est invalide. Veuillez vous reconnecter.');
            Flight::redirect('/logout');
            return;
        }

        Flight::render('profile/index', [
            'user' => $user,
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', [])
        ]);
    }

    public function updateProfile(): void
    {
        $submitted = Flight::request()->data->getData();
        $userId = (int) $_SESSION['user_id'];
        $data = [
            'nom' => is_scalar($submitted['nom'] ?? null) ? trim((string) $submitted['nom']) : '',
            'email' => is_scalar($submitted['email'] ?? null) ? trim((string) $submitted['email']) : ''
        ];

        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect('/profile');
            return;
        }

        $errors = $this->userModel->validateProfile($data, $userId);
        if ($errors !== []) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/profile#profile-information');
            return;
        }

        $user = $this->userModel->find($userId);
        if (!$user) {
            FlashHelper::error('Votre session utilisateur est invalide. Veuillez vous reconnecter.');
            Flight::redirect('/logout');
            return;
        }

        $emailChanged = strcasecmp($data['email'], (string) $user['email']) !== 0;
        if (!$this->userModel->updateProfile(
            $userId,
            $data['nom'],
            $emailChanged ? $data['email'] : null
        )) {
            FlashHelper::error('La mise à jour du profil a échoué. Vérifiez que le compte existe encore.');
            Flight::redirect('/profile');
            return;
        }

        $_SESSION['user_nom'] = $data['nom'];
        $_SESSION['user_name'] = trim(($_SESSION['user_prenom'] ?? '') . ' ' . $data['nom']);
        if ($emailChanged) {
            $token = (new EmailVerificationModel())->createToken($userId, $data['email']);
            $link = PublicUrl::forPath('/verifier-email/' . $token);
            Mailer::send(
                $data['email'],
                'Confirmez votre nouvelle adresse e-mail',
                "Pour confirmer le changement d’adresse, ouvrez ce lien (valable 24 heures) :\n" . $link
            );
            FlashHelper::success('Votre nom a été modifié. Confirmez votre nouvelle adresse depuis le lien envoyé pour terminer le changement.');
        } else {
            FlashHelper::success('Vos informations ont été mises à jour.');
        }
        Flight::redirect('/profile');
    }

    public function changePassword(): void
    {
        $data = Flight::request()->data->getData();
        $userId = (int) $_SESSION['user_id'];

        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect('/profile');
            return;
        }

        $user = $this->userModel->find($userId);
        if (!$user) {
            FlashHelper::error('Votre session utilisateur est invalide. Veuillez vous reconnecter.');
            Flight::redirect('/logout');
            return;
        }

        $oldPassword = is_string($data['old_password'] ?? null) ? $data['old_password'] : '';
        $newPassword = is_string($data['new_password'] ?? null) ? $data['new_password'] : '';
        $confirmation = is_string($data['new_password_confirm'] ?? null) ? $data['new_password_confirm'] : '';
        $errors = [];

        if ($oldPassword === '' || !password_verify($oldPassword, $user['password_hash'])) {
            $errors['old_password'] = 'L’ancien mot de passe est incorrect';
        }

        if ($newPassword === '') {
            $errors['new_password'] = 'Le nouveau mot de passe est requis';
        } elseif (strlen($newPassword) < 8) {
            $errors['new_password'] = 'Le mot de passe doit contenir au moins 8 caractères';
        }

        if ($confirmation === '') {
            $errors['new_password_confirm'] = 'La confirmation du mot de passe est requise';
        } elseif ($newPassword !== $confirmation) {
            $errors['new_password_confirm'] = 'Les mots de passe ne correspondent pas';
        }

        if ($errors !== []) {
            FlashHelper::set('errors', $errors);
            Flight::redirect('/profile#password');
            return;
        }

        if (!$this->userModel->updatePassword($userId, $newPassword)) {
            FlashHelper::error('La modification du mot de passe a échoué.');
            Flight::redirect('/profile#password');
            return;
        }

        FlashHelper::success('Mot de passe modifié avec succès.');
        Flight::redirect('/profile#password');
    }
}
