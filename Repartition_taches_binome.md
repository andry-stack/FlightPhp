# Répartition des tâches du binôme : Gestion Budget

**A = Ranton1704 (ETU 4242)** · **B = andry-stack (ETU 4371)**

Entités adaptées au budget : Customer devient **Compte**, Order devient **Dépense**, OrderLine devient **LigneDépense**.

---

## Phase 1 : Base technique

Flight est déjà initialisé et la configuration SQLite est faite.

| Tâche de code | Qui |
|---|---|
| Ajouter `*.sqlite` et les fichiers temporaires au `.gitignore`, retirer `composer.lock` de l'ignore | B |
| `database/schema.sql` (User, Category, Account, Expense, ExpenseLine) avec clés et contraintes | A |
| `database/seed.sql` (données de démonstration) | A |
| Script `init_db.php` qui lit `schema.sql` et `seed.sql` et crée `database.sqlite` | A |
| Connexion PDO avec `PRAGMA foreign_keys = ON` et classe de base pour les modèles | A |
| Layout commun (`views/layout.php`, header, menu selon le rôle, footer) | B |
| CSS de base (grille, couleurs, boutons, tableaux) | B |
| Helper de messages flash (succès et erreur) | B |
| Page 404 avec `Flight::map('notFound')` | B |

## Phase 2 : Authentification et rôles

| Tâche de code | Qui |
|---|---|
| `UserModel`, inscription avec `password_hash` et formulaire | A |
| Connexion avec `password_verify`, session et déconnexion | A |
| Middleware d'authentification (pages réservées aux connectés) | B |
| Middleware de rôle sur chaque route (visiteur, utilisateur, gestionnaire, admin) | B |
| Contrôle de propriété (un utilisateur ne voit que ses données) et test en changeant l'id dans l'URL | B |

## Phase 3 : Première entité de bout en bout (Comptes)

| Tâche de code | Qui |
|---|---|
| `AccountModel` et requête de liste avec `LIMIT` / `OFFSET` | A |
| Liste avec pagination, vue détail et 404 si l'identifiant n'existe pas | A |
| Formulaire de création avec validation côté serveur et conservation de la saisie | B |
| Modification (formulaire prérempli) | B |
| Suppression avec confirmation | B |

## Phase 4 : Niveau 2

| Tâche de code | Qui |
|---|---|
| CRUD Dépenses et lignes de dépense (modèle, contrôleur, vues, transaction PDO) | A |
| CRUD Catégories | B |
| Tri par colonne, recherche et filtres sur les listes | B |
| Tableau de bord (total du mois, répartition par catégorie, graphique) | A |
| Profil et changement de mot de passe (avec vérification de l'ancien) | B |

## Phase 5 : Finitions et niveau 3

| Tâche de code | Qui |
|---|---|
| Anti double envoi (jeton CSRF et désactivation du bouton) | A |
| État « liste vide » sur toutes les listes | B |
| Indicateur de chargement ou retour après action | A |
| Mot de passe oublié par e-mail (niveau 3) | A |
| Journal des actions `AuditLog` (niveau 3) | B |

---

## Règles pour des commits équitables

- Une branche par tâche (`feat/liste-comptes`) : **l'autre membre relit et fusionne**.
- Petits commits préfixés : `feat:`, `fix:`, `docs:`, `style:`, `chore:`.
- En travail à deux sur un poste, un seul commite avec `Co-authored-by: andry-stack <email>` dans le message.
- Vérifier l'équilibre à chaque séance : `git shortlog -sn`. Échanger une tâche si l'écart dépasse 20 %.
- Chacun vérifie que `git config user.email` correspond à l'e-mail de son compte GitHub.
- Après chaque `git pull` qui modifie `composer.json` ou `composer.lock` : `composer install`.
