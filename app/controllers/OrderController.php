<?php

namespace app\controllers;

use app\models\OrderModel;
use app\models\ArticleModel;
use app\models\CustomerModel;
use \Flight;

/**
 * Contrôleur pour la gestion des commandes
 * Auteur : andry-stack (ETU 4371)
 */
class OrderController
{
    private OrderModel $orderModel;
    private ArticleModel $articleModel;
    private CustomerModel $customerModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->articleModel = new ArticleModel();
        $this->customerModel = new CustomerModel();
    }

    /**
     * Liste des commandes avec pagination
     */
    public function index()
    {
        $page = (int) (Flight::request()->query['page'] ?? 1);
        $perPage = (int) (Flight::request()->query['per_page'] ?? 10);
        
        // Contrôle de propriété : un vendeur ne voit que ses commandes
        $userId = null;
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user') {
            $userId = $_SESSION['user_id'];
        }
        
        $result = $this->orderModel->paginate($page, $perPage, $userId);

        Flight::render('orders/index', [
            'orders' => $result['data'],
            'pagination' => [
                'current' => $result['page'],
                'last' => $result['last_page'],
                'total' => $result['total'],
                'per_page' => $result['per_page']
            ]
        ]);
    }

    /**
     * Formulaire de création de commande
     */
    public function createForm()
    {
        $clients = $this->customerModel->all();
        $articles = $this->articleModel->paginate(1, 1000)['data'];

        Flight::render('orders/create', [
            'clients' => $clients,
            'articles' => $articles,
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? []
        ]);
    }

    /**
     * Création d'une commande
     */
    public function create()
    {
        $data = Flight::request()->data->getData();
        
        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/orders/create');
            return;
        }
        
        // Validation
        $errors = $this->validateOrder($data);
        
        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/orders/create');
            return;
        }

        // Préparer les données de commande
        $orderData = [
            'client_id' => $data['client_id'],
            'utilisateur_id' => $_SESSION['user_id'],
            'statut' => 'en_cours'
        ];

        // Préparer les lignes
        $lines = [];
        foreach ($data['articles'] as $articleId) {
            $qty = $data['quantites'][$articleId] ?? 1;
            if ($qty > 0) {
                $article = $this->articleModel->find($articleId);
                if ($article && $article['stock'] >= $qty) {
                    $lines[] = [
                        'article_id' => $articleId,
                        'quantite' => $qty,
                        'prix_unitaire_ht' => $article['prix_vente']
                    ];
                }
            }
        }

        if (empty($lines)) {
            $errors['articles'] = 'Vous devez ajouter au moins un article';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/orders/create');
            return;
        }

        try {
            $orderId = $this->orderModel->createWithLines($orderData, $lines);
            Flight::set('success', 'Commande créée avec succès');
            Flight::redirect('/orders/' . $orderId);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la création : ' . $e->getMessage();
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/orders/create');
        }
    }

    /**
     * Détail d'une commande
     */
    public function show(string $id)
    {
        $id = (int) $id;
        $order = $this->orderModel->findWithLines($id);

        if (!$order) {
            Flight::halt(404, 'Commande non trouvée');
        }

        // Contrôle de propriété
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user') {
            if (!$this->orderModel->belongsToUser($id, $_SESSION['user_id'])) {
                Flight::halt(403, 'Accès non autorisé');
            }
        }

        Flight::render('orders/show', [
            'order' => $order
        ]);
    }

    /**
     * Annulation d'une commande
     */
    public function cancel(string $id)
    {
        $id = (int) $id;
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/orders/' . $id);
            return;
        }

        $order = $this->orderModel->find($id);

        if (!$order) {
            Flight::halt(404, 'Commande non trouvée');
        }

        // Contrôle de propriété
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user') {
            if (!$this->orderModel->belongsToUser($id, $_SESSION['user_id'])) {
                Flight::halt(403, 'Accès non autorisé');
            }
        }

        // Seuls les gestionnaires peuvent annuler
        if ($_SESSION['user_role'] !== 'manager' && $_SESSION['user_role'] !== 'admin') {
            Flight::halt(403, 'Accès non autorisé');
        }

        try {
            $this->orderModel->cancel($id);
            Flight::set('success', 'Commande annulée avec succès');
            Flight::redirect('/orders/' . $id);
        } catch (\Exception $e) {
            Flight::set('error', 'Erreur lors de l\'annulation');
            Flight::redirect('/orders/' . $id);
        }
    }

    /**
     * Validation des données de commande
     */
    private function validateOrder(array $data): array
    {
        $errors = [];

        if (empty($data['client_id'])) {
            $errors['client_id'] = 'Le client est requis';
        }

        if (empty($data['articles']) || !is_array($data['articles'])) {
            $errors['articles'] = 'Vous devez sélectionner au moins un article';
        }

        return $errors;
    }
}
