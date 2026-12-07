<?php

namespace app\controllers;

use flight\Engine;

class OrderController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function show(string $id): void
    {
        $orderId = (int) $id;
        $order = $this->app->db()->fetchRow(
            'SELECT c.id, c.client_id, c.utilisateur_id, c.date_commande, c.total_ht, c.total_tva, c.total_ttc, c.statut, c.notes, cl.nom AS client_nom, cl.prenom AS client_prenom
             FROM commandes c
             LEFT JOIN clients cl ON cl.id = c.client_id
             WHERE c.id = ? AND c.deleted_at IS NULL',
            [ $orderId ]
        );

        if (!$order) {
            $this->app->halt(404, 'Commande non trouvée');
        }

        if (
            ($_SESSION['user_role'] ?? null) === 'user'
            && (int) $order['utilisateur_id'] !== (int) ($_SESSION['user_id'] ?? 0)
        ) {
            $this->app->halt(404, 'Commande non trouvée');
        }

        $lines = $this->app->db()->fetchAll(
            'SELECT lc.quantite, lc.prix_unitaire_ht, lc.total_ht, a.nom AS article_nom
             FROM lignes_commande lc
             INNER JOIN articles a ON a.id = lc.article_id
             WHERE lc.commande_id = ?
             ORDER BY lc.id',
            [ $orderId ]
        );

        unset($order['utilisateur_id']);

        $this->app->render('orders/show', [
            'order' => $order,
            'lines' => $lines
        ]);
    }
}
