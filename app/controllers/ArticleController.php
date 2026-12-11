<?php

namespace app\controllers;

use app\models\ArticleModel;
use app\models\CategoryModel;
use app\utils\FlashHelper;
use app\utils\NavigationHelper;
use \Flight;

/**
 * Contrôleur pour la gestion des articles
 * Auteur : Ranton1704 (ETU 4242)
 */
class ArticleController
{
    private ArticleModel $articleModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Liste des articles avec pagination
     */
    public function index()
    {
        $query = Flight::request()->query;
        $page = max(1, (int) ($query['page'] ?? 1));
        $perPage = (int) ($query['per_page'] ?? 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
        $categoryId = filter_var($query['category'] ?? null, FILTER_VALIDATE_INT);
        $categoryId = $categoryId !== false && $categoryId > 0 ? $categoryId : null;
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';
        $requestedStockFilter = $query['stock'] ?? $query['filtre'] ?? null;
        $filterStock = is_string($requestedStockFilter) ? $requestedStockFilter : null;
        if ($filterStock === 'stock_bas') {
            $filterStock = 'low';
        }
        if (!in_array($filterStock, ['low', 'out'], true)) {
            $filterStock = null;
        }
        $sortBy = is_string($query['sort'] ?? null) ? $query['sort'] : 'nom';
        $sortOrder = is_string($query['order'] ?? null) ? $query['order'] : 'ASC';

        $result = $this->articleModel->paginate(
            $page,
            $perPage,
            $categoryId,
            $sortBy,
            $sortOrder,
            $search,
            $filterStock
        );

        Flight::render('articles/index', [
            'articles' => $result['data'],
            'pagination' => [
                'current' => $result['page'],
                'last' => $result['last_page'],
                'total' => $result['total'],
                'per_page' => $result['per_page']
            ],
            'categories' => $this->categoryModel->all(),
            'selected_category' => $categoryId,
            'search' => $search,
            'selected_stock' => $filterStock,
            'sort' => $sortBy,
            'order' => strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC',
            'return_to' => NavigationHelper::sanitizeReturnTo($_SERVER['REQUEST_URI'] ?? '/articles', '/articles')
        ]);
    }

    /**
     * Détail d'un article
     */
    public function show(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            Flight::halt(404, 'Article non trouvé');
        }

        Flight::render('articles/show', [
            'article' => $article,
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/articles')
        ]);
    }

    /**
     * Formulaire de création d'article
     */
    public function createForm()
    {
        $categories = $this->categoryModel->all();

        Flight::render('articles/create', [
            'categories' => $categories,
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/articles')
        ]);
    }

    /**
     * Création d'un article
     */
    public function create()
    {
        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/articles');

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect(NavigationHelper::withReturnTo('/articles/create', $returnTo));
            return;
        }

        $data = $this->normalizeArticleInput($submitted);
        // Validation
        $errors = $this->articleModel->validate($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/articles/create', $returnTo));
            return;
        }

        // Vérifier si la référence existe déjà
        if ($this->articleModel->referenceExists($data['reference'])) {
            $errors['reference'] = 'Cette référence existe déjà';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/articles/create', $returnTo));
            return;
        }

        try {
            $articleId = $this->articleModel->create($data);
            FlashHelper::success('Article créé avec succès');
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $articleId, $returnTo));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $errors['general'] = 'Une erreur est survenue lors de la création de l’article.';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/articles/create', $returnTo));
        }
    }

    /**
     * Formulaire de modification d'article
     */
    public function editForm(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            Flight::halt(404, 'Article non trouvé');
        }

        $categories = $this->categoryModel->all();

        Flight::render('articles/edit', [
            'article' => $article,
            'categories' => $categories,
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', $article),
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/articles')
        ]);
    }

    /**
     * Modification d'un article
     */
    public function update(int $id)
    {
        if (!$this->articleModel->find($id)) {
            Flight::halt(404, 'Article non trouvé');
        }
        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/articles');

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id . '/edit', $returnTo));
            return;
        }

        $data = $this->normalizeArticleInput($submitted);
        // Validation
        $errors = $this->articleModel->validate($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id . '/edit', $returnTo));
            return;
        }

        // Vérifier si la référence existe déjà (autre article)
        if ($this->articleModel->referenceExists($data['reference'], $id)) {
            $errors['reference'] = 'Cette référence existe déjà';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id . '/edit', $returnTo));
            return;
        }

        try {
            $this->articleModel->update($id, $data);
            FlashHelper::success('Article modifié avec succès');
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id, $returnTo));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $errors['general'] = 'Une erreur est survenue lors de la modification de l’article.';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id . '/edit', $returnTo));
        }
    }

    /**
     * Suppression d'un article
     */
    public function delete(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            Flight::halt(404, 'Article non trouvé');
        }

        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/articles');
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Rechargez la page et réessayez.');
            Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id, $returnTo));
            return;
        }

        try {
            if (!$this->articleModel->delete($id)) {
                FlashHelper::error('La suppression de l’article a échoué.');
                Flight::redirect(NavigationHelper::withReturnTo('/articles/' . $id, $returnTo));
                return;
            }
            \app\services\AuditLogger::log('soft_delete', $_SESSION['user_id'] ?? null, 'articles', (int) $id);

            FlashHelper::success('Article déplacé dans la corbeille.');
            Flight::redirect($returnTo);
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            FlashHelper::error('Une erreur est survenue lors de la suppression de l’article.');
            Flight::redirect($returnTo);
        }
    }

    private function normalizeArticleInput(array $input): array
    {
        return [
            'reference' => is_scalar($input['reference'] ?? null) ? trim((string) $input['reference']) : '',
            'nom' => is_scalar($input['nom'] ?? null) ? trim((string) $input['nom']) : '',
            'description' => is_scalar($input['description'] ?? null) ? trim((string) $input['description']) : '',
            'categorie_id' => is_scalar($input['categorie_id'] ?? null) ? trim((string) $input['categorie_id']) : '',
            'prix_achat' => is_scalar($input['prix_achat'] ?? null) ? trim((string) $input['prix_achat']) : '',
            'prix_vente' => is_scalar($input['prix_vente'] ?? null) ? trim((string) $input['prix_vente']) : '',
            'stock' => is_scalar($input['stock'] ?? null) ? trim((string) $input['stock']) : '',
            'stock_threshold' => is_scalar($input['stock_threshold'] ?? $input['stock_min'] ?? null)
                ? trim((string) ($input['stock_threshold'] ?? $input['stock_min']))
                : '',
            'stock_min' => is_scalar($input['stock_threshold'] ?? $input['stock_min'] ?? null)
                ? trim((string) ($input['stock_threshold'] ?? $input['stock_min']))
                : ''
        ];
    }
}
