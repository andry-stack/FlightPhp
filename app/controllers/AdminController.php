<?php

namespace app\controllers;

use app\models\TrashModel;
use app\utils\FlashHelper;
use \Flight;

class AdminController
{
    private TrashModel $trashModel;

    public function __construct()
    {
        $this->trashModel = new TrashModel();
    }

    public function trash(): void
    {
        Flight::render('admin/trash', [
            'entries' => $this->trashModel->getDeletedEntries()
        ]);
    }

    public function purge(): void
    {
        $data = Flight::request()->data->getData();
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Rechargez la page et réessayez.');
            Flight::redirect('/admin/trash');
            return;
        }

        $entity = is_string($data['entity'] ?? null) ? $data['entity'] : '';
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            FlashHelper::error('L’élément demandé n’est pas valide.');
            Flight::redirect('/admin/trash');
            return;
        }
        if ($entity === 'users' && (int) $id === (int) ($_SESSION['user_id'] ?? 0)) {
            FlashHelper::error('Vous ne pouvez pas supprimer définitivement votre propre compte.');
            Flight::redirect('/admin/trash');
            return;
        }

        $entry = $this->trashModel->getDeletedEntry($entity, (int) $id);

        try {
            if (!$this->trashModel->forceDelete($entity, (int) $id)) {
                FlashHelper::error('Cet élément n’existe plus dans la corbeille.');
            } else {
                \app\services\AuditLogger::log('hard_delete', $_SESSION['user_id'] ?? null, $entity, (int) $id, ['label' => $entry['label'] ?? 'unknown']);
                FlashHelper::success('Élément supprimé définitivement.');
            }
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            FlashHelper::error('La suppression est impossible car cet élément est encore lié à des données conservées.');
        } catch (\InvalidArgumentException $e) {
            FlashHelper::error('Le type d’élément demandé n’est pas autorisé.');
        }

        Flight::redirect('/admin/trash');
    }
}
