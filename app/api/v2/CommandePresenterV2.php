<?php

namespace app\api\v2;

class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        $result = [];

        // id en entier
        if (isset($c['id'])) {
            $result['id'] = (int) $c['id'];
        }

        // Copier les autres champs
        foreach ($c as $key => $value) {
            if ($key === 'id') {
                continue; // déjà traité
            }
            $result[$key] = $value;
        }

        // Transformation des montants : montant → {valeur, devise: "MGA"}
        // Note: dans le schéma, on a total_ht, total_tva, total_ttc
        // Si le champ s'appelle "montant", on le transforme
        if (isset($result['montant'])) {
            $result['montant'] = [
                'valeur' => (float) $result['montant'],
                'devise' => 'MGA'
            ];
        }

        // Transformer aussi les champs de montant existants dans le schéma
        if (isset($result['total_ht'])) {
            $result['total_ht'] = [
                'valeur' => (float) $result['total_ht'],
                'devise' => 'MGA'
            ];
        }
        if (isset($result['total_tva'])) {
            $result['total_tva'] = [
                'valeur' => (float) $result['total_tva'],
                'devise' => 'MGA'
            ];
        }
        if (isset($result['total_ttc'])) {
            $result['total_ttc'] = [
                'valeur' => (float) $result['total_ttc'],
                'devise' => 'MGA'
            ];
        }

        // date_cmd → date_commande (si le champ original s'appelle date_cmd)
        // Dans notre schéma, le champ est déjà date_commande, donc on le garde tel quel
        // Mais si on reçoit date_cmd, on le renomme
        if (isset($result['date_cmd'])) {
            $result['date_commande'] = $result['date_cmd'];
            unset($result['date_cmd']);
        }

        return $result;
    }
}
