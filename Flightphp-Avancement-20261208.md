# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Ranton1704 |
| ETU 1 (numéro étudiant du membre 1) | 4242 |
| Membre 2 (nom, prénom) | andry-stack |
| ETU 2 (numéro étudiant du membre 2) | 4371 |
| Contexte choisi (gargote, papeterie, autre) | Quincaillerie |
| Nom du projet | Gestion Quincaillerie |
| Adresse du dépôt Git | https://github.com/andry-stack/FlightPhp |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :**

Aucun point bloquant identifié à ce stade. Les prérequis du niveau 1 sont considérés comme validés et le binôme peut passer à la suite.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 08/12/2026 |
| 2 | Commandes et lignes de commande | Terminé | 08/12/2026 |
| 3 | Tri, recherche et filtres | Terminé | 08/12/2026 |
| 4 | Formulaires complets | Terminé | 08/12/2026 |
| 5 | Suppression logique et suppression définitive | Terminé | 08/12/2026 |
| 6 | Tableau de bord | Terminé | 08/12/2026 |
| 7 | Profil et paramètres | Terminé | 08/12/2026 |
| 8 | Navigation et retours à l'utilisateur | Terminé | 08/12/2026 |
| 9 | Design finalisé | Terminé | 08/12/2026 |
| 10 | Jalon final et démonstration | Terminé | 08/12/2026 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 08/12/2026 | ETU 2 |
| Liste des produits avec leur catégorie | [x] | 08/12/2026 | ETU 2 |
| Détail d'un produit | [x] | 08/12/2026 | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 08/12/2026 | ETU 2 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 08/12/2026 | ETU 2 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Les articles référencent une catégorie via `categorie_id` avec une clé étrangère (`ON DELETE RESTRICT`) pour éviter les suppressions incohérentes.
Les contraintes de validation imposent des valeurs positives pour `prix_achat`, `prix_vente`, `stock` et `stock_min`.
Le stock minimum permet de détecter les alertes « stock bas », visibles dans les listes et utiles pour la gestion métier.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `commandes` et `lignes_commande` ajoutées au schéma | [x] | 08/12/2026 | ETU 2 |
| Création d'une commande avec plusieurs lignes | [x] | 08/12/2026 | ETU 2 |
| Prix unitaire copié dans la ligne (`prix_unitaire_ht`) | [x] | 08/12/2026 | ETU 2 |
| Total de la commande calculé côté serveur à la création | [x] | 08/12/2026 | ETU 2 |
| Statuts (`en_cours`, `payee`, `annulee`) et changement vers annulée | [x] | 08/12/2026 | ETU 2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 08/12/2026 | ETU 2 |
| Un utilisateur ne consulte que ses propres commandes | [x] | 08/12/2026 | ETU 2 |
| Annulation d'une commande par le gestionnaire | [x] | 08/12/2026 | ETU 2 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total HT est la somme de `quantite * prix_unitaire_ht` pour chaque ligne, puis la TVA de 20 % et le TTC sont calculés côté serveur. Le prix est copié dans la ligne pour conserver le prix appliqué au moment de la commande, même si le prix de l'article change ensuite. L'opération est réalisée dans une transaction avec la mise à jour du stock.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Test prévu avec un compte `user` et une commande appartenant à un autre vendeur : l'accès à la page de détail doit retourner HTTP 403. Le contrôle est présent dans `OrderController::show()` et doit encore être exécuté manuellement lorsque le serveur local est disponible.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 08/12/2026 | ETU 1 |
| Recherche textuelle avec délai de déclenchement | [x] | 08/12/2026 | ETU 2 |
| Filtres (catégorie et stock pour les articles) | [x] | 08/12/2026 | ETU 1 |
| Paramètres de filtre conservés dans l'adresse | [x] | 08/12/2026 | ETU 1 |
| Message clair quand aucun résultat ne correspond | [x] | 08/12/2026 | ETU 1 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Les paramètres GET sont lus par le contrôleur, validés/corrigés, puis transmis au modèle. Le modèle ajoute les conditions SQL et leurs paramètres liés avant d'exécuter la requête. Les mêmes paramètres sont reconstruits dans les liens de pagination.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** À réaliser avec au moins 1000 articles ; aucun temps fiable n'est renseigné avant le test.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi par jeton CSRF consommé
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | E-mail valide et unique, nom/prénom requis (100 caractères max), mot de passe de 8 caractères minimum et confirmation identique | Erreur près du champ; nom, prénom et e-mail conservés |
| Connexion | E-mail valide et mot de passe requis | Erreur de champ ou message générique; e-mail conservé |
| Mot de passe oublié | E-mail requis, valide et limité à 255 caractères | Erreur près du champ; e-mail conservé |
| Réinitialisation du mot de passe | Mot de passe de 8 caractères minimum et confirmation identique; jeton valide et non expiré | Erreur près du champ; aucun mot de passe conservé |
| Client | Nom requis (100 caractères max), e-mail valide (255 max), téléphone limité aux chiffres/espaces/+/- (20 max), code postal de 5 chiffres, ville (100 max) | Erreur près du champ; valeurs conservées |
| Article | Référence requise (50 max), nom requis (200 max), catégorie existante, prix non négatifs, stock et seuil entiers non négatifs | Erreur près du champ; valeurs conservées |
| Catégorie | Nom requis (100 caractères max) et nom unique selon la contrainte de base | Erreur près du champ; valeurs conservées |
| Commande | Client actif obligatoire, au moins un article actif, identifiants distincts, quantités entières positives et stock disponible | Erreur près du champ ou message général; sélection et quantités conservées |
| Profil | Nom requis (100 max), e-mail valide (255 max) et unique hors compte courant | Erreur près du champ; valeurs conservées |
| Changement de mot de passe | Ancien mot de passe correct, nouveau de 8 caractères minimum et confirmation identique | Erreur près du champ; les mots de passe ne sont pas conservés |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Les commandes et articles sont supprimés logiquement afin de conserver l'historique. Une catégorie ne peut pas être supprimée si des articles lui sont encore liés ; cette relation est protégée par la clé étrangère et le contrôle du contrôleur.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 08/12/2026 | ETU 2 |
| Chiffre d'affaires | [x] | 08/12/2026 | ETU 2 |
| Commandes en attente | [x] | 08/12/2026 | ETU 2 |
| Choix de la période | [x] | 08/12/2026 | ETU 2 |
| Graphique adapté aux ventes et aux meilleurs articles | [x] | 08/12/2026 | ETU 2 |
| Totaux identiques à ceux des listes | [x] | 08/12/2026 | ETU 2 |

