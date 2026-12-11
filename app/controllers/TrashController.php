<?php

namespace app\controllers;

use app\models\TrashModel;
use app\services\AuditLogger;
use app\utils\CsrfHelper;
use app\utils\FlashHelper;
use app\utils\NavigationHelper;
use \Flight;

class TrashController
{
    private TrashModel $trashModel;

    public function __construct()
    {
        $this->trashModel = new TrashModel();
    }

    public function index(): void
    {
        if (($_SESSION['user_role'] ?? null) !== 'admin') {
            Flight::halt(403, 'Accès non autorisé');
        }

        $entries = $this->trashModel->getDeletedEntries();
        Flight::render('trash/index', ['entries' => $entries]);
    }

    public function restore(string $entity, string $id): void
    {
        if (($_SESSION['user_role'] ?? null) !== 'admin') {
            Flight::halt(403, 'Accès non autorisé');
        }

        $id = (int) $id;
        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/admin/trash');

        if (!CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect($returnTo);
            return;
        }

        $entry = $this->trashModel->getDeletedEntry($entity, $id);
        if (!$entry) {
            FlashHelper::error('Cet élément n\'existe plus dans la corbeille.');
            Flight::redirect($returnTo);
            return;
        }

        try {
            if (!$this->trashModel->restore($entity, $id)) {
                FlashHelper::error('La restauration a échoué.');
                Flight::redirect($returnTo);
                return;
            }

            AuditLogger::log('restore', $_SESSION['user_id'] ?? null, $entity, $id, [
                'label' => $entry['label']
            ]);

            FlashHelper::success('Élément restauré avec succès.');
            Flight::redirect($returnTo);
        } catch (\PDOException $e) {
            FlashHelper::error('Erreur lors de la restauration : ' . $e->getMessage());
            Flight::redirect($returnTo);
        }
    }

    public function destroy(string $entity, string $id): void
    {
        if (($_SESSION['user_role'] ?? null) !== 'admin') {
            Flight::halt(403, 'Accès non autorisé');
        }

        $id = (int) $id;
        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/admin/trash');

        if (!CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect($returnTo);
            return;
        }

        $entry = $this->trashModel->getDeletedEntry($entity, $id);
        if (!$entry) {
            FlashHelper::error('Cet élément n\'existe plus dans la corbeille.');
            Flight::redirect($returnTo);
            return;
        }

        try {
            if (!$this->trashModel->forceDelete($entity, $id)) {
                FlashHelper::error('La suppression définitive a échoué.');
                Flight::redirect($returnTo);
                return;
            }

            AuditLogger::log('hard_delete', $_SESSION['user_id'] ?? null, $entity, $id, [
                'label' => $entry['label']
            ]);

            FlashHelper::success('Élément supprimé définitivement.');
            Flight::redirect($returnTo);
        } catch (\DomainException $e) {
            FlashHelper::error($e->getMessage());
            Flight::redirect($returnTo);
        } catch (\PDOException $e) {
            FlashHelper::error('Erreur lors de la suppression : ' . $e->getMessage());
            Flight::redirect($returnTo);
        }
    }
}
