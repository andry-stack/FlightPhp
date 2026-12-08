<?php

namespace app\controllers;

use app\models\CategoryModel;
use app\utils\FlashHelper;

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
            'categories' => $categories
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
            'article_count' => $articleCount
        ]);
    }

    /**
     * Formulaire de création de catégorie
     */
    public function createForm()
    {
        Flight::render('categories/create', [
            'errors' => FlashHelper::get('errors', []),
            'old' => FlashHelper::get('old', [])
        ]);
    }

    /**
     * Création d'une catégorie
     */
    public function create()
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/categories/create');
            return;
        }

        // Validation
        $errors = $this->categoryModel->validate($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/categories/create');
            return;
        }

        // Vérifier si le nom existe déjà
        if ($this->categoryModel->nameExists($data['nom'])) {
            $errors['nom'] = 'Ce nom existe déjà';
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/categories/create');
            return;
        }

        try {
            $categoryId = $this->categoryModel->create($data);
            FlashHelper::success('Catégorie créée avec succès');
            Flight::redirect('/categories/' . $categoryId);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la création : ' . $e->getMessage();
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/categories/create');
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
            'old' => FlashHelper::get('old', $category)
        ]);
    }

    /**
     * Modification d'une catégorie
     */
    public function update(int $id)
    {
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            FlashHelper::error('Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/categories/' . $id . '/edit');
            return;
        }

        // Validation
        $errors = $this->categoryModel->validate($data);

        if (!empty($errors)) {
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/categories/' . $id . '/edit');
            return;
        }

        // Vérifier si le nom existe déjà (autre catégorie)
        if ($this->categoryModel->nameExists($data['nom'], $id)) {
            $errors['nom'] = 'Ce nom existe déjà';
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/categories/' . $id . '/edit');
            return;
        }

        try {
            $this->categoryModel->update($id, $data);
            FlashHelper::success('Catégorie modifiée avec succès');
            Flight::redirect('/categories/' . $id);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la modification : ' . $e->getMessage();
            FlashHelper::withForm($errors, $data);
            Flight::redirect('/categories/' . $id . '/edit');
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

        // Vérifier si des articles sont associés
        $articleCount = $this->categoryModel->countArticles($id);
        if ($articleCount > 0) {
            FlashHelper::error('Impossible de supprimer : ' . $articleCount . ' article(s) associé(s)');
            Flight::redirect('/categories/' . $id);
            return;
        }

        try {
            $this->categoryModel->delete($id);
            FlashHelper::success('Catégorie supprimée avec succès');
            Flight::redirect('/categories');
        } catch (\Exception $e) {
            FlashHelper::error('Erreur lors de la suppression');
            Flight::redirect('/categories');
        }
    }
}
