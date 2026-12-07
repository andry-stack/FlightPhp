<?php

namespace app\controllers;

use app\models\CustomerModel;

/**
 * Contrôleur pour la gestion des clients
 * Auteur : Ranton1704 (ETU 4242)
 */
class CustomerController
{
    private CustomerModel $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    /**
     * Liste des clients avec pagination
     */
    public function index()
    {
        $page = (int) (Flight::request()->query['page'] ?? 1);
        $perPage = (int) (Flight::request()->query['per_page'] ?? 10);
        $search = Flight::request()->query['search'] ?? '';

        if (!empty($search)) {
            $result = $this->customerModel->search($search, $page, $perPage);
        } else {
            $result = $this->customerModel->paginate($page, $perPage);
        }

        Flight::render('customers/index', [
            'customers' => $result['data'],
            'pagination' => [
                'current' => $result['page'],
                'last' => $result['last_page'],
                'total' => $result['total'],
                'per_page' => $result['per_page']
            ],
            'search' => $search
        ]);
    }

    /**
     * Détail d'un client
     */
    public function show(int $id)
    {
        $customer = $this->customerModel->find($id);

        if (!$customer) {
            Flight::halt(404, 'Client non trouvé');
        }

        $sellerId = ($_SESSION['user_role'] ?? null) === 'user'
            ? (int) $_SESSION['user_id']
            : null;

        $orders = $this->customerModel->getOrders($id, $sellerId);
        $totalDue = $this->customerModel->getTotalDue($id, $sellerId);

        Flight::render('customers/show', [
            'customer' => $customer,
            'orders' => $orders,
            'total_due' => $totalDue
        ]);
    }
}
