<?php

namespace app\controllers;

use app\models\OrderModel;
use app\models\ArticleModel;
use \Flight;

/**
 * Contrôleur pour le tableau de bord
 * Auteur : andry-stack (ETU 4371)
 */
class DashboardController
{
    private OrderModel $orderModel;
    private ArticleModel $articleModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->articleModel = new ArticleModel();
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
            'day' => 'Aujourd’hui',
            'week' => '7 derniers jours',
            'month' => 'Ce mois',
            'year' => 'Cette année',
            'all' => 'Toutes les dates'
        ];

        $salesDay = $this->orderModel->getSalesStats('day');
        $salesSelected = $this->orderModel->getSalesStats($period);
        $pendingOrders = $this->orderModel->getPendingOrdersCount();

        // Articles les plus vendus
        $bestSellers = $this->articleModel->getBestSellers(10);
        
        // Stock bas
        $lowStock = $this->articleModel->getLowStock();
        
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
            'recent_orders' => $recentOrders
        ]);
    }
}
