<?php

namespace app\controllers;

use app\models\OrderModel;
use app\models\ArticleModel;
use app\models\UserPreference;
use \Flight;

/**
 * Contrôleur pour le tableau de bord
 * Auteur : andry-stack (ETU 4371)
 */
class DashboardController
{
    private OrderModel $orderModel;
    private ArticleModel $articleModel;
    private UserPreference $userPreference;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->articleModel = new ArticleModel();
        $this->userPreference = new UserPreference();
    }

    /**
     * Affiche le tableau de bord
     */
    public function index()
    {
        $period = Flight::request()->query['period'] ?? 'month';
        $period = is_string($period) && in_array($period, ['day', 'week', 'month', 'year', 'all'], true)
            ? $period
            : 'month';
        $periodLabels = [
            'day' => __('common.period_day'),
            'week' => __('common.period_week'),
            'month' => __('common.period_month'),
            'year' => __('common.period_year'),
            'all' => __('common.period_all')
        ];

        $salesDay = $this->orderModel->getSalesStats('day');
        $salesSelected = $this->orderModel->getSalesStats($period);
        $pendingOrders = $this->orderModel->getPendingOrdersCount();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $preferences = $this->userPreference->getOrCreate($userId);

        // Articles les plus vendus
        $bestSellers = $this->articleModel->getBestSellers(10);
        
        // Stock bas
        $lowStock = $this->articleModel->findLowStock();
        $lateOrders = $this->orderModel->findLate();
        
        // Filtrer selon le rôle
        $userId = null;
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user') {
            $userId = $_SESSION['user_id'];
        }
        
        $recentOrders = $this->orderModel->paginate(1, 5, $userId)['data'];

        Flight::render('dashboard/index', [
            'sales_day' => $salesDay,
            'sales_selected' => $salesSelected,
            'selected_period' => $period,
            'selected_period_label' => $periodLabels[$period],
            'pending_orders' => $pendingOrders,
            'best_sellers' => $bestSellers,
            'low_stock' => $lowStock,
            'late_orders' => $lateOrders,
            'notifications_enabled' => (bool) $preferences['notifications_enabled'],
            'recent_orders' => $recentOrders
        ]);
    }
}
