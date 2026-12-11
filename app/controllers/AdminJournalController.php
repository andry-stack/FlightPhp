<?php

namespace app\controllers;

use app\models\AuditLog;
use app\utils\FlashHelper;
use \Flight;

/**
 * Contrôleur pour le journal d'audit (administration)
 * Auteur : andry-stack (ETU 4371)
 */
class AdminJournalController
{
    private AuditLog $auditLogModel;

    public function __construct()
    {
        $this->auditLogModel = new AuditLog();
    }

    /**
     * Affiche le journal d'audit avec pagination et filtres
     */
    public function index()
    {
        $page = (int) (Flight::request()->query['page'] ?? 1);
        $perPage = (int) (Flight::request()->query['per_page'] ?? 50);
        $action = Flight::request()->query['action'] ?? null;
        $userId = Flight::request()->query['user_id'] ? (int) Flight::request()->query['user_id'] : null;
        $dateFrom = Flight::request()->query['date_from'] ?? null;
        $dateTo = Flight::request()->query['date_to'] ?? null;

        $result = $this->auditLogModel->paginate($page, $perPage, $action, $userId, $dateFrom, $dateTo);

        Flight::render('admin/journal', [
            'entries' => $result['data'],
            'pagination' => [
                'total' => $result['total'],
                'page' => $result['page'],
                'per_page' => $result['per_page'],
                'last_page' => $result['last_page']
            ],
            'filters' => [
                'action' => $action,
                'user_id' => $userId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ],
            'available_actions' => AuditLog::getAvailableActions(),
            'success' => FlashHelper::get('success'),
            'error' => FlashHelper::get('error')
        ]);
    }
}
