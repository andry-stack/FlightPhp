# Suivi — TP Webservices REST avec versions

**Binôme** : ………………………………………………
**Classe / promotion** : ………………………………………………
**Dépôt Git** : ………………………………………………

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
| 7 | Version 2 | À faire | | |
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

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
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

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


