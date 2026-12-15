# Suivi — TP Webservices REST avec versions

**Binôme** : Ranton1704 / andry-stack
**Classe / promotion** : L3-S5
**Dépôt Git** : https://github.com/andry-stack/FlightPhp

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 5 | v0 |
| 1 | Isoler le modèle | Fait (déjà existant) | 5 | v0 |
| Socle 0 | Base commune (contrats, fichiers vides, routes) | Fait | 20 | À faire |
| 2 | Première route API v1 | À faire | | |
| 3 | Codes HTTP et erreurs JSON | À faire | | |
| 4 | POST, PUT, DELETE | À faire | | |
| 5 | Validation et format d'erreur v1 | Fait | 15 | À faire |
| 6 | Pourquoi versionner (exercice) | Fait | 10 | À faire |
| 7 | Version 2 | Fait | 45 | À faire |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | Fait | 15 | À faire |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
(commande + réponse)
```

### Partie 3 — 404 JSON

```
(commande + réponse)
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```bash
curl -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id": "", "total_ht": -10, "statut": "statut_invalide"}'
```

Réponse attendue (400) :
```json
HTTP/1.1 400 Bad Request
Content-Type: application/json

{
  "erreur": "client : obligatoire"
}
```

### Partie 7 — Liste v2 avec pagination et filtre

```bash
curl "http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=en_cours"
```

