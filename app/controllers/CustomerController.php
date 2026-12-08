<?php

namespace app\controllers;

use app\models\CustomerModel;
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
     * Formulaire de création d'un client
     */
    public function createForm(): void
    {
        Flight::render('customers/create', [
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? []
        ]);
    }

    /**
     * Création d'un client
     */
    public function create(): void
    {
        $submitted = Flight::request()->data->getData();
        $data = $this->normalizeCustomerData($submitted);

        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            $this->renderCreateForm($data, [ 'general' => 'Le formulaire a expiré. Veuillez réessayer.' ], 419);
            return;
        }

        $errors = $this->customerModel->validate($data);
        if ($errors !== []) {
            $this->renderCreateForm($data, $errors, 422);
            return;
        }

        $customerId = $this->customerModel->create($this->nullableCustomerFields($data));
        Flight::redirect('/customers/' . $customerId);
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

        Flight::render('customers/show', [
            'customer' => $customer,
            'orders' => $orders,
            'total_due' => $totalDue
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
            'old' => Flight::get('old') ?? $customer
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
        $data = $this->normalizeCustomerData($submitted);
        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            $this->renderEditForm($customer, $data, [ 'general' => 'Le formulaire a expiré. Veuillez réessayer.' ], 419);
            return;
        }

        $errors = $this->customerModel->validate($data);
        if ($errors !== []) {
            $this->renderEditForm($customer, $data, $errors, 422);
            return;
        }

        $this->customerModel->update($customerId, $this->nullableCustomerFields($data));
        Flight::redirect('/customers/' . $customerId);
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
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::halt(419, 'Le formulaire a expiré. Rechargez la page et réessayez.');
        }

        if (!$this->customerModel->delete($customerId)) {
            Flight::halt(500, 'La suppression du client a échoué');
        }

        Flight::redirect('/customers');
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

    private function renderCreateForm(array $old, array $errors, int $status): void
    {
        Flight::response()->status($status);
        Flight::render('customers/create', [
            'errors' => $errors,
            'old' => $old
        ]);
    }

    private function renderEditForm(array $customer, array $old, array $errors, int $status): void
    {
        Flight::response()->status($status);
        Flight::render('customers/edit', [
            'customer' => $customer,
            'errors' => $errors,
            'old' => $old
        ]);
    }
}
