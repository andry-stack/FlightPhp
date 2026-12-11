<?php

namespace app\controllers;

use app\models\ArticleModel;
use app\models\CustomerModel;
use app\models\OrderModel;
use app\utils\FlashHelper;
use app\utils\NavigationHelper;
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

    public function index(): void
    {
        $query = Flight::request()->query;
        $page = max(1, (int) ($query['page'] ?? 1));
        $perPage = (int) ($query['per_page'] ?? 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
        $period = is_string($query['period'] ?? null) ? $query['period'] : 'all';
        $period = in_array($period, ['day', 'week', 'month', 'year', 'all'], true) ? $period : 'all';
        $status = is_string($query['status'] ?? null) ? $query['status'] : 'all';
        $status = in_array($status, ['all', 'active', 'en_cours', 'payee', 'annulee'], true) ? $status : 'all';
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';
        $requestedFilter = $query['filter'] ?? $query['filtre'] ?? null;
        $filter = is_string($requestedFilter) && in_array($requestedFilter, ['late', 'en_retard'], true)
            ? 'late'
            : 'all';
        $userId = ($_SESSION['user_role'] ?? null) === 'user' ? (int) $_SESSION['user_id'] : null;
        $returnParams = $query;
        unset($returnParams['return_to']);
        $returnTo = '/orders';
        if ($returnParams !== []) {
            $returnTo .= '?' . http_build_query($returnParams);
        }

        $result = $this->orderModel->paginate($page, $perPage, $userId, $period, $status, $search, $filter);

        Flight::render('orders/index', [
            'orders' => $result['data'],
            'pagination' => [
                'current' => $result['page'],
                'last' => $result['last_page'],
                'total' => $result['total'],
                'per_page' => $result['per_page']
            ],
            'totals' => [
                'count' => $result['total'],
                'ht' => $result['total_ht'],
                'ttc' => $result['total_ttc']
            ],
            'filters' => [
                'period' => $period,
                'status' => $status,
                'search' => $search,
                'filter' => $filter
            ],
            'return_to' => NavigationHelper::sanitizeReturnTo($returnTo, '/orders')
        ]);
    }

    public function createForm(): void
    {
        $clients = $this->customerModel->all();
        $articles = $this->articleModel->paginate(1, 1000)['data'];

        Flight::render('orders/create', [
            'clients' => $clients,
            'articles' => $articles,
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/orders')
        ]);
    }

    public function create(): void
    {
        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/orders');
        $old = [
            'client_id' => is_scalar($submitted['client_id'] ?? null) ? (string) $submitted['client_id'] : '',
            'articles' => is_array($submitted['articles'] ?? null) ? $submitted['articles'] : [],
            'quantites' => is_array($submitted['quantites'] ?? null) ? $submitted['quantites'] : []
        ];

        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/create', $returnTo));
            return;
        }

        [$errors, $lines, $clientId] = $this->validateOrder($old);
        if ($errors !== []) {
            FlashHelper::withForm($errors, $old);
            Flight::redirect(NavigationHelper::withReturnTo('/orders/create', $returnTo));
            return;
        }

        try {
            $idempotencyKey = $submitted['idempotency_key'] ?? null;
            $userId = (int) $_SESSION['user_id'];

            if ($idempotencyKey) {
                $idempotencyModel = new \app\models\IdempotencyKey();
                $existing = $idempotencyModel->findByKey($idempotencyKey);
                if ($existing && (int) $existing['user_id'] === $userId && $existing['entity'] === 'orders') {
                    FlashHelper::success('Commande créée avec succès.');
                    Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $existing['entity_id'], $returnTo));
                    return;
                }
            }

            $orderId = $this->orderModel->createWithLines([
                'client_id' => $clientId,
                'utilisateur_id' => $userId,
                'statut' => 'en_cours'
            ], $lines);

            if ($idempotencyKey) {
                $idempotencyModel = new \app\models\IdempotencyKey();
                $idempotencyModel->create($idempotencyKey, $userId, 'orders', $orderId);
            }

            FlashHelper::success('Commande créée avec succès.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $orderId, $returnTo));
        } catch (\DomainException $e) {
            FlashHelper::withForm(
                ['general' => 'Le stock vient de changer. Vérifiez les quantités puis réessayez.'],
                $old
            );
            Flight::redirect(NavigationHelper::withReturnTo('/orders/create', $returnTo));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            FlashHelper::withForm(
                ['general' => 'Une erreur est survenue pendant la création de la commande.'],
                $old
            );
            Flight::redirect(NavigationHelper::withReturnTo('/orders/create', $returnTo));
        }
    }

    public function show(string $id): void
    {
        $id = (int) $id;
        $order = $this->orderModel->findWithLines($id);
        if (!$order) {
            Flight::halt(404, 'Commande non trouvée');
        }

        if (($_SESSION['user_role'] ?? null) === 'user'
            && !$this->orderModel->belongsToUser($id, (int) $_SESSION['user_id'])) {
            Flight::halt(403, 'Accès non autorisé');
        }

        // Récupérer l'historique des changements de statut
        $historyModel = new \app\models\OrderStatusHistory();
        $statusHistory = $historyModel->getOrderHistory($id);

        Flight::render('orders/show', [
            'order' => $order,
            'status_history' => $statusHistory,
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/orders')
        ]);
    }

    public function cancel(string $id): void
    {
        $id = (int) $id;
        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/orders');
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Rechargez la page et réessayez.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $id, $returnTo));
            return;
        }

        $order = $this->orderModel->find($id);
        if (!$order) {
            Flight::halt(404, 'Commande non trouvée');
        }
        if ($order['statut'] !== 'en_cours') {
            FlashHelper::error('Seule une commande en cours peut être annulée.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $id, $returnTo));
            return;
        }

        try {
            if (!$this->orderModel->cancel($id)) {
                FlashHelper::error('La commande a déjà été modifiée et n’a pas été annulée.');
            } else {
                FlashHelper::success('Commande annulée; le stock a été restauré.');
            }
        } catch (\Exception $e) {
            FlashHelper::error('Une erreur est survenue pendant l’annulation de la commande.');
        }
        Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $id, $returnTo));
    }

    public function delete(string $id): void
    {
        $id = (int) $id;
        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/orders');
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Rechargez la page et réessayez.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $id, $returnTo));
            return;
        }

        $order = $this->orderModel->find($id);
        if (!$order) {
            Flight::halt(404, 'Commande non trouvée');
        }
        if ($order['statut'] !== 'annulee') {
            FlashHelper::error('Seule une commande annulée peut être placée dans la corbeille.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $id, $returnTo));
            return;
        }
        if (!$this->orderModel->delete($id)) {
            FlashHelper::error('La commande n’a pas pu être déplacée dans la corbeille.');
            Flight::redirect(NavigationHelper::withReturnTo('/orders/' . $id, $returnTo));
            return;
        }

        \app\services\AuditLogger::log('soft_delete', $_SESSION['user_id'] ?? null, 'orders', (int) $id);

        FlashHelper::success('Commande déplacée dans la corbeille.');
        Flight::redirect($returnTo);
    }

    private function validateOrder(array $data): array
    {
        $errors = [];
        $clientId = filter_var($data['client_id'], FILTER_VALIDATE_INT);
        if ($clientId === false || $clientId < 1 || !$this->customerModel->find($clientId)) {
            $errors['client_id'] = 'Sélectionnez un client actif.';
            $clientId = null;
        }

        $selectedIds = $data['articles'];
        if ($selectedIds === []) {
            $errors['articles'] = 'Sélectionnez au moins un article.';
            return [$errors, [], $clientId];
        }

        $ids = [];
        foreach ($selectedIds as $value) {
            if (!is_scalar($value)) {
                $errors['articles'] = 'La sélection d’articles est invalide.';
                continue;
            }
            $articleId = filter_var($value, FILTER_VALIDATE_INT);
            if ($articleId === false || $articleId < 1 || in_array($articleId, $ids, true)) {
                $errors['articles'] = 'La sélection d’articles est invalide.';
                continue;
            }
            $ids[] = $articleId;
        }

        $lines = [];
        foreach ($ids as $articleId) {
            $article = $this->articleModel->find($articleId);
            $quantityValue = $data['quantites'][$articleId] ?? null;
            $quantity = is_scalar($quantityValue)
                ? filter_var($quantityValue, FILTER_VALIDATE_INT)
                : false;
            if (!$article) {
                $errors['articles'] = 'Un article sélectionné n’est plus disponible.';
                continue;
            }
            if ($quantity === false || $quantity < 1) {
                $errors['quantites'][$articleId] = 'La quantité doit être un entier supérieur à zéro.';
                continue;
            }
            if ($quantity > (int) $article['stock']) {
                $errors['quantites'][$articleId] = 'La quantité dépasse le stock disponible.';
                continue;
            }

            $lines[] = [
                'article_id' => $articleId,
                'quantite' => $quantity,
                'prix_unitaire_ht' => (float) $article['prix_vente']
            ];
        }

        if ($lines === [] && !isset($errors['articles'])) {
            $errors['articles'] = 'Aucune ligne de commande valide.';
        }

        return [$errors, $lines, $clientId];
    }
}
