<?php

namespace app\api\v2;

use app\api\Reponse;
use app\models\OrderModel;
use app\api\v2\CommandePresenterV2;

class CommandeControllerV2
{
    public static function lister(): void
    {
        $model = new OrderModel();

        // Récupérer les paramètres de requête
        $page = (int) (\Flight::request()->query['page'] ?? 1);
        $limite = (int) (\Flight::request()->query['limite'] ?? 10);
        $statut = \Flight::request()->query['statut'] ?? null;

        // Validation des bornes
        if ($page < 1) {
            self::erreurValidation('page doit être >= 1', ['page' => 'page doit être >= 1']);
            return;
        }
        if ($limite < 1 || $limite > 100) {
            self::erreurValidation('limite doit être entre 1 et 100', ['limite' => 'limite doit être entre 1 et 100']);
            return;
        }

        // Calculer l'offset
        $decalage = ($page - 1) * $limite;

        // Récupérer les données
        $commandes = $model->lister($statut, $limite, $decalage);
        $total = $model->compter($statut);

        // Convertir les Collections en tableaux et nettoyer les index numériques
        $commandes = array_map(function($item) {
            if ($item instanceof \flight\util\Collection) {
                $data = $item->getData();
                return array_filter($data, function($key) {
                    return !is_numeric($key);
                }, ARRAY_FILTER_USE_KEY);
            }
            return $item;
        }, $commandes);

        // Appliquer le présentateur
        $data = array_map([CommandePresenterV2::class, 'presenter'], $commandes);

        // Réponse avec enveloppe data/meta
        Reponse::ok([
            'data' => $data,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total
            ]
        ]);
    }

    public static function lire(int $id): void
    {
        $model = new OrderModel();
        $commande = $model->trouver($id);

        if ($commande === null) {
            self::erreurValidation('Commande non trouvée', ['id' => 'Commande non trouvée'], 404);
            return;
        }

        if ($commande instanceof \flight\util\Collection) {
            $commande = $commande->getData();
        }
        // Nettoyer les index numériques
        $commande = array_filter($commande, function($key) {
            return !is_numeric($key);
        }, ARRAY_FILTER_USE_KEY);
        $data = CommandePresenterV2::presenter($commande);
        Reponse::ok($data);
    }

    public static function creer(): void
    {
        $model = new OrderModel();

        // Lire le corps JSON
        $body = \Flight::request()->getBody();
        $data = json_decode($body, true);

        if ($data === null) {
            self::erreurValidation('JSON invalide', ['body' => 'JSON invalide']);
            return;
        }

        // Validation
        $erreurs = $model->valider($data);
        if (!empty($erreurs)) {
            self::erreurValidation('Erreur de validation', $erreurs);
            return;
        }

        // Créer
        $id = $model->creer($data);

        // Récupérer la commande créée
        $commande = $model->trouver($id);
        if ($commande instanceof \flight\util\Collection) {
            $commande = $commande->getData();
        }
        // Nettoyer les index numériques
        $commande = array_filter($commande, function($key) {
            return !is_numeric($key);
        }, ARRAY_FILTER_USE_KEY);
        $data = CommandePresenterV2::presenter($commande);

        Reponse::ok($data, 201);
        \Flight::response()->header('Location', '/api/v2/commandes/' . $id);
    }

    public static function modifier(int $id): void
    {
        $model = new OrderModel();

        // Vérifier que la commande existe
        $commande = $model->trouver($id);
        if ($commande === null) {
            self::erreurValidation('Commande non trouvée', ['id' => 'Commande non trouvée'], 404);
            return;
        }

        // Lire le corps JSON
        $body = \Flight::request()->getBody();
        $data = json_decode($body, true);

        if ($data === null) {
            self::erreurValidation('JSON invalide', ['body' => 'JSON invalide']);
            return;
        }

        // Validation
        $erreurs = $model->valider($data);
        if (!empty($erreurs)) {
            self::erreurValidation('Erreur de validation', $erreurs);
            return;
        }

        // Modifier
        $modifie = $model->modifier($id, $data);

        if (!$modifie) {
            self::erreurValidation('Aucune modification effectuée', []);
            return;
        }

        // Récupérer la commande modifiée
        $commande = $model->trouver($id);
        $data = CommandePresenterV2::presenter($commande);

        Reponse::ok($data);
    }

    public static function supprimer(int $id): void
    {
        $model = new OrderModel();

        // Vérifier que la commande existe
        $commande = $model->trouver($id);
        if ($commande === null) {
            self::erreurValidation('Commande non trouvée', ['id' => 'Commande non trouvée'], 404);
            return;
        }

        // Supprimer
        $supprime = $model->supprimer($id);

        if (!$supprime) {
            self::erreurValidation('Erreur lors de la suppression', []);
            return;
        }

        Reponse::vide();
    }

    /**
     * Format d'erreur v2
     */
    private static function erreurValidation(string $message, array $champs, int $code = 400): void
    {
        \Flight::json([
            'erreur' => [
                'code' => $code === 404 ? 'NOT_FOUND' : 'VALIDATION',
                'message' => $message,
                'champs' => $champs
            ]
        ], $code);
    }
}
