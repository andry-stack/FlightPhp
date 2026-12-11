<?php

namespace app\controllers;

use app\models\CustomerModel;
use app\utils\FlashHelper;
use app\utils\NavigationHelper;
use \Flight;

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
        $query = Flight::request()->query;
        $page = max(1, (int) ($query['page'] ?? 1));
        $perPage = (int) ($query['per_page'] ?? 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';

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
            'search' => $search,
            'return_to' => NavigationHelper::sanitizeReturnTo($_SERVER['REQUEST_URI'] ?? '/customers', '/customers')
        ]);
    }

    /**
     * Formulaire de création d'un client
     */
    public function createForm(): void
    {
        Flight::render('customers/create', [
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? [],
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/customers')
        ]);
    }

    /**
     * Création d'un client
     */
    public function create(): void
    {
        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/customers');
        $data = $this->normalizeCustomerData($submitted);

        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            $this->renderCreateForm($data, [ 'general' => 'Le formulaire a expiré. Veuillez réessayer.' ], 419, $returnTo);
            return;
        }

        $errors = $this->customerModel->validate($data);
        if ($errors !== []) {
            $this->renderCreateForm($data, $errors, 422, $returnTo);
            return;
        }

        try {
            $customerId = $this->customerModel->create($this->nullableCustomerFields($data));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $this->renderCreateForm($data, [ 'general' => 'Une erreur est survenue lors de la création du client.' ], 500, $returnTo);
            return;
        }

        FlashHelper::success('Client créé avec succès.');
        Flight::redirect(NavigationHelper::withReturnTo('/customers/' . $customerId, $returnTo));
    }

    /**
     * Détail d'un client
     */
    public function show(string $id): void
    {
        $id = (int) $id;
        $customer = $this->customerModel->find($id);

        if (!$customer) {
            Flight::halt(404, 'Client non trouvé');
        }

        $orders = $this->customerModel->getOrders($id);
        $totalDue = $this->customerModel->getTotalDue($id);
        $returnTo = NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/customers');

        Flight::render('customers/show', [
            'customer' => $customer,
            'orders' => $orders,
            'total_due' => $totalDue,
            'return_to' => $returnTo
        ]);
    }

    /**
     * Formulaire de modification d'un client
     */
    public function editForm(string $id): void
    {
        $customer = $this->customerModel->find((int) $id);
        if (!$customer) {
            Flight::halt(404, 'Client non trouvé');
        }

        Flight::render('customers/edit', [
            'customer' => $customer,
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? $customer,
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/customers')
        ]);
    }

    /**
     * Modification d'un client
     */
    public function update(string $id): void
    {
        $customerId = (int) $id;
        $customer = $this->customerModel->find($customerId);
        if (!$customer) {
            Flight::halt(404, 'Client non trouvé');
        }

        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/customers');
        $data = $this->normalizeCustomerData($submitted);
        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            $this->renderEditForm($customer, $data, [ 'general' => 'Le formulaire a expiré. Veuillez réessayer.' ], 419, $returnTo);
            return;
        }

        $errors = $this->customerModel->validate($data);
        if ($errors !== []) {
            $this->renderEditForm($customer, $data, $errors, 422, $returnTo);
            return;
        }

        try {
            $this->customerModel->update($customerId, $this->nullableCustomerFields($data));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $this->renderEditForm($customer, $data, [ 'general' => 'Une erreur est survenue lors de la modification du client.' ], 500, $returnTo);
            return;
        }

        FlashHelper::success('Client modifié avec succès.');
        Flight::redirect(NavigationHelper::withReturnTo('/customers/' . $customerId, $returnTo));
    }

    /**
     * Suppression logique d'un client après confirmation dans l'interface
     */
    public function delete(string $id): void
    {
        $customerId = (int) $id;
        if (!$this->customerModel->find($customerId)) {
            Flight::halt(404, 'Client non trouvé');
        }

        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/customers');
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::halt(419, 'Le formulaire a expiré. Rechargez la page et réessayez.');
        }

        try {
            if (!$this->customerModel->delete($customerId)) {
                Flight::halt(500, 'La suppression du client a échoué');
            }
            // Journaliser la suppression logique
            \app\services\AuditLogger::log('soft_delete', $_SESSION['user_id'] ?? null, 'customers', $customerId, [
                'customer_name' => $customer['nom'] . ' ' . $customer['prenom']
            ]);
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            FlashHelper::error('La suppression du client a échoué.');
            Flight::redirect($returnTo);
            return;
        }

        FlashHelper::success('Client déplacé dans la corbeille.');
        Flight::redirect($returnTo);
    }

    private function normalizeCustomerData(array $data): array
    {
        $fields = [ 'nom', 'prenom', 'email', 'telephone', 'adresse', 'code_postal', 'ville', 'notes' ];
        $normalized = [];

        foreach ($fields as $field) {
            $value = $data[$field] ?? '';
            $normalized[$field] = is_scalar($value) ? trim((string) $value) : '';
        }

        return $normalized;
    }

    private function nullableCustomerFields(array $data): array
    {
        foreach ([ 'prenom', 'email', 'telephone', 'adresse', 'code_postal', 'ville', 'notes' ] as $field) {
            $data[$field] = $data[$field] === '' ? null : $data[$field];
        }

        return $data;
    }

    private function renderCreateForm(array $old, array $errors, int $status, string $returnTo): void
    {
        Flight::response()->status($status);
        Flight::render('customers/create', [
            'errors' => $errors,
            'old' => $old,
            'return_to' => $returnTo
        ]);
    }

    private function renderEditForm(array $customer, array $old, array $errors, int $status, string $returnTo): void
    {
        Flight::response()->status($status);
        Flight::render('customers/edit', [
            'customer' => $customer,
            'errors' => $errors,
            'old' => $old,
            'return_to' => $returnTo
        ]);
    }
}
