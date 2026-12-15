<?php

namespace app\api\v1;

use app\api\Reponse;
use app\api\v1\CommandePresenterV1;

class CommandeControllerV1
{
    public function lister(): void
    {
        try {
            $db = \Flight::db();
            $liste = $db->fetchAll("SELECT * FROM commandes WHERE deleted_at IS NULL ORDER BY id DESC");
            // Convertir les Collections en tableaux et nettoyer les index numériques
            $liste = array_map(function($item) {
                if ($item instanceof \flight\util\Collection) {
                    $data = $item->getData();
                    // Ne garder que les clés associatives
                    return array_filter($data, function($key) {
                        return !is_numeric($key);
                    }, ARRAY_FILTER_USE_KEY);
                }
                return $item;
            }, $liste);
            $listePresentee = array_map([CommandePresenterV1::class, 'presenter'], $liste);
            Reponse::ok($listePresentee);
        } catch (\Exception $e) {
            Reponse::erreur('Erreur: ' . $e->getMessage(), 500);
        }
    }

    public function lire(int $id): void
    {
        try {
            $db = \Flight::db();
            $commande = $db->fetchRow("SELECT * FROM commandes WHERE id = ? AND deleted_at IS NULL", [$id]);
            if ($commande instanceof \flight\util\Collection) {
                $commande = $commande->getData();
            }
            if (empty($commande)) {
                Reponse::erreur('Commande introuvable', 404);
                return;
            }
            // Nettoyer les index numériques
            $commande = array_filter($commande, function($key) {
                return !is_numeric($key);
            }, ARRAY_FILTER_USE_KEY);
            $commandePresentee = CommandePresenterV1::presenter($commande);
            Reponse::ok($commandePresentee);
        } catch (\Exception $e) {
            Reponse::erreur('Erreur: ' . $e->getMessage(), 500);
        }
    }

    public function creer(): void
    {
        try {
            $data = json_decode(\Flight::request()->getBody(), true);
            if (!is_array($data)) {
                Reponse::erreur('Corps JSON invalide', 400);
                return;
            }

            $model = new \app\models\OrderModel();
            $erreurs = $model->valider($data);
            if (!empty($erreurs)) {
                $message = implode(', ', array_map(function($champ, $msg) {
                    return "$champ : $msg";
                }, array_keys($erreurs), $erreurs));
                Reponse::erreur($message, 400);
                return;
            }

            $db = \Flight::db();
            $sql = "INSERT INTO commandes (client_id, utilisateur_id, total_ht, total_tva, total_ttc, statut, date_commande) VALUES (?, ?, ?, ?, ?, ?, datetime('now'))";
            $db->runQuery($sql, [
                $data['client_id'],
                $data['utilisateur_id'],
                $data['total_ht'],
                $data['total_tva'],
                $data['total_ttc'],
                $data['statut'] ?? 'en_cours'
            ]);

            $id = (int) $db->lastInsertId();
            \Flight::response()->header('Location', "/api/v1/commandes/$id");
            Reponse::ok(['id' => $id], 201);
        } catch (\Exception $e) {
            Reponse::erreur('Erreur: ' . $e->getMessage(), 500);
        }
    }

    public function modifier(int $id): void
    {
        try {
            $data = json_decode(\Flight::request()->getBody(), true);
            if (!is_array($data)) {
                Reponse::erreur('Corps JSON invalide', 400);
                return;
            }

            $model = new \app\models\OrderModel();
            $erreurs = $model->valider($data);
            if (!empty($erreurs)) {
                $message = implode(', ', array_map(function($champ, $msg) {
                    return "$champ : $msg";
                }, array_keys($erreurs), $erreurs));
                Reponse::erreur($message, 400);
                return;
            }

            $db = \Flight::db();
            $set = [];
            $params = [];
            foreach ($data as $key => $value) {
                if ($key !== 'id' && in_array($key, ['client_id', 'utilisateur_id', 'total_ht', 'total_tva', 'total_ttc', 'statut', 'notes'])) {
                    $set[] = "$key = ?";
                    $params[] = $value;
                }
            }
            if (empty($set)) {
                Reponse::erreur('Aucun champ à modifier', 400);
                return;
            }
            $params[] = $id;

            $sql = "UPDATE commandes SET " . implode(', ', $set) . " WHERE id = ? AND deleted_at IS NULL";
            $statement = $db->runQuery($sql, $params);

            if ($statement->rowCount() === 0) {
                Reponse::erreur('Commande introuvable', 404);
                return;
            }

            Reponse::ok(['message' => 'Commande modifiée'], 200);
        } catch (\Exception $e) {
            Reponse::erreur('Erreur: ' . $e->getMessage(), 500);
        }
    }

    public function supprimer(int $id): void
    {
        try {
            $db = \Flight::db();
            $sql = "UPDATE commandes SET deleted_at = datetime('now') WHERE id = ? AND deleted_at IS NULL";
            $statement = $db->runQuery($sql, [$id]);

            if ($statement->rowCount() === 0) {
                Reponse::erreur('Commande introuvable', 404);
                return;
            }

            Reponse::vide(204);
        } catch (\Exception $e) {
            Reponse::erreur('Erreur: ' . $e->getMessage(), 500);
        }
    }
}
