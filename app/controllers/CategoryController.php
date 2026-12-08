<?php

namespace app\controllers;

use app\models\CategoryModel;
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
            'categories' => $categories
        ]);
    }

    /**
     * Détail d'une catégorie
     */
    public function show(string $id)
    {
        $id = (int) $id;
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
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? []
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
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/categories/create');
            return;
        }

        // Validation
        $errors = $this->categoryModel->validate($data);

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/categories/create');
            return;
        }

        // Vérifier si le nom existe déjà
        if ($this->categoryModel->nameExists($data['nom'])) {
            $errors['nom'] = 'Ce nom existe déjà';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/categories/create');
            return;
        }

        try {
            $categoryId = $this->categoryModel->create($data);
            Flight::set('success', 'Catégorie créée avec succès');
            Flight::redirect('/categories/' . $categoryId);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la création : ' . $e->getMessage();
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/categories/create');
        }
    }

    /**
     * Formulaire de modification de catégorie
     */
    public function editForm(string $id)
    {
        $id = (int) $id;
        $category = $this->categoryModel->find($id);

        if (!$category) {
            Flight::halt(404, 'Catégorie non trouvée');
        }

        Flight::render('categories/edit', [
            'category' => $category,
            'errors' => Flight::get('errors') ?? [],
            'old' => Flight::get('old') ?? $category
        ]);
    }

    /**
     * Modification d'une catégorie
     */
    public function update(string $id)
    {
        $id = (int) $id;
        $data = Flight::request()->data->getData();

        // Validation CSRF
        if (!\app\utils\CsrfHelper::validateToken($data['csrf_token'] ?? null)) {
            Flight::set('error', 'Erreur de sécurité. Veuillez réessayer.');
            Flight::redirect('/categories/' . $id . '/edit');
            return;
        }

        // Validation
        $errors = $this->categoryModel->validate($data);

        if (!empty($errors)) {
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/categories/' . $id . '/edit');
            return;
        }

        // Vérifier si le nom existe déjà (autre catégorie)
        if ($this->categoryModel->nameExists($data['nom'], $id)) {
            $errors['nom'] = 'Ce nom existe déjà';
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/categories/' . $id . '/edit');
            return;
        }

        try {
            $this->categoryModel->update($id, $data);
            Flight::set('success', 'Catégorie modifiée avec succès');
            Flight::redirect('/categories/' . $id);
        } catch (\Exception $e) {
            $errors['general'] = 'Erreur lors de la modification : ' . $e->getMessage();
            Flight::set('errors', $errors);
            Flight::set('old', $data);
            Flight::redirect('/categories/' . $id . '/edit');
        }
    }

    /**
     * Suppression d'une catégorie
     */
    public function delete(string $id)
    {
        $id = (int) $id;
        $category = $this->categoryModel->find($id);

        if (!$category) {
            Flight::halt(404, 'Catégorie non trouvée');
        }

        // Vérifier si des articles sont associés
        $articleCount = $this->categoryModel->countArticles($id);
        if ($articleCount > 0) {
            Flight::set('error', 'Impossible de supprimer : ' . $articleCount . ' article(s) associé(s)');
            Flight::redirect('/categories/' . $id);
            return;
        }

        try {
            $this->categoryModel->delete($id);
            Flight::set('success', 'Catégorie supprimée avec succès');
            Flight::redirect('/categories');
        } catch (\Exception $e) {
            Flight::set('error', 'Erreur lors de la suppression');
            Flight::redirect('/categories');
        }
    }
}
