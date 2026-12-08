# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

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

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 |
| 2 | Environnement installé | Terminé | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12/2026 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/2026 |
| 6 | Première entité de bout en bout (clients) | Terminé | 07/12/2026 |
| 7 | Authentification et rôles | Terminé | 07/12/2026 |
| 8 | Maquettes et retours visuels | Terminé | 07/12/2026 |
| 9 | Jalon de fin de séance | Terminé | 07/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Choisit et parametre ensemble

**Difficultés rencontrées :** Aucun

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8)
- [x] Composer installé (version : 2)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Aucun

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête HTTP au serveur PHP qui exécute `public/index.php`. Ce fichier charge le bootstrap qui configure Flight et enregistre les routes. Flight trouve la route correspondante à l'URL demandée et exécute la fonction associée, puis renvoie la réponse HTML au navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

**Siennes** = seulement ses propres commandes (contrôle de propriété côté serveur).

| Action | Visiteur | Utilisateur (vendeur) | Gestionnaire (propriétaire) | Administrateur |
|---|---|---|---|---|
| Voir la page d'accueil et la présentation (page publique) | Oui | Oui | Oui | Oui |
| Voir les pages de connexion et d'inscription | Oui | Non (redirigé vers son espace) | Non (redirigé) | Non (redirigé) |
| S'inscrire (rôle `user` par défaut) | Oui | Non | Non | Non |
| Se connecter | Oui | Non | Non | Non |
| Se déconnecter | Non | Oui | Oui | Oui |
| Réinitialiser son mot de passe (niveau 3) | Oui | Oui | Oui | Oui |
| Voir la liste et la fiche d'un client | Non | Oui | Oui | Non |
| Créer ou modifier un client | Non | Oui | Oui | Non |
| Supprimer un client (avec confirmation) | Non | Non | Oui | Non |
| Voir la liste et la fiche d'un article (prix de vente, stock) | Non | Oui | Oui | Non |
| Voir le prix d'achat et la marge | Non | Non | Oui | Non |
| Créer, modifier ou supprimer un article | Non | Non | Oui | Non |
| Créer, modifier ou supprimer une catégorie | Non | Non | Oui | Non |
| Voir la liste et le détail des commandes | Non | Siennes | Oui (toutes) | Non |
| Créer une commande et ses lignes | Non | Oui | Oui | Non |
| Modifier une commande | Non | Siennes | Oui | Non |
| Supprimer ou annuler une commande (avec confirmation) | Non | Non | Oui | Non |
| Trier, rechercher et filtrer les listes | Non | Oui | Oui | Non |
| Voir le tableau de bord | Non | Siennes (ses ventes) | Oui (global) | Non |
| Gérer les dépenses du commerce (entité optionnelle) | Non | Non | Oui | Non |
| Modifier son profil | Non | Oui | Oui | Oui |
| Changer son mot de passe (ancien mot de passe demandé) | Non | Oui | Oui | Oui |
| Gérer les comptes utilisateurs (créer, désactiver, supprimer) | Non | Non | Non | Oui |
| Changer le rôle d'un utilisateur | Non | Non | Non | Oui |
| Consulter la corbeille et la restaurer (niveau 3) | Non | Non | Oui | Non |
| Consulter le journal des actions (niveau 3) | Non | Non | Oui | Oui |

---

**Pistes de recherche traitées :**
  
### A. Fonctionnalités
 
| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? | On ne stocke jamais le mot de passe en clair, ni chiffré : on stocke un hash lent, avec un sel unique par mot de passe. L'OWASP classe Argon2id en premier choix (au minimum 19 Mio de mémoire, 2 itérations, parallélisme 1) et réserve bcrypt aux systèmes anciens (coût d'au moins 10, mot de passe limité à 72 octets). Les hash rapides comme SHA-256 ne conviennent pas, car ils permettent à un attaquant d'essayer énormément de mots de passe par seconde. En PHP, on utilisera `password_hash()` et `password_verify()` (à confirmer sur php.net). | OWASP, Password Storage Cheat Sheet : https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html |
| Session ou jeton : quelle différence ? | Avec une session, l'état est gardé sur le serveur et le navigateur ne conserve qu'un identifiant opaque dans un cookie. On peut donc l'invalider tout de suite (déconnexion, compte suspendu). Avec un jeton JWT, les informations sont dans le jeton signé : n'importe quel serveur peut le vérifier sans stockage, mais on ne peut pas le révoquer avant son expiration sans mécanisme en plus. L'OWASP conseille la session classique quand l'application n'a pas besoin d'être entièrement sans état. Notre choix : session PHP, avec un cookie HttpOnly, SameSite et un identifiant régénéré à la connexion. | OWASP, JSON Web Token Cheat Sheet : https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet ; DEV Community, Session-Based vs JWT : https://dev.to/menga_wanji/session-based-vs-jwt-authentication-a-practical-guide-5di9 |
| Authentification et autorisation : quelle différence ? Où vérifier les droits ? | L'authentification vérifie qui est la personne (mot de passe), l'autorisation vérifie ce que cette personne a le droit de faire. Être connecté ne suffit donc pas : un utilisateur authentifié n'a pas accès à tout. Les droits se vérifient côté serveur, à chaque requête, avec un refus par défaut et le principe du moindre privilège. Masquer un bouton dans l'interface ne protège rien, car l'adresse peut être tapée à la main. Dans Flight, un middleware de rôle sera appliqué sur chaque route. | OWASP, Authorization Cheat Sheet : https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html |
| Que désigne une route ? Comment traiter une adresse inexistante ? | Une route associe un motif d'adresse (et une méthode HTTP) à une fonction ou à une méthode de contrôleur. Avec Flight, la première route qui correspond à la requête est exécutée, dans l'ordre où elles sont déclarées. Si aucune route ne correspond, Flight appelle `notFound`, qui renvoie par défaut une réponse 404 très simple. On la remplace avec `Flight::map('notFound', ...)` pour afficher notre page 404 avec le statut 404 et un lien de retour. | Documentation Flight, Routing : https://docs.flightphp.com/de/v3/learn/routing (la même page existe dans d'autres langues) |
| Pagination côté client ou côté serveur ? Comment trier et filtrer sans tout charger ? | Côté serveur, seule la page demandée est lue en base : c'est le bon choix pour beaucoup de lignes, avec un affichage initial rapide. Côté client, tout est téléchargé puis découpé, ce qui ne convient qu'aux petits jeux de données. On pagine avec `LIMIT` et `OFFSET`, et le tri (`ORDER BY`) et les filtres (`WHERE`) se font dans la requête SQL, avec des requêtes préparées. L'offset ralentit sur de très grandes tables : on peut alors passer à une pagination par curseur (`WHERE id > dernier_id`). Notre choix : côté serveur. | DZone, Pagination: Server Side or Client Side? : https://dzone.com/articles/pagination-server-side-or-clie ; GitLab, Pagination guidelines : https://docs.gitlab.com/development/database/pagination_guidelines/ |
| En quoi consiste le problème N+1 ? Comment réagir à un identifiant inexistant ? | Le problème N+1 apparaît quand on lance une requête pour obtenir la liste, puis une requête de plus pour chaque ligne afin de charger la donnée liée. Une page de 20 commandes qui affiche le nom du client sur chaque ligne peut ainsi faire 21 requêtes. On le corrige avec un `JOIN` ou en chargeant les lignes liées d'un coup avec `WHERE id IN (...)`. Pour un identifiant qui n'existe pas, la requête ne renvoie rien : on affiche alors la page 404 plutôt qu'une page vide ou une erreur PHP. | Database Star, The N+1 Query Problem : https://www.databasestar.com/n-plus-1-query-problem/ ; DEV Community, N+1 : https://dev.to/topurrra/what-nobody-tells-you-about-the-n1-query-problem-a6c |
| Où valider les données ? | La validation se fait toujours côté serveur, car celle du navigateur peut être contournée. Elle ne sert alors que de confort pour un retour immédiat. On vérifie le type, la longueur, le format et les valeurs permises (prix et quantité positifs, stock suffisant, client existant, référence d'article unique). La validation ne remplace pas les requêtes préparées contre l'injection SQL ni l'échappement des sorties contre le XSS. En cas d'erreur, on réaffiche le formulaire avec la saisie conservée. | OWASP, Input Validation Cheat Sheet : https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html |
| Comment éviter le double envoi ? | Trois protections se combinent. D'abord, on désactive le bouton dès l'envoi. Ensuite, on applique le motif Post/Redirect/Get : après le traitement du POST, le serveur redirige vers une page GET, donc rafraîchir la page ne renvoie pas le formulaire. Enfin, le serveur déduplique, par exemple avec un jeton unique placé dans un champ caché, car la désactivation du bouton seule ne suffit pas toujours. | Splitforms, Prevent Duplicate Form Submissions : https://splitforms.com/blog/prevent-duplicate-form-submissions ; Flavio Copes, Prevent duplicate submissions : https://flaviocopes.com/courses/htmx/prevent-duplicate-submissions/ |
| Suppression logique ou définitive ? | La suppression logique marque la ligne (colonne `deleted_at`) au lieu de l'effacer : on peut restaurer, garder l'historique et auditer. Les inconvénients : il faut filtrer les lignes supprimées dans toutes les requêtes, la table grossit, et une demande d'effacement de données personnelles exige une vraie suppression. La suppression définitive est plus simple mais irréversible. Notre choix : logique pour les clients, les articles et les commandes (historique des ventes et des comptes), définitive pour les données sans valeur de reprise. | DEV Community, Soft Delete vs Hard Delete : https://dev.to/akarshan/the-delete-button-dilemma-when-to-soft-delete-vs-hard-delete-3a0i ; thoughtbot, The hard truth about soft deletion : https://thoughtbot.com/blog/the-hard-truth-about-soft-deletion |
| Que devient une donnée liée à la suppression ? | Cela dépend de l'action choisie sur la clé étrangère : `RESTRICT` ou `NO ACTION` empêchent de supprimer le parent tant qu'il a des enfants, `CASCADE` supprime aussi les enfants, `SET NULL` vide la référence. Piège SQLite : les clés étrangères ne sont pas vérifiées par défaut, il faut exécuter `PRAGMA foreign_keys = ON;` à chaque connexion PDO, hors transaction. Notre choix : `CASCADE` de Commande vers Ligne de commande, `RESTRICT` pour une catégorie qui contient des articles et pour un client ou un article déjà utilisé dans une commande. | SQLite, Foreign Key Support : https://www.sqlite.org/foreignkeys.html ; Forum SQLite, PRAGMA foreign_keys sans effet : https://www.sqlite.org/forum/forumpost/85438b9851?t=h |
| Quels indicateurs pour ce métier ? | Choix du binôme, à justifier à l'oral : chiffre d'affaires du jour et du mois, nombre de commandes, articles les plus vendus, articles en rupture ou sous le seuil de stock, et total dû par les clients à crédit. Chaque chiffre affiche sa période et vient des mêmes requêtes que les listes de commandes, pour que les totaux soient identiques. On évite de multiplier les indicateurs et les calculs lourds à chaque ouverture. | Support de cours, Besoins_fondamentaux_application.md (besoin 8, pièges du tableau de bord). NetSuite, *Retail KPIs & Metrics to Track* : https://www.netsuite.com/portal/resource/articles/financial-management/retail-kpis.shtml (indicateurs de ventes et de stock, dont les commerces de bricolage). |
| Quel graphique pour quelle donnée ? | Le diagramme en barres compare des catégories, la ligne montre une évolution dans le temps, et le camembert ne convient que pour montrer des parts d'un tout, avec peu de catégories (cinq ou six au plus). Pour nous : barres pour les ventes par catégorie ou les articles les plus vendus, ligne pour les ventes par jour ou par mois. Si on hésite entre barres et camembert, les barres sont le choix par défaut. | Atlassian, How to choose the right data visualization : https://www.atlassian.com/data/charts/how-to-choose-data-visualization ; ThoughtSpot, Chart guide : https://www.thoughtspot.com/data-trends/data-visualization/data-chart-guide ; Gouvernement du Yukon, chart types : https://guide.yukon.ca/fr/node/492 |
| Quelles modifications demandent une vérification supplémentaire ? | Le changement de mot de passe et d'adresse e-mail, ainsi que les actions critiques, doivent redemander le mot de passe actuel. Cela protège quand quelqu'un a volé une session ou laissé un poste ouvert, ou en cas d'attaque CSRF/XSS. Pour le mot de passe : session active, mot de passe actuel, nouveau mot de passe et confirmation. Le rôle, lui, ne se modifie jamais depuis le profil. | OWASP, Authentication Cheat Sheet : https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html |
| Quels états prévoir pour chaque écran ? | Pour un écran de données : chargement, liste vide (avec un message et un bouton d'action), erreur (avec une façon de réessayer) et succès après une action. Pour chaque composant interactif (bouton, champ), on dessine : par défaut, survol, focus clavier, actif, désactivé, chargement et erreur. Cette liste est notre synthèse de ces sources et de l'étape 8. | Texas DIR, Interaction States : https://dir.texas.gov/txds/accessibility/interaction-states/ ; Adobe XD, Designing button states : https://xd.adobe.com/ideas/process/ui-design/designing-interactive-buttons-states |
| Comment présenter une erreur sans détail technique ? | Le message doit être en langage simple, décrire le problème précisément, proposer une solution et ne pas accuser l'utilisateur. Il s'affiche près du champ concerné, avec autre chose que la couleur seule pour le signaler. Les détails techniques (exception, requête SQL) vont dans un journal côté serveur et ne sont jamais affichés. | Nielsen Norman Group, Error-Message Guidelines : https://www.nngroup.com/articles/error-message-guidelines/ |
 
### B. Design d'interface
 
| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Que désigne un persona ? | Un persona est un personnage fictif, construit à partir de recherches sur de vrais utilisateurs, qui représente un groupe d'utilisateurs avec un nom, un contexte, des objectifs et des attentes. Il aide l'équipe à décider des fonctions à prévoir. Pour nous : un vendeur au comptoir, pressé, qui enregistre plusieurs articles par client (persona « Utilisateur »), et le propriétaire qui consulte les ventes et les stocks le soir (persona « Gestionnaire »). | Nielsen Norman Group, Personas Make Users Memorable : https://nngroup.com/articles/persona |
| Que désigne un parcours utilisateur ? | C'est un schéma des étapes que suit une personne pour atteindre un objectif, souvent rattaché à un persona. Il montre les actions et les moments de friction. Notre parcours principal : se connecter, créer un client, enregistrer une vente de plusieurs articles, filtrer la liste des commandes, consulter le tableau de bord. | Yale, User Journey Maps : https://usability.yale.edu/understanding-your-user/user-journey-maps ; Smaply, What are user personas : https://www.smaply.com/blog/what-are-user-personas |
| Comment organiser un menu ? Que montre un tri par cartes ? | On organise le menu d'après la façon dont les utilisateurs regroupent les fonctions, et le menu change selon le rôle. Le tri par cartes demande à des participants de regrouper des cartes étiquetées en catégories : il révèle leur modèle mental et guide la structure du menu. Un tri ouvert laisse les participants créer leurs groupes, et le test d'arborescence sert ensuite à valider une structure existante. Le NN/g recommande au moins 15 participants par groupe d'utilisateurs, ce qui dépasse notre moyen : nous ferons un petit tri avec quelques proches et nous le signalons comme limite. | Nielsen Norman Group, Card Sorting : https://www.nngroup.com/articles/card-sorting-definition/ ; Nielsen Norman Group, How Many Test Users : https://www.nngroup.com/alertbox/number-of-test-users.html |
| Que contient une charte graphique ? | Elle fixe l'identité visuelle : couleurs, polices et tailles de texte, variantes du logo et type d'images à utiliser. Notre charte contient le nom et le logo simple de l'application, une palette (couleur principale, secondaire, succès, erreur, neutres), une ou deux polices, et le ton des messages. | HubSpot, What's a Design System : https://blog.hubspot.com/website/design-system |
| Grille, échelle d'espacement, hiérarchie typographique : quelles pratiques courantes ? | Beaucoup de systèmes de design (Material Design, IBM Carbon, Atlassian) utilisent un pas de 8 px pour les espacements, avec 4 px pour les petits composants. La typographie suit une échelle à rapport constant (par exemple 1,2, dite « tierce mineure ») et la hiérarchie passe par la taille et la graisse plutôt que par la couleur seule. Nous retenons : espacements multiples de 4 et 8, texte de base 16 px, trois niveaux de titres. | Breakdance, The 8-Point Grid System : https://breakdance.com/the-8-point-grid-system-a-practical-guide/ ; Dubai Design System, Foundations : https://designsystem.dubai.ae/foundations ; IBM Design Language : https://www.ibm.com/design/language/layout/tips-and-techniques |
| Quel contraste minimal recommandé ? | Les règles WCAG demandent au moins 4,5:1 entre le texte normal et son fond (niveau AA), 3:1 pour le grand texte, et 7:1 pour le niveau AAA. Pour les composants d'interface (bordures de champ, icônes), le minimum est 3:1. Il est interdit d'arrondir : un gris #777777 sur blanc fait 4,47:1 et échoue. On vérifiera nos couleurs avec un testeur de contraste. | WebAIM, Contrast and Color Accessibility : https://webaim.org/articles/contrast/ ; UT Southwestern, WCAG summary : https://cme.utsouthwestern.edu/node/137251 |
| Quelle taille pour une zone tactile ? | WCAG 2.2 (critère 2.5.8, niveau AA) demande des cibles d'au moins 24 × 24 pixels CSS, ou assez d'espace autour des cibles plus petites. Un niveau renforcé cite 44 × 44 pixels CSS. Nous visons 44 px de haut pour les boutons et les liens de la liste, afin d'être à l'aise sur téléphone. | W3C, What's New in WCAG 2.2 : https://www.w3.org/WAI/standards-guidelines/wcag/new-in-22/ ; WebAIM, WCAG 2.2 : https://webaim.org/standards/wcag/wcag22 ; UTMB, WCAG list (44 × 44) : https://www.utmb.edu/accessibility/guidelines/wcag/wcag-list/-in-category/categories/a11y/2-2 |
| Que désigne un design system ? | C'est un ensemble complet de standards qui sert à gérer le design à grande échelle grâce à des composants et des motifs réutilisables, avec leur documentation. Il contient des composants, des patterns, des styles et des « design tokens » (noms pour les couleurs, espacements et polices). Pour nous, un mini design system suffit : variables CSS pour les couleurs et espacements, et quelques composants (bouton, champ, tableau, alerte, carte). | Nielsen Norman Group, Design Systems 101 : https://www.nngroup.com/articles/design-systems-101/ ; HubSpot, What's a Design System : https://blog.hubspot.com/website/design-system |
| Quels états faut-il dessiner pour un composant ? | Un bouton ou un champ a au minimum : par défaut, survol, focus clavier (contour visible), actif, désactivé, chargement (spinner) et, pour un champ, erreur. L'état désactivé ne doit pas ressembler à un état actif, et l'erreur est marquée par un message, pas par la couleur seule. | Texas DIR, Interaction States : https://dir.texas.gov/txds/accessibility/interaction-states/ ; Adobe XD, Designing button states : https://xd.adobe.com/ideas/process/ui-design/designing-interactive-buttons-states |
| Quels outils de maquette existent ? | Figma est le plus répandu. Penpot est libre, gratuit, fonctionne dans le navigateur et peut s'héberger soi-même. Balsamiq convient aux maquettes basses fidélités, Sketch est réservé à macOS, et Adobe XD est en maintenance sans nouveautés, donc à éviter. Nous choisissons Penpot ou Figma (gratuit) pour les maquettes. | WB Comdesigns, Figma alternatives (mise à jour nov. 2026) : https://wbcomdesigns.com/figma-alternatives/ ; AlternativeTo : https://alternativeto.net/software/figma/ |
| Comment mener un test avec peu d'utilisateurs ? | Un test d'utilisabilité qualitatif avec 5 personnes trouve la majorité des problèmes (environ 85 % selon le modèle de Nielsen et Landauer) ; au-delà, on revoit les mêmes problèmes. Mieux vaut plusieurs petits tests avec une correction entre chaque qu'un seul gros test. Nous ferons : 3 à 5 personnes, 3 tâches (s'inscrire, enregistrer une vente, retrouver une commande), observation sans aider, puis correction. | Nielsen Norman Group, Why You Only Need to Test with 5 Users : https://www.nngroup.com/articles/why-You-only-need-to-test-with-5-users/ |
 
---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Entités : users (utilisateurs/authentification), categories, articles, clients, commandes, lignes_commande, depenses (optionnelle), journal_actions (audit).
Clés étrangères : RESTRICT pour catégories avec articles, clients et articles utilisés dans commandes. CASCADE de commandes vers lignes_commande.
Suppression logique (deleted_at) : users, categories, articles, clients, commandes, depenses (pour historique et restauration). Suppression définitive : lignes_commande (via CASCADE).
Index : sur les clés étrangères et colonnes fréquemment filtrées (stock, date_commande, statut, email, role).

**Difficultés rencontrées :** Aucune

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste avec pagination | [x] | 07/12/2026 | A |
| Détail | [x] | 07/12/2026 | A |
| Page 404 pour un identifiant inexistant | [x] | 07/12/2026 | A |
| Formulaire de création avec validation côté serveur | [x] | 07/12/2026 | B |
| Modification | [x] | 07/12/2026 | B |
| Suppression avec confirmation | [x] | 07/12/2026 | B |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Nous avons adopté une architecture MVC avec des modèles héritant d'une classe de base `Model` qui gère la connexion PDO. La pagination se fait côté serveur avec `LIMIT` et `OFFSET` pour éviter de charger trop de données. La validation se fait dans les contrôleurs avec conservation de la saisie en cas d'erreur. La suppression est logique (colonne `deleted_at`) pour garder l'historique.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription avec `password_hash` | [x] | 07/12/2026 | A |
| Connexion avec `password_verify` | [x] | 07/12/2026 | A |
| Déconnexion | [x] | 07/12/2026 | A |
| Middleware d'authentification | [x] | 07/12/2026 | B |
| Middleware de rôle | [x] | 07/12/2026 | B |
| Mot de passe oublié (réinitialisation) | [x] | 07/12/2026 | A |
| Changement de mot de passe (profil) | [x] | 07/12/2026 | B |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Nous avons testé l'accès à une commande d'un autre vendeur en modifiant l'ID dans l'URL. Le contrôle de propriété côté serveur fonctionne correctement : un vendeur ne peut voir que ses propres commandes. Les middlewares de rôle redirigent correctement les utilisateurs non autorisés vers la page de connexion ou affichent une erreur 403.

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :**

Nous avons opté pour une palette de couleurs simple et professionnelle : vert principal (#4CAF50) pour les actions positives, rouge (#f44336) pour les actions destructrices, gris (#666) pour les actions secondaires. Les boutons sont désactivés pendant l'envoi et réactivés automatiquement après 5 secondes en cas d'erreur réseau. Les messages de succès et d'erreur s'affichent en haut des pages avec des couleurs distinctes. Les maquettes sont documentées dans le dossier `maquettes/` avec des descriptions détaillées de chaque écran.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base
 
**Adresse du dernier commit :** 1e5eb6ee54991cb5c3253dac1dcef46b6386b0fb

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | 5h | Installation de FlightPHP, configuration SQLite, création du schéma de données, modèle de base, premières routes, authentification (inscription, connexion, déconnexion), CRUD clients complet, CRUD commandes avec transactions, CRUD articles et catégories, tableau de bord avec graphiques, middlewares d'authentification et de rôle, mot de passe oublié, profil utilisateur, AuditLog, expenses, maquettes, README | Tests finaux, commits | Aucun |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| andry-stack (ETU 4371) | Phase 1 (schéma BDD, seed, init_db.php, Model), Phase 2 (UserModel, auth), Phase 3 (CustomerModel, liste/détail clients), Phase 4 (CRUD commandes avec transactions, tableau de bord), Phase 5 (anti double envoi CSRF, mot de passe oublié), Phase 6 (maquettes liste/détail/tableau de bord, test installation) |
| Ranton1704 (ETU 4242) | Phase 2 (middlewares auth et rôle), Phase 3 (formulaire création/modif/suppression clients), Phase 4 (CRUD articles et catégories, tri/recherche/filtres), Phase 5 (profil et changement de mot de passe, AuditLog, expenses), Phase 6 (maquettes formulaire/connexion/profil, README, page 404) |

---

## Bilan du binôme
**Points réussis :**
 
La collaboration s'est bien déroulée avec une répartition claire des tâches selon le document de répartition. Nous avons réussi à mettre en place une architecture MVC cohérente avec des middlewares pour la sécurité. La protection CSRF et l'anti double soumission fonctionnent correctement. Le tableau de bord avec les graphiques Chart.js apporte une vraie valeur ajoutée pour le gestionnaire.
 
**Difficultés principales du projet :**
 
La plus grande difficulté a été de gérer les transactions PDO pour les commandes avec la baisse de stock et le calcul des totaux côté serveur. Il a fallu s'assurer que le stock soit bien décrémenté et restauré en cas d'annulation. La mise en place des middlewares de rôle a aussi demandé une bonne compréhension du fonctionnement de FlightPHP.
 
**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**
 
Nous avons appris comment FlightPHP route les requêtes vers les contrôleurs, comment les données POST sont envoyées et validées, et comment accéder à la base de données avec PDO en utilisant des requêtes préparées pour éviter les injections SQL. Nous avons également compris l'importance de la validation côté serveur et de la protection CSRF.
 
**Points à reprendre avec l'enseignant :**
 
Nous pourrions discuter de l'optimisation des requêtes pour éviter le problème N+1, de la mise en place de tests unitaires, et de l'amélioration de l'expérience utilisateur avec des requêtes AJAX pour certaines actions.
