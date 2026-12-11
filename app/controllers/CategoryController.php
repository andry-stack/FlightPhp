<?php

namespace app\controllers;

use app\models\CategoryModel;
use app\utils\FlashHelper;
use app\utils\NavigationHelper;
use \Flight;

/**
 * Contrôleur pour la gestion des catégories
 * Auteur : Ranton1704 (ETU 4242)
 */
class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Liste des catégories
     */
    public function index()
    {
        $categories = $this->categoryModel->all();

        Flight::render('categories/index', [
            'categories' => $categories,
            'return_to' => NavigationHelper::sanitizeReturnTo($_SERVER['REQUEST_URI'] ?? '/categories', '/categories')
        ]);
    }

    /**
     * Détail d'une catégorie
     */
    public function show(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            Flight::halt(404, 'Catégorie non trouvée');
        }

        $articleCount = $this->categoryModel->countArticles($id);

        Flight::render('categories/show', [
            'category' => $category,
            'article_count' => $articleCount,
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/categories')
        ]);
    }

    /**
     * Formulaire de création de catégorie
     */
    public function createForm()
    {
        Flight::render('categories/create', [
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', []),
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/categories')
        ]);
    }

    /**
     * Création d'une catégorie
     */
    public function create()
    {
        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/categories');
        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect(NavigationHelper::withReturnTo('/categories/create', $returnTo));
            return;
        }

        $data = [
            'nom' => is_scalar($submitted['nom'] ?? null) ? trim((string) $submitted['nom']) : '',
            'description' => is_scalar($submitted['description'] ?? null) ? trim((string) $submitted['description']) : ''
        ];

        // Validation
        $errors = $this->categoryModel->validate($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/categories/create', $returnTo));
            return;
        }

        // Vérifier si le nom existe déjà
        if ($this->categoryModel->nameExists($data['nom'])) {
            $errors['nom'] = 'Ce nom existe déjà';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/categories/create', $returnTo));
            return;
        }

        try {
            $categoryId = $this->categoryModel->create($data);
            FlashHelper::success('Catégorie créée avec succès');
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $categoryId, $returnTo));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $errors['general'] = 'Une erreur est survenue lors de la création de la catégorie.';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/categories/create', $returnTo));
        }
    }

    /**
     * Formulaire de modification de catégorie
     */
    public function editForm(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            Flight::halt(404, 'Catégorie non trouvée');
        }

        Flight::render('categories/edit', [
            'category' => $category,
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', $category),
            'return_to' => NavigationHelper::sanitizeReturnTo(Flight::request()->query['return_to'] ?? null, '/categories')
        ]);
    }

    /**
     * Modification d'une catégorie
     */
    public function update(int $id)
    {
        if (!$this->categoryModel->find($id)) {
            Flight::halt(404, 'Catégorie non trouvée');
        }

        $submitted = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($submitted['return_to'] ?? null, '/categories');
        if (!\app\utils\CsrfHelper::validateToken($submitted['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Veuillez réessayer.');
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id . '/edit', $returnTo));
            return;
        }

        $data = [
            'nom' => is_scalar($submitted['nom'] ?? null) ? trim((string) $submitted['nom']) : '',
            'description' => is_scalar($submitted['description'] ?? null) ? trim((string) $submitted['description']) : ''
        ];

        // Validation
        $errors = $this->categoryModel->validate($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id . '/edit', $returnTo));
            return;
        }

        // Vérifier si le nom existe déjà (autre catégorie)
        if ($this->categoryModel->nameExists($data['nom'], $id)) {
            $errors['nom'] = 'Ce nom existe déjà';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id . '/edit', $returnTo));
            return;
        }

        try {
            $this->categoryModel->update($id, $data);
            FlashHelper::success('Catégorie modifiée avec succès');
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id, $returnTo));
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $errors['general'] = 'Une erreur est survenue lors de la modification de la catégorie.';
            FlashHelper::withForm($errors, $data);
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id . '/edit', $returnTo));
        }
    }

    /**
     * Suppression d'une catégorie
     */
    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            Flight::halt(404, 'Catégorie non trouvée');
        }

        $data = Flight::request()->data->getData();
        $returnTo = NavigationHelper::sanitizeReturnTo($data['return_to'] ?? null, '/categories');
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Le formulaire a expiré. Rechargez la page et réessayez.');
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id, $returnTo));
            return;
        }

        // Vérifier si des articles sont associés
        $articleCount = $this->categoryModel->countArticles($id);
        if ($articleCount > 0) {
            FlashHelper::error('Impossible de supprimer : ' . $articleCount . ' article(s) associé(s)');
            Flight::redirect(NavigationHelper::withReturnTo('/categories/' . $id, $returnTo));
            return;
        }

        try {
            $this->categoryModel->delete($id);
            \app\services\AuditLogger::log('soft_delete', $_SESSION['user_id'] ?? null, 'categories', (int) $id);

            FlashHelper::success('Catégorie supprimée avec succès');
            Flight::redirect($returnTo);
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            FlashHelper::error('Erreur lors de la suppression');
            Flight::redirect($returnTo);
        }
    }
}
