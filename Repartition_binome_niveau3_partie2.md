# Répartition du travail : niveau 3, partie 2 (confort et robustesse)

**Projet :** Gestion Quincaillerie (FlightPHP, SQLite)
**Dépôt :** https://github.com/andry-stack/FlightPhp

| Membre | ETU | Bloc confié |
|---|---|---|
| Ranton1704 | 4242 | **Affichage et utilisateur** : étape 2 (alertes du tableau de bord) + étape 3 (préférences et langues) |
| andry-stack | 4371 | **Données et robustesse** : étape 1 (corbeille et restauration) + étape 4 (perte de connexion, anti-doublon) |

> Principe, comme pour la partie 1 : une **séance 0 commune** pour le schéma SQL, les contrats et les fichiers partagés, puis chacun avance **en parallèle** dans ses propres fichiers.
>
> Logique du découpage : ETU 4371 continue sur ce qu'il connaît (suppressions, journal, commandes) ; ETU 4242 continue sur le compte et le profil (préférences). Chacun a 10 fonctions à réaliser.
>
> Les chemins suivent le squelette FlightPHP et les noms de tables proposés en partie 1 (`products`, `orders`, `order_lines`, `users`). Adaptez-les à votre code réel.

---

## Sommaire

1. [Séance 0 : à faire ensemble](#séance-0--à-faire-ensemble-environ-1-h)
2. [ETU 4242 : alertes et préférences](#etu-4242--ranton1704-alertes-et-préférences)
3. [ETU 4371 : corbeille et perte de connexion](#etu-4371--andry-stack-corbeille-et-perte-de-connexion)
4. [Étape 5 : contrôle qualité (partagé)](#étape-5--contrôle-qualité-final-partagé)
5. [Étape 6 : jalon final et démonstration](#étape-6--jalon-final-et-démonstration-ensemble)
6. [Pourquoi ce découpage limite les dépendances](#pourquoi-ce-découpage-limite-les-dépendances)
7. [Checklist de suivi](#checklist-de-suivi)

---

## Séance 0 : à faire ensemble (environ 1 h)

### 1. Vérifier les prérequis de la partie 1

Avant tout, cocher ensemble les prérequis de la fiche (mot de passe oublié, vérification e-mail, journal, historique, tests). Tout point fragile est corrigé **par celui qui l'a codé** en partie 1.

### 2. Compléter le schéma en un seul commit

Fichier : `database/schema.sql`

| Table / colonne | Utilisée par | Rôle |
|---|---|---|
| `products.stock_threshold` (INTEGER NOT NULL DEFAULT 5) | ETU 4242 | Seuil de stock bas propre à chaque produit |
| `user_preferences` (user_id PRIMARY KEY, locale TEXT DEFAULT 'fr', notifications_enabled INTEGER DEFAULT 1, updated_at) | ETU 4242 | Préférences stockées côté serveur |
| `idempotency_keys` (id, key TEXT UNIQUE, user_id, entity, entity_id, created_at) | ETU 4371 | Empêcher les doublons lors d'un nouvel essai |

### 3. Créer les fichiers partagés vides (« bouchons »)

Ces fichiers évitent que les deux membres modifient les mêmes lignes.

| Fichier | Contenu initial | Rempli par |
|---|---|---|
| `app/helpers/i18n.php` | fonction `__(string $key): string` qui renvoie la clé telle quelle | ETU 4242 |
| `lang/fr/common.php`, `lang/mg/common.php` (ou `en`) | tableaux vides | ETU 4242 |
| `lang/fr/trash.php`, `lang/mg/trash.php` | tableaux vides | ETU 4371 |
| `app/views/partials/lang_switcher.php` | vide | ETU 4242 |
| `app/views/partials/network_status.php` | vide | ETU 4371 |
| `public/js/network.js` | vide | ETU 4371 |
| `app/config/routes_prefs.php` | vide | ETU 4242 |
| `app/config/routes_trash.php` | vide | ETU 4371 |

Puis, **une seule fois et ensemble**, dans le layout principal (`app/views/layout.php` ou équivalent) :

```php
<?php include __DIR__ . '/partials/lang_switcher.php'; ?>
<?php include __DIR__ . '/partials/network_status.php'; ?>
<script src="/js/network.js"></script>
```

et dans `app/config/routes.php` : inclure `routes_prefs.php` et `routes_trash.php`.

À partir de là, plus personne ne touche au layout ni à `routes.php`.

### 4. Règle commune pour les textes

Tout **nouveau** texte affiché s'écrit `<?= __('trash.restore') ?>` et non en dur. Chacun ajoute ses clés dans **ses propres** fichiers de langue (`common.php` pour ETU 4242, `trash.php` pour ETU 4371).

### 5. Branches Git

- `feature/alertes-preferences` → ETU 4242
- `feature/corbeille-reseau` → ETU 4371

---

## ETU 4242 : Ranton1704, alertes et préférences

### A. Étape 2 : alertes du tableau de bord

| Tâche | Fichiers |
|---|---|
| Requête SQL du stock bas (calcul côté base) | `app/models/Product.php` → `findLowStock()` |
| Requête SQL des commandes en retard (calcul côté base) | `app/models/Order.php` → `findLate()` (méthode **ajoutée**, sans toucher aux méthodes d'ETU 4371) |
| Bloc d'alertes avec icône + texte (jamais la couleur seule) | `app/views/dashboard/alerts.php` (inclus dans la vue du tableau de bord) |
| Lien de chaque alerte vers la liste filtrée : `/produits?filtre=stock_bas`, `/commandes?filtre=en_retard` | `DashboardController`, ajout du filtre dans les contrôleurs de liste produits et commandes |
| Champ « seuil » dans le formulaire produit | vue et contrôleur de création/édition de produit |
| Seuils de démonstration | `database/seed.sql` (quelques produits sous leur seuil) |

**Définitions proposées :**

- Seuil de stock bas : **propre à chaque produit** (`stock_threshold`), car une quincaillerie ne gère pas des vis et des brouettes de la même façon. Valeur par défaut : 5.
- Commande en retard : commande non supprimée, au statut `en_attente`, `validee` ou `en_preparation`, créée il y a **plus de 48 heures**.

**Requête de l'alerte de stock bas (SQLite) :**

```sql
SELECT id, name, stock, stock_threshold
FROM products
WHERE deleted_at IS NULL
  AND stock <= stock_threshold
ORDER BY (stock - stock_threshold) ASC;
```

**Requête des commandes en retard (SQLite) :**

```sql
SELECT id, created_at, status
FROM orders
WHERE deleted_at IS NULL
  AND status IN ('en_attente', 'validee', 'en_preparation')
  AND created_at < datetime('now', '-48 hours')
ORDER BY created_at ASC;
```

### B. Étape 3 : préférences de l'utilisateur

| Tâche | Fichiers |
|---|---|
| Modèle des préférences (lecture, création par défaut, mise à jour) | `app/models/UserPreference.php` |
| Écran des préférences : langue + notifications | `app/controllers/PreferenceController.php`, `app/views/preferences/edit.php` |
| Enregistrement côté serveur (POST + jeton CSRF si vous en avez un) | `PreferenceController::update()` |
| Chargement de la langue à la connexion, puis en session | méthode de connexion : **un seul appel ajouté**, à signaler au binôme |
| Fonction `__()` réelle : charge `lang/{locale}/*.php`, repli sur le français si une clé manque | `app/helpers/i18n.php` |
| Traduction des libellés principaux (menu, connexion, tableau de bord, alertes) | `lang/fr/common.php`, `lang/mg/common.php`, vues concernées |
| Sélecteur de langue | `app/views/partials/lang_switcher.php` |
| Notifications désactivées → les alertes ne sont plus affichées (ou plus envoyées par `Mailer`) | `DashboardController`, `Mailer` |
| Routes `/preferences` | `app/config/routes_prefs.php` |

**Organisation des traductions proposée :** un fichier PHP par langue et par module, qui renvoie un tableau `clé => texte`. Simple, sans dépendance, et chaque membre a ses propres fichiers, ce qui évite les conflits Git.

**Test obligatoire :** changer la langue, se déconnecter, se reconnecter **depuis un autre navigateur** et vérifier que la langue est conservée (preuve que c'est stocké en base et non dans un cookie).

### C. Tests (étape 5)

- Alerte de stock bas visible et lien vers la liste filtrée correct.
- Préférences retrouvées depuis un autre navigateur.
- Route `/preferences` inaccessible sans être connecté ; un utilisateur ne peut pas modifier les préférences d'un autre.

---

## ETU 4371 : andry-stack, corbeille et perte de connexion

### A. Étape 1 : corbeille et restauration

| Tâche | Fichiers |
|---|---|
| Écran de la corbeille : éléments dont `deleted_at` n'est pas NULL (produits, commandes, et autres entités supprimables) | `app/controllers/TrashController.php`, `app/views/trash/index.php` |
| Restauration (`deleted_at = NULL`) | `TrashController::restore()` |
| Suppression définitive, réservée à l'admin (`AdminMiddleware` de la partie 1) | `TrashController::destroy()` |
| `AuditLogger::log('restore', ...)` et `AuditLogger::log('hard_delete', ...)` | `TrashController` |
| Règle sur les données liées (voir ci-dessous), dans une transaction | `TrashController`, modèles `Order` et `Product` |
| Textes de la corbeille via `__()` | `lang/fr/trash.php`, `lang/mg/trash.php` |
| Routes `/corbeille`, `/corbeille/restaurer/@type/@id`, `/corbeille/supprimer/@type/@id` (POST uniquement) | `app/config/routes_trash.php` |

**Règle proposée pour les données liées :**

- Restaurer une **commande** restaure aussi ses **lignes** supprimées en même temps qu'elle.
- Restaurer un **produit** ne restaure rien d'autre.
- Restaurer une commande dont un produit est encore dans la corbeille : restauration acceptée, avec un message d'avertissement.
- Suppression définitive d'un produit encore présent dans des lignes de commande : **refusée**, pour ne pas casser l'historique des ventes.

**Vidage automatique de la corbeille, réponse proposée :** non. La corbeille sert de filet de sécurité et de trace ; un vidage silencieux ferait disparaître des données sans action humaine identifiable dans le journal. Le vidage reste une action manuelle de l'administrateur, donc journalisée.

### B. Étape 4 : gestion de la perte de connexion

| Tâche | Fichiers |
|---|---|
| Détection en ligne / hors ligne (`navigator.onLine`, événements `online` et `offline`) + bandeau avec icône et texte | `public/js/network.js`, `app/views/partials/network_status.php` |
| Envoi des formulaires sensibles (création de commande, ajout de ligne) en `fetch()` avec `try/catch` | `public/js/network.js` (attribut `data-safe-submit` sur les formulaires concernés) |
| Message clair en cas d'échec réseau, saisie **conservée** (le formulaire n'est pas rechargé) | `public/js/network.js` |
| Bouton « Réessayer » qui renvoie exactement la même requête | `public/js/network.js` |
| Anti-doublon : jeton unique généré côté serveur à l'affichage du formulaire, dans un champ caché `idempotency_key` | vues des formulaires de commande, `app/helpers/idempotency.php` |
| Côté serveur : si la clé existe déjà dans `idempotency_keys`, renvoyer la commande déjà créée au lieu d'en créer une nouvelle (contrainte `UNIQUE` + transaction) | contrôleur des commandes, `app/models/IdempotencyKey.php` |

**Pourquoi un nouvel essai peut créer un doublon (à reformuler avec vos mots) :** la requête peut être arrivée au serveur et avoir créé la commande, alors que c'est la réponse qui s'est perdue. Le navigateur croit à un échec et renvoie la même demande, ce qui crée une deuxième commande. Avec une clé unique envoyée à chaque essai, le serveur reconnaît la demande déjà traitée et ne la refait pas.

**Méthode de test :** outils du navigateur → onglet Réseau → « Hors ligne » pendant l'envoi ; puis repasser en ligne et cliquer sur « Réessayer ». Vérifier en base qu'il n'y a qu'**une** commande. Deuxième test : ralentir le réseau (« 3G lente ») et cliquer deux fois sur le bouton d'envoi.

### C. Tests (étape 5)

- Restaurer une commande et vérifier que ses lignes reviennent.
- Suppression définitive refusée à un non-admin (403) et présente dans le journal pour l'admin.
- Perte de connexion pendant l'envoi : message, saisie conservée, aucun doublon.

---

## Étape 5 : contrôle qualité final (partagé)

Chaque point a un responsable, mais **l'autre relit** (contrôle croisé).

| Point de contrôle | Responsable | Relecteur |
|---|---|---|
| Aucun secret dans Git (`.env` ignoré, `.env.example` fourni, historique vérifié avec `git log -p | grep -i password`) | ETU 4242 | ETU 4371 |
| Droits vérifiés sur **chaque** route (tableau route → rôle requis dans le `README`) | ETU 4371 | ETU 4242 |
| Base SQLite recréée de zéro avec `schema.sql` puis `seed.sql`, sans erreur | ETU 4242 | ETU 4371 |
| Parcours principaux sur téléphone et sur ordinateur | les deux | — |
| Liste des fonctions non terminées dans le `README` | ETU 4371 | ETU 4242 |
| (Optionnel) Tests automatisés des parcours critiques | celui qui a le temps | l'autre |

**Faiblesses connues :** l'envoi d'e-mails est simulé et aucun service SMTP n'est configuré. Les fichiers de traduction français et malgache sont encore des bouchons vides. Les alertes, préférences, corbeille/restauration, fonctionnement hors ligne et anti-doublon ne sont pas encore implémentés. Le schéma a été vérifié sur SQLite en mémoire, mais la base locale n'a pas été recréée; les parcours de navigateur et les tests fonctionnels restent à effectuer.

---

## Étape 6 : jalon final et démonstration (ensemble)

1. **Fusion** : ETU 4371 fusionne d'abord, puis ETU 4242 (qui vérifie que tous les textes de la corbeille passent bien par `__()`).
2. `README`, `schema.sql`, `seed.sql` à jour ; note de recherche complétée avec ses sources (à se partager selon le sujet demandé par l'enseignant).
3. **Répétition de la démonstration** : chacun présente des fonctions **codées par l'autre**, pour prouver que les deux comprennent tout le projet.

| Étape du scénario | Présentée par |
|---|---|
| Réinitialisation du mot de passe | ETU 4371 |
| Vérification de l'adresse e-mail | ETU 4371 |
| Changement de statut et historique | ETU 4242 |
| Suppression, corbeille, restauration | ETU 4242 |
| Alerte de stock bas et liste filtrée | ETU 4371 |
| Changement de langue conservé après reconnexion | ETU 4371 |
| Journal consulté en tant qu'administrateur | ETU 4242 |
| Perte de connexion pendant un envoi | ETU 4242 |

4. Relevé de l'adresse du dernier commit et remplissage de la fiche, y compris « Usage de l'IA ».

---

## Pourquoi ce découpage limite les dépendances

| Risque de blocage | Solution |
|---|---|
| Les deux modifient le layout | Deux fichiers partiels inclus une seule fois en séance 0 |
| Les deux modifient `routes.php` | Deux nouveaux fichiers de routes |
| Conflits dans les fichiers de langue | Un fichier de langue par module et par membre |
| La corbeille attend la traduction | `__()` existe dès le jour 1 (renvoie la clé) ; la vraie traduction arrive plus tard sans rien changer |
| Les deux modifient le modèle `Order` | ETU 4242 **ajoute** seulement `findLate()` ; ETU 4371 touche à la création et à la restauration |
| Les deux modifient la méthode de connexion | ETU 4242 ajoute une seule ligne (chargement de la langue), annoncée au binôme |

---

## Checklist de suivi

### Séance 0 (ensemble)

- [ ] Prérequis de la partie 1 vérifiés
- [x] Colonnes et tables ajoutées dans `schema.sql`
- [x] Bouchons créés (`__()`, fichiers de langue, partiels, `network.js`, fichiers de routes)
- [x] Partiels inclus dans le layout, routes incluses
- [ ] Branches créées

### ETU 4242 : Ranton1704

- [ ] Alerte de stock bas (requête SQL)
- [ ] Alerte de commandes en retard (requête SQL)
- [ ] Icône + texte sur chaque alerte
- [ ] Liens vers les listes filtrées
- [ ] Champ de seuil dans le formulaire produit
- [ ] Table et modèle des préférences
- [ ] Choix de la langue (deux langues sur les libellés principaux)
- [ ] Activation / désactivation des notifications
- [ ] Préférences retrouvées depuis un autre navigateur
- [ ] Tests de l'étape 5 de son bloc

### ETU 4371 : andry-stack

- [ ] Écran de la corbeille
- [ ] Restauration
- [ ] Suppression définitive réservée à l'admin
- [ ] Restauration et suppression définitive journalisées
- [ ] Règle des données liées appliquée
- [ ] Détection en ligne / hors ligne
- [ ] Message d'échec réseau clair
- [ ] Saisie conservée + bouton « Réessayer »
- [ ] Anti-doublon par clé unique
- [ ] Tests de l'étape 5 de son bloc

### Fin de partie (ensemble)

- [ ] Contrôle qualité croisé terminé
- [ ] Fusion des deux branches
- [ ] Démonstration répétée en échangeant les présentateurs
- [ ] Fiche d'avancement remplie
