# Gestion Quincaillerie - FlightPHP Application

Application de gestion pour une quincaillerie développée avec FlightPHP v3.

## Installation

### Pré-requis
- PHP 8.0 ou supérieur
- Composer
- SQLite3 (extension PHP)
- Git

### Étapes d'installation

1. **Cloner le dépôt**
```bash
git clone <url-du-depot>
cd FlightPhp
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configurer l'application**
```bash
cp app/config/config_sample.php app/config/config.php
```

Éditez `app/config/config.php` si nécessaire (chemin SQLite, etc.).

4. **Initialiser la base de données**
```bash
php init_db.php
```

Cela crée le fichier `database.sqlite` à la racine du projet avec les tables et données de test.

5. **Lancer le serveur de développement**
```bash
composer start
```

Ou manuellement :
```bash
php -S localhost:8000 -t public
```

6. **Accéder à l'application**
Ouvrez http://localhost:8000 dans votre navigateur.

## Fonctionnalités

### Authentification
- Inscription avec hachage de mot de passe
- Vérification de l'adresse e-mail à l'inscription et lors d'un changement d'adresse
- Connexion avec vérification
- Déconnexion
- Mot de passe oublié (jeton haché en base, à usage unique, valable 30 minutes)
- Changement de mot de passe (avec vérification de l'ancien)

### Méthode d'envoi des e-mails
- En développement, les e-mails sont simulés et ajoutés à `storage/logs/mail.log` (une entrée JSON par ligne).
- Chaque entrée contient la date, le destinataire, le sujet et le corps du message.
- Les liens de vérification expirent après 24 heures. Aucun e-mail réel n'est envoyé.
- Définissez `APP_URL` si l'application n'est pas lancée sur `http://localhost:8000`. Exemple PowerShell : `$env:APP_URL = 'http://localhost:8000'`.
- Le fichier de journal des e-mails est ignoré par Git.

### Gestion des clients
- Liste avec pagination, tri et recherche
- Détail client avec commandes
- CRUD complet (création, modification, suppression logique)

### Gestion des commandes
- Liste avec pagination et filtres
- Création avec lignes de commande
- Transaction PDO pour gestion du stock
- Annulation avec restauration du stock
- Calcul total côté serveur (HT, TVA, TTC)

### Gestion des articles
- Liste avec pagination, tri, recherche et filtres (stock bas, épuisé)
- CRUD complet
- Seuil de stock configurable par article (alerte au seuil ou en dessous)

### Gestion des catégories
- Liste
- CRUD complet
- Vérification des articles associés avant suppression

### Corbeille
- Suppression logique des clients, articles, catégories, commandes, utilisateurs et dépenses
- Consultation et suppression définitive réservées au rôle administrateur
- Les clés étrangères empêchent la purge d'éléments encore référencés

### Tableau de bord
- Ventes du jour et par période sélectionnée
- Commandes en attente
- Top 10 articles les plus vendus
- Liste des articles en stock bas
- Alertes accessibles pour les articles au seuil et les commandes en cours depuis plus de 48 heures
- Commandes récentes
- Graphiques (Chart.js)

### Profil utilisateur
- Modification du nom et changement d'adresse e-mail après confirmation du lien envoyé à la nouvelle adresse
- Changement de mot de passe avec vérification de l'ancien

### Recherche et filtres
- Recherche temporisée sur les listes de clients, articles et commandes
- Filtres de catégorie et de stock pour les articles
- Période, statut, recherche et commandes en retard pour les commandes, avec conservation des critères dans l'URL

### Préférences et langues
- Préférences de langue français/malgache et notifications d'alertes enregistrées par utilisateur
- Les alertes du tableau de bord peuvent être désactivées depuis `/preferences`
- Pour mettre à jour une base existante sans la réinitialiser, exécutez `php database/migrate_level3_part2.php`.
- La migration peut être testée sur une autre base en passant son chemin : `php database/migrate_level3_part2.php chemin/vers/test.sqlite`.

### Sécurité
- Protection CSRF (token consommé côté serveur)
- Anti double soumission
- Les utilisateurs non vérifiés peuvent se connecter et consulter, mais ne peuvent pas créer de commande ou modifier leur profil
- Rôles : user, manager, admin
- Contrôle d'accès par rôle
- Contrôle de propriété (vendeurs ne voient que leurs commandes)

### Accès aux routes

