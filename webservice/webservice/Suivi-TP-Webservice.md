# Suivi — TP Webservices REST avec versions

**Binôme** : Ranton1704 / andry-stack
**Classe / promotion** : L3-S5/P18A
**Dépôt Git** : https://github.com/andry-stack/FlightPhp

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 5 | v0 |
| 1 | Isoler le modèle | Fait (déjà existant) | 5 | v0 |
| Socle 0 | Base commune (contrats, fichiers vides, routes) | Fait | 20 | Socle0 |
| 2 | Première route API v1 | Fait | 30 | route_api |
| 3 | Codes HTTP et erreurs JSON | Fait | 15 | route_api |
| 4 | POST, PUT, DELETE | Fait | 25 | route_api |
| 5 | Validation et format d'erreur v1 | Fait | 20 | route_api |
| 6 | Pourquoi versionner (exercice) | Fait | 10 | route_api |
| 7 | Version 2 | Fait | 45 | À faire |
| 8 | Dépréciation de la v1 | Fait | 10 | route_api |
| 9 | Documentation | Fait | 15 | route_api |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```bash
curl -i http://localhost:8000/api/v1/commandes
```

**Réponse :**
```
HTTP/1.1 200 OK
Content-Type: application/json

[{"id":7,"client_id":6,"utilisateur_id":2,"date_commande":"2026-12-07 10:00:00",...}]
```

### Partie 2 — `GET /api/v1/commandes/{id}`

```bash
curl -i http://localhost:8000/api/v1/commandes/1
```

**Réponse :**
```
HTTP/1.1 200 OK
Content-Type: application/json

{"id":1,"client_id":1,"utilisateur_id":2,"date_commande":"2026-12-01 10:30:00",...}
```

### Partie 3 — 404 JSON

```bash
curl -i http://localhost:8000/api/v1/inconnu
```

**Réponse :**
```
HTTP/1.1 404 Not Found
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

**POST :**
```bash
curl -i -X POST http://localhost:8000/api/v1/commandes -H "Content-Type: application/json" -d '{"client_id":1,"utilisateur_id":2,"total_ht":50,"total_tva":10,"total_ttc":60,"statut":"en_cours"}'
```
**Réponse :** `HTTP/1.1 201 Created` avec header `Location: /api/v1/commandes/8`

**PUT :**
```bash
curl -i -X PUT http://localhost:8000/api/v1/commandes/8 -H "Content-Type: application/json" -d '{"statut":"payee"}'
```
**Réponse :** `HTTP/1.1 200 OK`

**DELETE :**
```bash
curl -i -X DELETE http://localhost:8000/api/v1/commandes/7
```
**Réponse :** `HTTP/1.1 204 No Content`

### Partie 5 — Validation (400)

```bash
curl -i -X POST http://localhost:8000/api/v1/commandes -H "Content-Type: application/json" -d '{"client_id":"abc","utilisateur_id":2}'
```

**Réponse :**
```
HTTP/1.1 400 Bad Request
Content-Type: application/json

{"erreur":"client_id : obligatoire et doit être un entier, total_ht : entier positif attendu, total_tva : entier positif attendu, total_ttc : entier positif attendu"}
```

### Partie 8 — Dépréciation de la v1

```bash
curl -i http://localhost:8000/api/v1/commandes
```

**Headers :**
```
Deprecation: true
Sunset: Sun, 31 Dec 2026 23:59:59 GMT
Link: </api/v2/commandes>; rel="successor-version"
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | Les clients existants ignorent le nouveau champ, leur code continue de fonctionner. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Les clients qui lisent `date_cmd` recevront `undefined` et leur code risque de planter. |
| 3 | Passer `montant` à un objet `{valeur, devise}` | Cassant | Les clients qui attendent un nombre recevront un objet et ne pourront pas l'utiliser directement. |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Les clients qui n'utilisent pas ce paramètre reçoivent la même réponse par défaut. |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant | Les clients qui attendent un tableau recevront un objet et ne pourront pas itérer dessus. |
| 6 | Renvoyer 404 au lieu d'une liste vide | Cassant | Les clients qui gèrent une liste vide comme un cas normal recevront une erreur. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

L'API renvoie un tableau vide `[]`. C'est du JSON valide.

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Parce que la v2 utilise le même modèle OrderModel qui contient les méthodes SQL (lister, compter, trouver, creer, modifier, supprimer). Les deux versions partagent les mêmes requêtes SQL, seule la présentation des données diffère via les présentateurs.

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

Il faut modifier uniquement la méthode valider() dans OrderModel. Un seul fichier est concerné car la validation est centralisée dans le modèle.

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

L'ajout du paramètre facultatif ?statut= pour filtrer les commandes aurait pu être ajouté à la v1 sans la casser, car les clients qui n'utilisent pas ce paramètre reçoivent la même réponse par défaut. On ne l'a pas fait parce que ce changement a été inclus dans la v2 pour encourager la migration vers la nouvelle version plus structurée.

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | |
| Un élément | oui | |
| Élément inexistant (404) | oui | |
| Création | oui | |
| Validation (400) | oui | |
| Suppression | oui | |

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
| 5 | IA | Implémenter la méthode valider() dans OrderModel avec les règles de gestion | Adaptée | Lecture du code généré |
| 7 | IA | Implémenter CommandePresenterV2 avec transformations (date_cmd→date_commande, montant en objet) | Adaptée | Lecture du code généré |
| 7 | IA | Implémenter CommandeControllerV2 avec pagination, filtre et enveloppe data/meta | Adaptée | Lecture du code généré |
| 7 | IA | Créer le script tests/v1.sh avec 6 appels curl | Adaptée | Lecture du script généré |
| 9 | IA | Compléter la documentation API_v2.md avec routes et exemples | Adaptée | Lecture du fichier généré |
| 6 | IA | Répondre aux questions de réflexion de la partie 7 | Adaptée | Lecture du fichier généré |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

L'IA a initialement proposé de transformer le champ `montant` dans le présentateur, mais dans notre schéma de base de données, les champs s'appellent `total_ht`, `total_tva` et `total_ttc` et non `montant`. J'ai dû adapter le code pour transformer ces trois champs spécifiques tout en gardant la logique de transformation en objet `{valeur, devise: "MGA"}` pour être compatible avec notre schéma de données.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| Ranton1704 (ETU 4242) | 5 (validation), 6 (exercice), 7 (version 2), 9 (documentation v2) | Tests croisés de la v1 d'ETU 4371 |
| andry-stack (ETU 4371) | 2, 3, 4, 8 (dépréciation), 9 (documentation v1) | Tests croisés de la v2 d'ETU 4242 |

---

## 9. Bilan

**Trois notions retenues :**

1. Les codes HTTP pour communiquer le statut des requêtes (200, 201, 204, 400, 404)
2. Le versionnement d'API pour faire évoluer l'interface sans casser les clients existants
3. La séparation des responsabilités entre modèle (données) et présentateur (format de réponse)

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

Ajouter une authentification par token pour sécuriser l'accès à l'API.
