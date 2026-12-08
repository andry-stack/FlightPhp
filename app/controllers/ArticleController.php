<?php

namespace app\controllers;

use app\models\ArticleModel;
use app\models\CategoryModel;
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
        $page = (int) (Flight::request()->query['page'] ?? 1);
        $perPage = (int) (Flight::request()->query['per_page'] ?? 10);
        $categoryId = Flight::request()->query['category'] ?? null;

        if ($categoryId) {
            $result = $this->articleModel->paginate($page, $perPage, (int) $categoryId);
        } else {
            $result = $this->articleModel->paginate($page, $perPage);
        }

        Flight::render('articles/index', [
            'articles' => $result['data'],
            'pagination' => [
                'current' => $result['page'],
                'last' => $result['last_page'],
                'total' => $result['total'],
                'per_page' => $result['per_page']
            ],
            'categories' => $this->categoryModel->all(),
            'selected_category' => $categoryId
        ]);
    }

    /**
     * Détail d'un article
     */
    public function show(string $id)
    {
        $id = (int) $id;
        $article = $this->articleModel->find($id);

        if (!$article) {
            Flight::halt(404, 'Article non trouvé');
        }

        Flight::render('articles/show', [
            'article' => $article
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
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? []
        ]);
    }

    /**
     * Création d'un article
     */
    public function create()
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/articles/create');
            return;
        }

        // Validation
        $errors = $this->articleModel->validate($data);

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/articles/create');
            return;
        }

        // Vérifier si la référence existe déjà
        if ($this->articleModel->referenceExists($data['reference'])) {
            $errors['reference'] = 'Cette référence existe déjà';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/articles/create');
            return;
        }

        try {
            $articleId = $this->articleModel->create($data);
            Flight::set('success', 'Article créé avec succès');
            Flight::redirect('/articles/' . $articleId);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la création : ' . $e->getMessage();
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/articles/create');
        }
    }

    /**
     * Formulaire de modification d'article
     */
    public function editForm(string $id)
    {
        $id = (int) $id;
        $article = $this->articleModel->find($id);

        if (!$article) {
            Flight::halt(404, 'Article non trouvé');
        }

        $categories = $this->categoryModel->all();

        Flight::render('articles/edit', [
            'article' => $article,
            'categories' => $categories,
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? $article
        ]);
    }

    /**
     * Modification d'un article
     */
    public function update(string $id)
    {
        $id = (int) $id;
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/articles/' . $id . '/edit');
            return;
        }

        // Validation
        $errors = $this->articleModel->validate($data);

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/articles/' . $id . '/edit');
            return;
        }

        // Vérifier si la référence existe déjà (autre article)
        if ($this->articleModel->referenceExists($data['reference'], $id)) {
            $errors['reference'] = 'Cette référence existe déjà';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/articles/' . $id . '/edit');
            return;
        }

        try {
            $this->articleModel->update($id, $data);
            Flight::set('success', 'Article modifié avec succès');
            Flight::redirect('/articles/' . $id);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la modification : ' . $e->getMessage();
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/articles/' . $id . '/edit');
        }
    }

    /**
     * Suppression d'un article
     */
    public function delete(string $id)
    {
        $id = (int) $id;
        $article = $this->articleModel->find($id);

        if (!$article) {
            Flight::halt(404, 'Article non trouvé');
        }

        try {
            $this->articleModel->delete($id);
            Flight::set('success', 'Article supprimé avec succès');
            Flight::redirect('/articles');
        } catch (\Exception $e) {
            Flight::set('error', 'Erreur lors de la suppression');
            Flight::redirect('/articles');
        }
    }
}