| Route(s) | Accès requis |
|---|---|
| `/register`, `/login`, `/logout`, `/forgot-password`, `/reset-password/{token}`, `/mot-de-passe-oublie`, `/reinitialiser/{token}`, `/verification-email`, `/verifier-email/{token}`, `/renvoyer-verification` | Public |
| `/customers`, `/customers/{id}`, `/customers/create`, `/customers/{id}/edit` | Connecté : `user`, `manager` |
| `POST /customers/{id}/delete` | Connecté : `manager` |
| `/orders`, `/orders/create` (GET), `/orders/{id}` | Connecté : `user`, `manager`, `admin` |
| `POST /orders/create` | Connecté et adresse vérifiée : `user`, `manager`, `admin` |
| `POST /orders/{id}/cancel`, `POST /orders/{id}/delete` | Connecté : `manager`, `admin` |
| `/dashboard` | Connecté : `manager`, `admin` |
| `GET/POST /preferences` | Connecté : `user`, `manager`, `admin` (POST protégé par CSRF) |
| `GET /profile` | Connecté : `user`, `manager`, `admin` |
| `POST /profile/update`, `POST /profile/change-password` | Connecté et adresse vérifiée : `user`, `manager`, `admin` |
| `/articles`, `/articles/{id}`, `/categories`, `/categories/{id}` | Connecté : `user`, `manager`, `admin` |
| Création, modification et suppression des articles et catégories | Connecté : `manager`, `admin` |
| `/admin/trash` et `POST /admin/trash/purge` | Connecté : `admin` |
| `/admin/journal` | Connecté : `admin` |
| `/api/users`, `/api/users/{id}` et `POST /api/users/{id}` | Connecté : `admin` |

La route `/preferences` est accessible aux utilisateurs connectés (rôles `user`, `manager`, `admin`) et les modifications sont protégées par CSRF. Les routes de corbeille restent décrites dans leur section dédiée.

### État connu — niveau 3, partie 2

Le socle d'alertes, de seuils de stock, de préférences persistantes et de traduction français/malgache est disponible. La corbeille/restauration, la gestion hors ligne et l'anti-doublon côté commandes ont leur propre état dans la fiche d'avancement. Les essais navigateur et multi-appareils restent à réaliser.

| Fonction restante ou contrôle à faire | État |
|---|---|
| Corbeille et restauration | À réaliser par ETU 4371 |
| Envoi hors ligne avec conservation de saisie et anti-doublon | À réaliser par ETU 4371 |
| Vérifier les préférences après reconnexion depuis un autre navigateur | À tester manuellement |
| Vérifier les autorisations HTTP de `/preferences` dans un navigateur | À tester manuellement |
| Parcours responsive téléphone/ordinateur et contrôle croisé | À réaliser |

### Interface
- Layout commun avec navigation adaptée au rôle connecté
- Messages flash de succès et d'erreur après les actions
- Feuille de style centrale responsive dans `public/assets/css/app.css`

### Vérifications
La syntaxe PHP de l'application peut être vérifiée avec :
```bash
find app public -name '*.php' -print0 | xargs -0 -n1 php -l
```

Les tests ciblés des seuils, alertes, préférences, traductions et migration utilisent uniquement SQLite en mémoire :
```bash
php tests/level3_part2_test.php
```

Le scénario de fumée des commandes et du tableau de bord est disponible ici (il initialise et remplace la base `database.sqlite`; exécutez-le uniquement sur une base de test isolée) :
```bash
bash app/commands/smoke_test_orders_dashboard.sh
```
Il initialise la base, se connecte avec le compte gestionnaire, crée une commande,
vérifie la variation du stock, annule la commande et contrôle le tableau de bord.

## Structure du projet

```
project-root/
│
├── app/
│   ├── config/          # Configuration (config.php, services.php, routes.php)
│   ├── controllers/     # Contrôleurs (Auth, PasswordReset, EmailVerification, Customer, Order, Article, Category, Profile, Dashboard, Admin)
│   ├── middlewares/     # Middlewares (Auth, Role, Verified)
│   ├── models/          # Modèles (Model, User, PasswordReset, EmailVerification, Customer, Order, Article, Category, Trash, AuditLog, Expense)
│   ├── utils/           # Helpers (CsrfHelper, FlashHelper, NavigationHelper)
│   └── views/           # Vues (auth, customers, orders, articles, categories, profile, dashboard)
│
├── database/            # Scripts SQL (schema.sql, seed.sql)
├── storage/logs/        # E-mails simulés (ignorés par Git)
├── public/              # Racine web (index.php)
├── maquettes/           # Documentation des maquettes
├── init_db.php          # Script d'initialisation de la base de données
├── database.sqlite      # Base de données SQLite (créée par init_db.php)
└── README.md            # Ce fichier
```

## Utilisateurs de test

Le script `seed.sql` crée les utilisateurs suivants :
- **admin@quincaillerie.com** / password (Administrateur)
- **manager@quincaillerie.com** / password (Gestionnaire)
- **vendeur@quincaillerie.com** / password (Vendeur, adresse non vérifiée)

## Nettoyage

Pour supprimer la base de données et la configuration :
```bash
rm database.sqlite
rm app/config/config.php
```

## Auteurs

- **andry-stack (ETU 4371)** : Phase 1, 2, 3 (clients), 4 (commandes, tableau de bord), 5 (anti double envoi, mot de passe oublié), 6 (maquettes liste/détail/tableau de bord, test installation)
- **Ranton1704 (ETU 4242)** : Phase 2 (middlewares), 4 (articles, catégories, tri/recherche/filtres), 5 (profil, AuditLog, expenses), 6 (maquettes formulaire/connexion/profil, README)