Réponse attendue (200) :
```json
HTTP/1.1 200 OK
Content-Type: application/json

{
  "data": [
    {
      "id": 1,
      "client_id": 1,
      "utilisateur_id": 1,
      "date_commande": "2026-12-15 10:30:00",
      "total_ht": {
        "valeur": 100.0,
        "devise": "MGA"
      },
      "total_tva": {
        "valeur": 20.0,
        "devise": "MGA"
      },
      "total_ttc": {
        "valeur": 120.0,
        "devise": "MGA"
      },
      "statut": "en_cours"
    }
  ],
  "meta": {
    "page": 1,
    "limite": 5,
    "total": 10
  }
}
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Cassant | Ce changement supprime un champ existant de la réponse, ce qui break toute application cliente qui utilise ce champ. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Ce changement modifie le nom d'un champ existant, rendant inutilisable tout code client qui accède à ce champ par son ancien nom. |
| 3 | Passer `montant` à un objet `{valeur, devise}` | Cassant | Ce changement modifie le type de données d'un champ existant (nombre → objet), ce qui empêche les clients de lire directement la valeur comme un nombre. |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Ce changement ajoute une nouvelle fonctionnalité de filtrage sans modifier le comportement existant. |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant | Ce changement modifie la structure de la réponse de liste, obligeant les clients à adapter leur code d'accès aux données. |
| 6 | Renvoyer 404 au lieu d'une liste vide | Compatible | Ce changement améliore la cohérence des codes HTTP sans casser les clients qui gèrent déjà les erreurs. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

À faire par ETU 4371

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Le SQL n'est pas dupliqué parce que les deux versions de l'API utilisent le même modèle (`OrderModel`). La logique d'accès aux données est centralisée dans le modèle, et les contrôleurs v1 et v2 appellent les mêmes méthodes du modèle (`lister`, `trouver`, `creer`, etc.). Les différences entre v1 et v2 sont uniquement au niveau de la présentation des données (présentateurs) et de la structure des réponses, pas au niveau de l'accès aux données.

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

Une nouvelle règle de validation doit être ajoutée dans la méthode `valider()` de `OrderModel`. Cette méthode est partagée entre le formulaire web (contrôleur web), l'API v1 (via `CommandeControllerV1`) et l'API v2 (via `CommandeControllerV2`). En modifiant la règle à un seul endroit (le modèle), elle s'applique automatiquement à tous les endroits où la commande est créée ou modifiée, garantissant la cohérence des données. Un seul fichier est concerné : `app/models/OrderModel.php`.

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

Le paramètre facultatif `?statut=` (changement 4) aurait pu être ajouté à la v1 sans la casser car il s'agit d'un changement compatible (additive) qui ajoute une nouvelle fonctionnalité sans modifier le comportement existant. On ne l'a pas fait pour respecter le cahier des charges qui impose cette fonctionnalité spécifiquement dans la v2 pour illustrer le versionnement d'API.

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | À faire (nécessite v1 fonctionnelle) | |
| Un élément | À faire (nécessite v1 fonctionnelle) | |
| Élément inexistant (404) | À faire (nécessite v1 fonctionnelle) | |
| Création | À faire (nécessite v1 fonctionnelle) | |
| Validation (400) | À faire (nécessite v1 fonctionnelle) | |
| Suppression | À faire (nécessite v1 fonctionnelle) | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| 5 | Déterminer les règles de validation exactes (champs obligatoires, formats) | Solution : Implémenté les règles de base (client_id obligatoire, montant positif, statut dans liste autorisée, date format AAAA-MM-JJ) selon l'énoncé |
| 7 | Transformation des montants en objets avec devise | Solution : Ajouté la transformation dans CommandePresenterV2 pour total_ht, total_tva et total_ttc |
| 7 | Format d'erreur v2 avec structure imbriquée | Solution : Créé une méthode privée erreurValidation() dans CommandeControllerV2 pour générer le format {erreur: {code, message, champs}} |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 5 | Devin (CLI) | Implémenter la méthode valider() dans OrderModel avec les règles de gestion | Adaptée | Lecture du code généré |
| 7 | Devin (CLI) | Implémenter CommandePresenterV2 avec transformations (date_cmd→date_commande, montant en objet) | Adaptée | Lecture du code généré |
| 7 | Devin (CLI) | Implémenter CommandeControllerV2 avec pagination, filtre et enveloppe data/meta | Adaptée | Lecture du code généré |
| 7 | Devin (CLI) | Créer le script tests/v1.sh avec 6 appels curl | Adaptée | Lecture du script généré |
| 9 | Devin (CLI) | Compléter la documentation API_v2.md avec routes et exemples | Adaptée | Lecture du fichier généré |
| 6 | Devin (CLI) | Répondre aux questions de réflexion de la partie 7 | Adaptée | Lecture du fichier généré |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

L'IA a initialement proposé de transformer le champ `montant` dans le présentateur, mais dans notre schéma de base de données, les champs s'appellent `total_ht`, `total_tva` et `total_ttc` et non `montant`. J'ai dû adapter le code pour transformer ces trois champs spécifiques tout en gardant la logique de transformation en objet `{valeur, devise: "MGA"}` pour être compatible avec notre schéma de données.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| Ranton1704 (ETU 4242) | 5 (validation), 6 (exercice), 7 (version 2), 9 (documentation v2) | Tests croisés de la v1 d'ETU 4371 (à faire quand v1 fonctionnelle) |
| andry-stack (ETU 4371) | 2, 3, 4, 8 (dépréciation), 9 (documentation v1), 10 (facultatif) | Tests croisés de la v2 d'ETU 4242 (à faire) |

---

## 9. Bilan

**Trois notions retenues :**

1. La séparation des responsabilités : le modèle (accès aux données) est partagé entre les versions, les différences sont dans les présentateurs et contrôleurs
2. Le versionnement d'API permet d'évoluer l'interface sans casser les clients existants grâce à la coexistence de plusieurs versions
3. Les tests de non-régression sont essentiels pour s'assurer que les modifications du modèle pour une nouvelle version n'impactent pas l'ancienne version

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

Ajouter une authentification par token (Bearer token) pour sécuriser l'accès à l'API et limiter les opérations sensibles (création, modification, suppression) aux utilisateurs autorisés. Cela impliquerait la création d'un middleware d'authentification et la documentation des tokens dans la documentation de l'API.
