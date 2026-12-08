# Test d'installation depuis zéro

**Auteur :** andry-stack (ETU 4371)  
**Date :** 07/12/2026

## Pré-requis
- PHP 8.0 ou supérieur
- Composer
- SQLite3 (extension PHP)
- Git

## Procédure d'installation

### 1. Cloner le dépôt
```bash
git clone <url-du-depot>
cd FlightPhp
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Configurer l'application
```bash
cp app/config/config_sample.php app/config/config.php
```

Éditer `app/config/config.php` si nécessaire (chemin SQLite, etc.)

### 4. Initialiser la base de données
```bash
php init_db.php
```

Cela crée le fichier `database.sqlite` à la racine du projet avec les tables et données de test.

### 5. Lancer le serveur de développement
```bash
composer start
```

Ou manuellement :
```bash
php -S localhost:8080 -t public
```

### 6. Tester l'application

#### Test 1 : Page d'accueil
- URL : http://localhost:8080/
- Attendu : Page "Welcome to the FlightPHP Skeleton Example!"

#### Test 2 : Inscription
- URL : http://localhost:8080/register
- Remplir le formulaire avec des données valides
- Attendu : Redirection vers /login avec message de succès

#### Test 3 : Connexion
- URL : http://localhost:8080/login
- Se connecter avec les identifiants créés
- Attendu : Redirection vers l'accueil

#### Test 4 : Liste des clients
- URL : http://localhost:8080/customers
- Attendu : Liste des clients de la base de test avec pagination

#### Test 5 : Détail d'un client
- Cliquer sur un client
- Attendu : Fiche client avec informations et commandes

#### Test 6 : Tableau de bord
- URL : http://localhost:8080/dashboard
- Attendu : Statistiques de ventes, graphiques, stock bas

#### Test 7 : Création d'une commande
- URL : http://localhost:8080/orders/create
- Sélectionner un client et des articles
- Attendu : Redirection vers le détail de la commande

#### Test 8 : Mot de passe oublié
- URL : http://localhost:8080/forgot-password
- Entrer un email existant
- Attendu : Lien de réinitialisation affiché (en développement)

## Vérification de la base de données
```bash
sqlite3 database.sqlite
.tables
.quit
```

Tables attendues :
- users
- categories
- articles
- clients
- commandes
- lignes_commande
- depenses
- journal_actions

## Nettoyage après test
```bash
rm database.sqlite
rm app/config/config.php
```

## Résultats du test

| Test | Statut | Notes |
|------|--------|-------|
| Installation des dépendances | | |
| Configuration | | |
| Initialisation BDD | | |
| Page d'accueil | | |
| Inscription | | |
| Connexion | | |
| Liste clients | | |
| Détail client | | |
| Tableau de bord | | |
| Création commande | | |
| Mot de passe oublié | | |

## Problèmes rencontrés
- [Aucun problème rencontré]

## Conclusion
- [ ] Installation réussie
- [ ] Échec (voir problèmes ci-dessus)
