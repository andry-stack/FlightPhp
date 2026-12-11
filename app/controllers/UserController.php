<?php

namespace app\controllers;

use app\models\UserModel;
use app\utils\FlashHelper;
use app\utils\NavigationHelper;
use \Flight;

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        if (($_SESSION['user_role'] ?? null) !== 'admin') {
            Flight::halt(403, 'Accès non autorisé');
        }

        $users = $this->userModel->paginate(1, 50);
        Flight::render('users/index', ['users' => $users]);
    }

    public function changeRole(string $id): void
    {
        if (($_SESSION['user_role'] ?? null) !== 'admin') {
            Flight::halt(403, 'Accès non autorisé');
        }

        $id = (int) $id;
        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/users');

        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Rechargez la page et réessayez.');
            Flight::redirect($returnTo);
            return;
        }

        $newRole = is_string($data['role'] ?? null) ? $data['role'] : '';
        if (!in_array($newRole, ['user', 'manager', 'admin'], true)) {
            FlashHelper::error('Rôle invalide.');
            Flight::redirect($returnTo);
            return;
        }

        if ((int) $id === (int) ($_SESSION['user_id'] ?? 0)) {
            FlashHelper::error('Vous ne pouvez pas changer votre propre rôle.');
            Flight::redirect($returnTo);
            return;
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            Flight::halt(404, 'Utilisateur non trouvé');
        }

        $oldRole = $user['role'];

        if ($oldRole === $newRole) {
            FlashHelper::error('Le rôle est déjà défini sur cette valeur.');
            Flight::redirect($returnTo);
            return;
        }

        if (!$this->userModel->changeRole($id, $newRole)) {
            FlashHelper::error('Le changement de rôle a échoué.');
            Flight::redirect($returnTo);
            return;
        }

        \app\services\AuditLogger::log('role_changed', $_SESSION['user_id'] ?? null, 'users', (int) $id, [
            'old_role' => $oldRole,
            'new_role' => $newRole,
            'target_email' => $user['email']
        ]);

        FlashHelper::success('Rôle modifié avec succès.');
        Flight::redirect($returnTo);
    }
}