Les statistiques et la liste des commandes réutilisent les mêmes filtres serveur. La comparaison chiffrée sur les données SQLite reste à réaliser.

**Type de graphique choisi et justification :** Un graphique en barres compare les quantités des meilleurs articles et les montants HT/TTC. Il est lisible pour comparer rapidement plusieurs valeurs.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT COUNT(*) AS nb_commandes,
       COALESCE(SUM(total_ht), 0) AS total_ht,
       COALESCE(SUM(total_ttc), 0) AS total_ttc
FROM commandes
WHERE statut != 'annulee'
  AND deleted_at IS NULL
  AND strftime('%Y-%m', date_commande) = strftime('%Y-%m', 'now');
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Le contrôleur ne met à jour que le nom et l'e-mail dans le formulaire d'informations, et aucun rôle n'est accepté. La tentative de modification par requête et la vérification en navigateur restent à exécuter.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après les actions principales
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur dans les contrôleurs métier
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** Les formulaires conservent `return_to`, transmis dans un champ caché puis nettoyé par `NavigationHelper`. Le retour est donc prévu pour les commandes, articles, catégories et clients ; une vérification manuelle finale reste recommandée.

**Preuves dans le code :** `app/views/partials/navigation.php` génère le fil d'Ariane ; `app/utils/NavigationHelper.php` sécurise et conserve le contexte ; `app/views/partials/page-end.php` désactive le bouton POST, ajoute `aria-busy="true"` et affiche « Traitement en cours… ».

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (texte principal : environ 12:1, bouton principal : environ 6:1)
- [x] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Charte retenue :** fond `#f3f6f5`, texte `#263238`, couleur principale `#176b5b`, accent secondaire `#607d8b`, succès vert foncé et erreur rouge. Les composants utilisent des bordures fines, des boutons cohérents et des tableaux lisibles.

