# Répartition du travail : TP Webservices REST avec versions (FlightPHP)

**Projet :** Gestion Quincaillerie (FlightPHP 3, SQLite)
**Dépôt :** https://github.com/andry-stack/FlightPhp
**Durée du TP :** environ 3 h

| Membre | ETU | Bloc confié |
|---|---|---|
| Ranton1704 | 4242 | **Modèle et version 2** : validation partagée, pagination et filtre, présentateur v2, contrôleur v2, test de non-régression de la v1 |
| andry-stack | 4371 | **API version 1 et transversal** : routes v1, réponses JSON, erreurs 404, écriture POST/PUT/DELETE, dépréciation, tests de la v2, documentation |

> **Ressource :** l'énoncé utilise `commandes` (`CommandeModel`, `CommandeControllerV1`...). Si votre ressource principale porte un autre nom (par exemple `Order`), gardez la même logique et renommez partout de la même façon.
>
> **Principe d'équilibre :** chacun écrit le code d'un bloc **et** les tests du bloc de l'autre. Ainsi, chacun connaît le code de l'autre et peut l'expliquer, sans jamais être bloqué.

---

## Sommaire

1. [Vue d'ensemble et planning](#vue-densemble-et-planning)
2. [Séance 0 : à faire ensemble (parties 0 et 1)](#séance-0--à-faire-ensemble-parties-0-et-1-environ-35-min)
3. [ETU 4242 : modèle et version 2](#etu-4242--ranton1704-modèle-et-version-2)
4. [ETU 4371 : API version 1 et transversal](#etu-4371--andry-stack-api-version-1-et-transversal)
5. [Les deux points de rendez-vous](#les-deux-points-de-rendez-vous)
6. [Intégration finale (ensemble)](#intégration-finale-ensemble)
7. [Qui remplit quoi dans Suivi-TP-Webservice.md](#qui-remplit-quoi-dans-suivi-tp-webservicemd)
8. [Pourquoi ce découpage limite les dépendances](#pourquoi-ce-découpage-limite-les-dépendances)
9. [Checklist de suivi](#checklist-de-suivi)

---

## Vue d'ensemble et planning

| Moment | Durée | Qui | Contenu |
|---|---|---|---|
| **Séance 0** | 0 h 00 → 0 h 35 | Ensemble | Parties 0 et 1, contrats, bouchons, routes |
| **Phase parallèle** | 0 h 35 → 2 h 10 | Chacun son bloc | Parties 2 à 8 réparties (voir plus bas) |
| **Point A** | vers 1 h 15 | 4371 prévient 4242 | La v1 est fusionnée dans la branche commune : 4242 enregistre la référence de non-régression |
| **Point B** | vers 1 h 45 | 4242 prévient 4371 | La v2 est fusionnée : 4371 lance `tests/v2.sh` |
| **Intégration** | 2 h 10 → 2 h 50 | Ensemble | Tests croisés, documentation, tag, fiche de suivi |
| **Marge** | 2 h 50 → 3 h 00 | Ensemble | Dernières corrections |

**Répartition des parties du TP :**

| Partie | Intitulé | Réalisée par |
|---|---|---|
| 0 | Préparation | Ensemble |
| 1 | Isoler le modèle | Ensemble |
| 2 | Première route API v1 | ETU 4371 |
| 3 | Codes HTTP et erreurs JSON | ETU 4371 |
| 4 | POST, PUT, DELETE | ETU 4371 |
| 5 | Validation et format d'erreur v1 | ETU 4242 (règles) + ETU 4371 (appel et format v1) |
| 6 | Pourquoi versionner (exercice) | Chacun 3 lignes, relues par l'autre |
| 7 | Version 2 | ETU 4242 (code) + ETU 4371 (tests) |
| 8 | Dépréciation de la v1 | ETU 4371 |
| 9 | Documentation | ETU 4371 (structure, v1, calendrier, migration) + ETU 4242 (v2, tableau des différences) |
| 10 | Facultatif | ETU 4371, puis ETU 4242 si le temps le permet |

---

## Séance 0 : à faire ensemble (parties 0 et 1, environ 35 min)

Cette séance évite presque tous les blocages. À la fin, **un seul commit** contient la base commune.

### 1. Partie 0 : préparation

```bash
git checkout -b etape-1-webservice
git tag v0
curl -i http://localhost:8000/commandes
```

Puis chacun crée sa branche de travail à partir de `etape-1-webservice` :

- `ws/api-v1` → ETU 4371
- `ws/modele-v2` → ETU 4242

### 2. Partie 1 : extraire le modèle (ensemble, un seul clavier)

Écrire `models/CommandeModel.php` avec le SQL des pages web actuelles, en requêtes préparées. Les routes web appellent désormais le modèle. **Un seul commit :** `refactor: extraction du modèle Commande`.

### 3. Fixer les contrats (signatures qui ne changeront plus)

Compléter le modèle avec les signatures finales. Les méthodes qui ne sont pas encore prêtes renvoient une valeur par défaut :

```php
CommandeModel::lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
CommandeModel::compter(?string $statut = null): int          // bouchon : renvoie count(lister())
CommandeModel::trouver(int $id): ?array
CommandeModel::creer(array $data): int                       // renvoie l'id créé
CommandeModel::modifier(int $id, array $data): bool          // false si aucune ligne modifiée
CommandeModel::supprimer(int $id): bool
CommandeModel::valider(array $data): array                   // bouchon : renvoie []
// valider() renvoie [] si tout est correct, sinon ['champ' => 'message']
```

```php
Reponse::ok($data, int $code = 200): void
Reponse::erreur(string $message, int $code): void
Reponse::vide(int $code = 204): void                          // réponse sans corps
CommandePresenterV1::presenter(array $c): array              // renvoie $c tel quel
CommandePresenterV2::presenter(array $c): array              // bouchon : renvoie $c
```

### 4. Créer tous les fichiers de la section 2 de l'énoncé, vides mais chargés

| Fichier | Contenu initial |
|---|---|
| `api/Reponse.php` | Les trois méthodes ci-dessus (`ok`, `erreur`, `vide`) |
| `api/v1/CommandeControllerV1.php` | Cinq méthodes vides : `lister`, `lire`, `creer`, `modifier`, `supprimer` |
| `api/v1/CommandePresenterV1.php` | Bouchon |
| `api/v2/CommandeControllerV2.php` | Les cinq mêmes méthodes, vides |
| `api/v2/CommandePresenterV2.php` | Bouchon |
| `api/DeprecationMiddleware.php` | Classe avec `before()` vide |
| `docs/API_v1.md` et `docs/API_v2.md` | Un titre chacun (fusionnés dans `docs/API.md` en fin de TP) |
| `tests/v1.sh` et `tests/v2.sh` | Ligne `#!/bin/bash` et la variable `BASE` |

### 5. Écrire `api/routes.php` en entier, une seule fois

Les deux groupes sont déclarés tout de suite avec **toutes** les routes. Comme les méthodes existent déjà (vides), rien ne casse. Le middleware est déjà branché sur le groupe v1.

```php
<?php
Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',        [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',    [CommandeControllerV1::class, 'lire']);
    Flight::route('POST /commandes',       [CommandeControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id',    [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'supprimer']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes',        [CommandeControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id',    [CommandeControllerV2::class, 'lire']);
    Flight::route('POST /commandes',       [CommandeControllerV2::class, 'creer']);
    Flight::route('PUT /commandes/@id',    [CommandeControllerV2::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV2::class, 'supprimer']);
});
```

> L'énoncé impose le cahier v2 sur la liste et le format d'erreur. Comme l'erreur v2 apparaît dans la validation (POST et PUT), nous reprenons donc les cinq routes en v2. Si votre enseignant n'en demande que la lecture, supprimez simplement les trois dernières lignes.

Vérifier dans `index.php` que `api/routes.php` et tous les fichiers de `api/` sont chargés (`require_once` ou autoload). **Après la séance 0, plus personne ne modifie `routes.php` ni `index.php`**, sauf la fonction `notFound` (propriété d'ETU 4371).

### 6. Pousser

Un commit « base commune du TP », puis chacun récupère la branche `etape-1-webservice` dans la sienne.

---

## ETU 4242 : Ranton1704, modèle et version 2

### A. Validation partagée (partie 5, règles de gestion)

| Tâche | Fichiers |
|---|---|
| Écrire `valider()` : client obligatoire, montant entier positif, statut dans une liste autorisée (`en_attente`, `payee`, ...), date au format `AAAA-MM-JJ` | `models/CommandeModel.php` (méthode `valider` uniquement) |
| Appeler la **même** méthode dans le formulaire web | contrôleur web des commandes (`controllers/web/`) |
| Constante de la liste des statuts autorisés, réutilisable partout | `models/CommandeModel.php` |

Livrer cette méthode **en premier** : le contrôleur v1 d'ETU 4371 l'appelle déjà (le bouchon renvoie `[]` en attendant).

### B. Test de non-régression de la v1 (partie 7, à faire avant de toucher au modèle)

| Tâche | Fichiers |
|---|---|
| Écrire `tests/v1.sh` avec au moins 6 appels `curl` : liste, un élément, 404, création, validation (400), suppression | `tests/v1.sh` |
| Au **point A**, lancer le script et garder les réponses dans `/tmp/v1_*.json` (référence) | — |
| Après chaque changement du modèle, relancer et comparer avec `diff` : la v1 ne doit pas changer d'un octet (hors en-têtes de dépréciation) | — |

Pendant qu'ETU 4371 construit la v1, ETU 4242 écrit ce script à partir des parties 2 à 5 de l'énoncé. Il teste donc le travail de l'autre.

### C. Modèle prêt pour la v2 (partie 7, étape 1)

| Tâche | Fichiers |
|---|---|
| `lister(?string $statut, ?int $limite, int $decalage)` avec `WHERE` et `LIMIT/OFFSET` en requêtes préparées | `models/CommandeModel.php` |
| `compter(?string $statut)` | `models/CommandeModel.php` |
| Vérifier que les appels sans paramètres (pages web, v1) fonctionnent comme avant | relancer `tests/v1.sh` |

### D. Version 2 (partie 7, étapes 3 et 5)

| Tâche | Fichiers |
|---|---|
| `CommandePresenterV2::presenter()` : `date_cmd` → `date_commande`, `montant` → `{valeur, devise: "MGA"}`, `id` en entier | `api/v2/CommandePresenterV2.php` |
| `lister` v2 : paramètres `page` et `limite` (bornes : page ≥ 1, limite entre 1 et 100), filtre `statut`, réponse `{ data: [...], meta: { page, limite, total } }` | `api/v2/CommandeControllerV2.php` |
| `lire`, `creer`, `modifier`, `supprimer` v2 | `api/v2/CommandeControllerV2.php` |
| Format d'erreur v2 : `{ "erreur": { "code": "VALIDATION", "message": "...", "champs": {...} } }` (fonction privée dans ce contrôleur, **sans modifier** `Reponse.php`) | `api/v2/CommandeControllerV2.php` |

**Règle d'or :** ne jamais modifier le format dans le modèle. Tout changement de forme se fait dans le présentateur.

### E. Documentation v2 (partie 9)

- `docs/API_v2.md` : routes v2, exemple `curl` et réponse pour chacune, codes de retour.
- Tableau des différences v1 / v2 (reprendre le cahier de la partie 7).

### F. Exercice de la partie 6 et questions

- Classer les changements **1, 2 et 3** (champ `email`, renommage `date_cmd`, montant en objet), 1 phrase de justification chacun.
- Répondre aux trois questions de réflexion de la partie 7 (SQL non dupliqué, où modifier une nouvelle règle de validation, changement possible sans casser la v1).

### G. Tests croisés à faire pour l'autre

Tester à la main avec `curl` les routes v1 d'ETU 4371 (en plus de `tests/v1.sh`), surtout les cas d'erreur (JSON invalide, ressource inexistante, `PUT` sur un identifiant absent).

---

## ETU 4371 : andry-stack, API version 1 et transversal

### A. Réponses JSON et erreurs (parties 2 et 3)

| Tâche | Fichiers |
|---|---|
| Implémenter `Reponse::ok`, `Reponse::erreur`, `Reponse::vide` (204 sans corps) | `api/Reponse.php` |
| `Flight::map('notFound', ...)` : JSON pour toute URL commençant par `/api`, page HTML existante sinon | `index.php` (la seule modification autorisée) |
| Vérifier qu'une version inexistante (`/api/v9/commandes`) renvoie 404 en JSON | test `curl` |

### B. Contrôleur v1 (parties 2 à 5)

| Tâche | Fichiers |
|---|---|
| `lister` : `CommandeModel::lister()` + `array_map` avec `CommandePresenterV1` + `Reponse::ok` (liste vide = `[]`, JSON valide) | `api/v1/CommandeControllerV1.php` |
| `lire($id)` : 200 avec l'objet, 404 JSON si absent | idem |
| `creer` : lecture du corps (`json_decode(Flight::request()->getBody(), true)`), 400 si JSON invalide, appel à `valider()`, 201 + en-tête `Location: /api/v1/commandes/{id}` | idem |
| `modifier($id)` : 404 si absent **avant** de modifier, 400 si invalide, 200 sinon | idem |
| `supprimer($id)` : 404 si absent, 204 **sans corps** | idem |
| Format d'erreur v1 imposé : `{ "erreur": "montant : entier positif attendu" }` (premier message renvoyé par `valider()`) | idem |
| Ne jamais mettre de SQL dans le contrôleur : tout passe par `CommandeModel` | — |

### C. Dépréciation (partie 8)

| Tâche | Fichiers |
|---|---|
| `before()` : en-têtes `Deprecation: true`, `Sunset: Wed, 30 Jun 2027 23:59:59 GMT`, `Link: </api/v2>; rel="successor-version"` | `api/DeprecationMiddleware.php` |
| Vérifier que **seule la v1** porte ces en-têtes (déjà branché sur le groupe v1 en séance 0) | `curl -i` sur v1 et sur v2 |

### D. Tests de la v2, écrits à partir du cahier (partie 7)

| Tâche | Fichiers |
|---|---|
| Écrire `tests/v2.sh` : liste avec enveloppe `data/meta`, pagination `?page=1&limite=5`, filtre `?statut=payee`, forme du montant, `date_commande`, erreur de validation avec `champs` | `tests/v2.sh` |
| Au **point B**, lancer le script sur la v2 d'ETU 4242 et signaler les écarts avec le cahier | — |

### E. Documentation (partie 9)

- `docs/API_v1.md` : routes v1 (verbe, adresse, description, codes de retour), exemple `curl` et réponse pour chaque route.
- Calendrier : date de dépréciation de la v1 et date de retrait (`Sunset`).
- Conseil de migration v1 → v2, 5 lignes maximum.
- En fin de TP, fusion avec `docs/API_v2.md` dans `docs/API.md` (voir intégration).

### F. Exercice de la partie 6 et questions

- Classer les changements **4, 5 et 6** (paramètre `?statut=`, enveloppe `{data}`, 404 au lieu d'une liste vide), 1 phrase de justification chacun.
- Répondre aux deux questions de la partie 2 (table vide, comparaison page HTML et JSON).

### G. Partie 10 (facultatif)

Dans l'ordre de difficulté : `X-API-Version`, route `GET /api` listant les versions, puis `openapi.yaml`. À faire seulement après le point B.

### H. Tests croisés à faire pour l'autre

Tester à la main avec `curl` la v2 d'ETU 4242, notamment les bornes (`page=0`, `limite=1000`, `statut` inconnu) et les erreurs avec `champs`.

---

## Les deux points de rendez-vous

Ce ne sont pas des attentes : chacun continue de travailler sur autre chose en attendant.

| Point | Condition | Ce que fait celui qui attendait |
|---|---|---|
| **A** : la v1 est fusionnée dans `etape-1-webservice` | ETU 4371 : routes 200/201/204/400/404 fonctionnelles, **sans** les en-têtes de dépréciation si besoin | ETU 4242 récupère, lance `tests/v1.sh`, enregistre la référence, puis modifie `lister()` et `compter()` |
| **B** : la v2 est fusionnée | ETU 4242 : liste v2 avec `data/meta`, pagination et filtre | ETU 4371 lance `tests/v2.sh` et ouvre les corrections éventuelles |

En attendant le point A, ETU 4242 travaille sur `valider()`, `CommandePresenterV2`, `tests/v1.sh` et `docs/API_v2.md`. En attendant le point B, ETU 4371 travaille sur le middleware, `tests/v2.sh` et `docs/API_v1.md`.

---

## Intégration finale (ensemble)

| Étape | Qui | Détail |
|---|---|---|
| 1. Fusion | ETU 4371 puis ETU 4242 | La v1 est fusionnée avant la v2, car `tests/v1.sh` sert de référence |
| 2. Non-régression complète | ETU 4242 | Relancer `tests/v1.sh` et remplir le tableau de la section 5 du suivi. Seul le corps est comparé, les en-têtes de dépréciation sont attendus |
| 3. Tests v2 | ETU 4371 | Relancer `tests/v2.sh` |
| 4. Contrôle des critères | Ensemble | Aucun SQL dans les routes ni dans les contrôleurs d'API ; dépréciation sur la v1 uniquement ; un commit par partie |
| 5. Documentation | Ensemble | Fusionner `API_v1.md` et `API_v2.md` dans `docs/API.md` (routes, exemples, différences, calendrier, migration), puis supprimer les deux fichiers temporaires |
| 6. Livrables | Ensemble | Tag `v1.0-api` sur le dernier commit de `etape-1-webservice`, push avec les tags |
| 7. Fiche de suivi | Ensemble | Remplir `Suivi-TP-Webservice.md` (voir tableau ci-dessous) |

**Messages de commit imposés par l'énoncé** (un commit par partie, par celui qui l'a réalisée) :

| Partie | Message |
|---|---|
| 1 | `refactor: extraction du modèle Commande` |
| 2 | `feat(api): GET /api/v1/commandes` |
| 3 | `feat(api): réponses d'erreur JSON` |
| 4 | `feat(api): création, modification, suppression` |
| 5 | `feat(api): validation partagée` |
| 7 | `feat(api): version 2` |
| 8 | `feat(api): dépréciation de la v1` |

---

## Qui remplit quoi dans Suivi-TP-Webservice.md

| Section du suivi | ETU 4242 | ETU 4371 |
|---|---|---|
| En-tête (binôme, dépôt) | Ensemble | Ensemble |
| 1. Avancement (statut, temps, hash du commit) | Lignes des parties qu'il a réalisées (1 avec l'autre, 5, 7) | Lignes de ses parties (2, 3, 4, 8, 9) |
| 2. Preuves de fonctionnement | Partie 5 (validation 400) et partie 7 (liste v2 avec pagination et filtre) | Parties 2, 3, 4 et 8 |
| 3. Exercice de la partie 6 | Changements 1, 2, 3 | Changements 4, 5, 6 |
| 4. Questions de réflexion | Les trois questions de la partie 7 | La question de la partie 2 |
| 5. Test de non-régression de la v1 | Remplit le tableau | Relit et signe |
| 6. Difficultés rencontrées | Ses propres difficultés | Ses propres difficultés |
| 7. Usage de l'IA | Ses propres usages, plus l'exemple d'une réponse corrigée | Ses propres usages |
| 8. Répartition du travail | Colonne « réalisées » : ses parties. Colonne « relues » : la v1 d'ETU 4371 | Colonne « réalisées » : ses parties. Colonne « relues » : la v2 d'ETU 4242 |
| 9. Bilan | Trois notions chacun, puis mise en commun | Trois notions chacun, puis mise en commun |

---

## Pourquoi ce découpage limite les dépendances

| Risque de blocage | Solution |
|---|---|
| L'un attend le modèle de l'autre | Le modèle de base est écrit ensemble en séance 0 avec les signatures finales |
| `valider()` pas encore prête pour la v1 | Bouchon qui renvoie `[]` ; la méthode est complétée sans changer sa signature |
| Conflits dans `routes.php` | Tout le fichier est écrit en séance 0, y compris le middleware |
| Conflits dans `Reponse.php` | Propriété d'ETU 4371 ; ETU 4242 écrit son format d'erreur v2 dans son contrôleur |
| La v1 change à cause de la v2 | ETU 4242 écrit `tests/v1.sh` **avant** de toucher au modèle, et compare avec `diff` |
| Chacun ne comprend que son code | Chacun écrit les tests de l'autre (`v1.sh` par 4242, `v2.sh` par 4371) et fait des tests croisés |
| Conflits dans la documentation | Deux fichiers temporaires `API_v1.md` et `API_v2.md`, fusionnés à la fin |

**Équilibre :** ETU 4242 a la validation, le modèle paginé, le présentateur, le contrôleur v2 et la non-régression ; ETU 4371 a les réponses JSON, le contrôleur v1, la dépréciation, les tests de la v2, la documentation et la partie facultative. Si l'un des deux prend du retard, le facultatif (partie 10) est la variable d'ajustement.

---

## Checklist de suivi

### Séance 0 (ensemble)

- [ ] Branche `etape-1-webservice` et tag `v0`
- [ ] Modèle extrait, pages web fonctionnelles
- [ ] Signatures du modèle, de `Reponse` et des présentateurs figées
- [ ] Fichiers de `api/`, `docs/` et `tests/` créés
- [ ] `api/routes.php` complet (v1 avec middleware, v2) et chargé par `index.php`
- [ ] Branches `ws/api-v1` et `ws/modele-v2` créées

### ETU 4242 : Ranton1704

- [ ] `valider()` complet et utilisé par le formulaire web
- [ ] `tests/v1.sh` écrit (6 appels minimum)
- [ ] Référence de la v1 enregistrée au point A
- [ ] `lister()` paginé et filtré, `compter()`
- [ ] `CommandePresenterV2`
- [ ] Liste v2 : `data`, `meta`, pagination, filtre
- [ ] Lecture, création, modification, suppression v2
- [ ] Erreur v2 avec `champs`
- [ ] Non-régression : v1 identique
- [ ] `docs/API_v2.md` et tableau des différences
- [ ] Partie 6 : changements 1 à 3 + questions de la partie 7
- [ ] Tests croisés de la v1 d'ETU 4371

### ETU 4371 : andry-stack

- [ ] `Reponse.php` (`ok`, `erreur`, `vide`)
- [ ] `notFound` en JSON pour `/api`
- [ ] Contrôleur v1 : liste, lecture avec 404
- [ ] Création 201 + `Location`, modification, suppression 204
- [ ] Validation appelée, format d'erreur v1
- [ ] `DeprecationMiddleware` (v1 uniquement)
- [ ] `tests/v2.sh` écrit et lancé au point B
- [ ] `docs/API_v1.md`, calendrier, conseil de migration
- [ ] Partie 6 : changements 4 à 6 + question de la partie 2
- [ ] Tests croisés de la v2 d'ETU 4242
- [ ] (Facultatif) `X-API-Version`, `GET /api`, `openapi.yaml`

### Fin de partie (ensemble)

- [ ] Fusion v1 puis v2
- [ ] Non-régression et tests v2 réussis
- [ ] `docs/API.md` fusionné
- [ ] Un commit par partie, messages conformes
- [ ] Tag `v1.0-api` poussé
- [ ] `Suivi-TP-Webservice.md` rempli par les deux
