# Répartition des tâches du binôme : Gestion Quincaillerie

**A = andry-stack (ETU 4371)** · **B = Ranton1704 (ETU 4242)**

Entités : `users`, `categories`, `customers` (clients), `products` (articles avec stock), `orders` (commandes), `order_lines` (lignes de commande). Entité optionnelle : `expenses` (dépenses du commerce).

---

## Phase 1 : Base technique

Flight est déjà initialisé et la configuration SQLite est faite.

| Tâche de code | Qui |
|---|---|
| Ajouter `*.sqlite` et les fichiers temporaires au `.gitignore`, retirer `composer.lock` de l'ignore | B |
| `database/schema.sql` (users, categories, customers, products, orders, order_lines) avec clés et contraintes | A |
| `database/seed.sql` (un utilisateur par rôle, catégories, articles, clients, quelques commandes) | A |
| Script `init_db.php` qui lit `schema.sql` et `seed.sql` et crée `database.sqlite` | A |
| Connexion PDO avec `PRAGMA foreign_keys = ON` et classe de base pour les modèles | A |
| Layout commun (`views/layout.php`, header, menu selon le rôle, footer) | B |
| CSS de base (grille, couleurs, boutons, tableaux) | B |
| Helper de messages flash (succès et erreur) | B |
| Page d'accueil publique et page 404 avec `Flight::map('notFound')` | B |

## Phase 2 : Authentification et rôles

| Tâche de code | Qui |
|---|---|
| `UserModel`, inscription avec `password_hash` (rôle `user` par défaut) et formulaire | A |
| Connexion avec `password_verify`, session et déconnexion | A |
| Middleware d'authentification (page protégée : redirection vers la connexion) | B |
| Middleware de rôle sur chaque route (utilisateur, gestionnaire, admin) | B |
| Contrôle de propriété (un vendeur ne voit que ses commandes) et test avec l'id dans l'URL | B |

## Phase 3 : Première entité de bout en bout (Clients)

| Tâche de code | Qui |
|---|---|
| `CustomerModel` et requête de liste avec `LIMIT` / `OFFSET` | A |
| Liste avec pagination, vue détail et 404 si l'identifiant n'existe pas | A |
| Formulaire de création avec validation côté serveur et conservation de la saisie | B |
| Modification (formulaire prérempli) | B |
| Suppression avec confirmation (suppression logique) | B |

## Phase 4 : Niveau 2

| Tâche de code | Qui |
|---|---|
| CRUD Commandes et lignes de commande (transaction PDO, baisse du stock, total calculé côté serveur) | A |
| CRUD Articles et Catégories | B |
| Tri par colonne, recherche et filtres sur les listes | B |
| Tableau de bord (ventes du jour et du mois, articles les plus vendus, stock bas, graphique) | A |
| Profil et changement de mot de passe (avec vérification de l'ancien) | B |

## Phase 5 : Finitions et niveau 3

| Tâche de code | Qui |
|---|---|
| Anti double envoi (jeton CSRF et désactivation du bouton) | A |
| État « liste vide » sur toutes les listes | B |
| Indicateur de chargement ou retour après action | A |
| Mot de passe oublié par e-mail (niveau 3) | A |
| Journal des actions `AuditLog` et corbeille (niveau 3) | B |
| Entité optionnelle `expenses` (dépenses du commerce, réservée au gestionnaire) | B |

## Phase 6 : Livrables

| Tâche | Qui |
|---|---|
| Maquettes : liste, détail, tableau de bord | A |
| Maquettes : formulaire, connexion, profil | B |
| README (installation, lancement, `composer install`, copie de `config_sample.php`) | B |
| Test d'installation depuis zéro sur une machine propre | A |

---

## Règles pour des commits équitables

- Une branche par tâche (`feat/liste-clients`) : **l'autre membre relit et fusionne**.
- Petits commits préfixés : `feat:`, `fix:`, `docs:`, `style:`, `chore:`.
- En travail à deux sur un poste, un seul commite avec `Co-authored-by: andry-stack <email>` dans le message.
- Vérifier l'équilibre à chaque séance : `git shortlog -sn`. Échanger une tâche si l'écart dépasse 20 %.
- Chacun vérifie que `git config user.email` correspond à l'e-mail de son compte GitHub.
- Après chaque `git pull` qui modifie `composer.json` ou `composer.lock` : `composer install`.