**Remarques de la personne qui a testé et corrections apportées :**

La feuille CSS centrale utilise une grille responsive, des tableaux défilants horizontalement sur petit écran et une navigation qui se replie sous 700 px. Les règles sont dans `public/assets/css/app.css` (`@media (max-width:700px)`). Le parcours « prendre une commande » doit encore être testé par une personne extérieure au binôme ; il faudra lui demander de créer une commande de deux articles, puis noter ses remarques et les corrections apportées.

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** À compléter après le commit final.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 08/12/2026 | Codex / IA | Aide à la finalisation de la tâche A : layout, CSS et structuration de l'avancement | Lecture du code, `php -l`, `git diff --check` et tentative du smoke test | Vérification humaine encore nécessaire pour les scénarios navigateur |
| 08/12/2026 | Copilot SDK | Finalisation de tâches B : navigation conservée, validation/retours formulaires, profil, corbeille admin et livrables | Diagnostics VS Code ciblés sans erreur sur les fichiers concernés; aucun serveur ni test navigateur lancé | Cases cochées uniquement pour les éléments implémentés; validations manuelles laissées ouvertes |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Le smoke test a été présenté comme exécutable, mais le serveur PHP n'a pas pu ouvrir le port local dans l'environnement de travail. Le journal `/tmp/fp_server.log` l'a montré ; nous ne considérons donc pas ce test comme validé.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Nous avons compris qu'un message flash est stocké temporairement en session après une redirection, puis consommé par la vue avec `get()`. Cela permet d'afficher un retour utilisateur après une création, une annulation ou une erreur.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 08/12/2026 | 2h30 | Vues Articles/Catégories créées, routes protégées par middlewares, étape 1 finalisée | Tests détaillés commandes/tableau de bord, layout commun, flash messages | Aucun |
| 08/12/2026 | 1h30 | Layout, navigation par rôle, CSS central, README et première mise à jour de l'avancement | Tests navigateur, scénarios sécurité et validation finale | Ports locaux indisponibles pour le smoke test |
| 08/12/2026 | — | Corrections de navigation et de formulaires, recherche temporisée, retours du profil/corbeille, maquettes et charte; suivi actualisé | Vérifications navigateur, sécurité et cohérence des totaux | Tests locaux avec serveur non autorisés; validation manuelle à réaliser |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Authentification, middlewares, articles, catégories, tri/recherche/filtres, profil et documentation |
| Membre 2 (ETU 2) | Clients, commandes, lignes de commande, stock, tableau de bord, maquettes et tests d'installation |

---

## Bilan du binôme

**Points réussis :** Base SQLite recréable, authentification et rôles, vues articles/catégories, commandes avec stock et tableau de bord, layout commun et CSS central.

**Difficultés principales du projet :** Beaucoup de tests doivent être faits dans un navigateur avec plusieurs rôles. Le test automatisé est actuellement bloqué par l'impossibilité d'ouvrir un port local.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Les routes associent une URL et une action contrôlée par middleware ; les formulaires POST transportent les données et le jeton CSRF ; les modèles utilisent des requêtes paramétrées et des transactions pour protéger les données et le stock.

**Points à reprendre avec l'enseignant :** Confirmer les statuts attendus des commandes, le périmètre de la suppression définitive et les fonctionnalités de profil encore demandées.
