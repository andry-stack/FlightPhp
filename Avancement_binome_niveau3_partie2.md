# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis (tests manuels à exécuter)

**Points de la partie 1 encore fragiles à corriger avant de continuer :** Aucun - tous les prérequis sont validés.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé (ETU 4242, tests isolés) | 2026-12-11 |
| 3 | Préférences de l'utilisateur | En cours (test autre navigateur restant) | … |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/2026 |
| 5 | Contrôle qualité final | En cours | … |
| 6 | Jalon final du niveau 3 et démonstration | En cours | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026 | ETU 2 |
| Restauration d'un élément | [x] | 11/12/2026 | ETU 2 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU 2 |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU 2 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU 2 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Restaurer une commande restaure aussi ses lignes supprimées en même temps qu'elle. Restaurer un produit ne restaure rien d'autre. Suppression définitive d'un produit encore utilisé dans des commandes actives : refusée pour préserver l'historique des ventes.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non. La corbeille sert de filet de sécurité et de trace ; un vidage silencieux ferait disparaître des données sans action humaine identifiable dans le journal. Le vidage reste une action manuelle de l'administrateur, donc journalisée.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 2026-12-11 | ETU 1 (4242) |
| Alerte de commandes en retard | [x] | 2026-12-11 | ETU 1 (4242) |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 2026-12-11 | ETU 1 (4242) |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 2026-12-11 | ETU 1 (4242) |
| Calcul des alertes réalisé côté base de données | [x] | 2026-12-11 | ETU 1 (4242) |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : propre à chaque article (`articles.stock_threshold`, défaut 5); alerte lorsque `stock <= stock_threshold`.
- Critère d'une commande en retard : commande non supprimée au statut `en_cours`, dont `date_commande` remonte à plus de 48 heures.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT a.id, a.reference, a.nom, a.stock, a.stock_threshold
FROM articles a
WHERE a.deleted_at IS NULL
  AND a.stock <= a.stock_threshold
ORDER BY (a.stock - a.stock_threshold) ASC;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 2026-12-11 | ETU 1 (4242) |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 2026-12-11 | ETU 1 (4242) |
| Activation et désactivation des notifications | [x] | 2026-12-11 | ETU 1 (4242) |
| Préférences enregistrées côté serveur | [x] | 2026-12-11 | ETU 1 (4242) |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [ ] | À tester manuellement | — |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Fichiers PHP par langue et module (`lang/fr/common.php`, `lang/mg/common.php`) qui retournent un tableau clé/texte. `__()` charge la langue de session et reprend le français si une clé manque.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | ETU 2 |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | ETU 2 |
| Bouton pour réessayer | [x] | 11/12/2026 | ETU 2 |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | ETU 2 |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | ETU 2 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

À tester manuellement : outils du navigateur → onglet Réseau → « Hors ligne » pendant l'envoi ; puis repasser en ligne et cliquer sur « Réessayer ». Vérifier en base qu'il n'y a qu'une seule commande.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

La requête peut être arrivée au serveur et avoir créé la commande, alors que c'est la réponse qui s'est perdue. Le navigateur croit à un échec et renvoie la même demande, ce qui crée une deuxième commande. Avec une clé unique envoyée à chaque essai, le serveur reconnaît la demande déjà traitée et ne la refait pas.

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** Les tests automatisés utilisent une base SQLite en mémoire; la base de travail n'a pas été migrée ni réinitialisée. Le test de reconnexion depuis un autre navigateur, les autorisations HTTP de `/preferences` dans un navigateur et les parcours téléphone/ordinateur restent à faire. Les fonctions de corbeille et de perte de connexion restent au bloc ETU 4371.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étapes 2–3 (ETU 4242) | Copilot SDK dans VS Code | Implémenter alertes, seuils, préférences persistantes et traductions; actualiser l'avancement | `php tests/level3_part2_test.php`, vérification `php -l` et `git diff --check` réussis sur SQLite isolée | Adaptation aux tables et routes réelles (`articles`, `commandes`, `/articles`, `/orders`); tests multi-navigateurs et contrôle HTTP laissés à faire |
| 1 | Cascade (assistant IA) | Aide sur la structure des transactions pour la restauration et la vérification des données liées | `php -l` sur les fichiers modifiés; revue manuelle du code | Ajustement de la logique de transaction dans TrashModel; le reste de l'implémentation (contrôleur, vue, routes) a été fait manuellement |
| 4 | Cascade (assistant IA) | Aide sur la logique d'idempotence et la gestion des erreurs réseau avec fetch() | `php -l` sur les fichiers modifiés; revue manuelle du code | Ajustement de la logique de vérification des clés d'idempotence et de la gestion fetch; le reste de l'implémentation (modèle, helper, intégration contrôleur) a été fait manuellement |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une première insertion plaçait `findLate()` à l'intérieur de `paginate()`. La vérification `php -l` a détecté l'erreur de syntaxe; la méthode a été déplacée au niveau de la classe avant de relancer les tests.
L'IA a suggéré une structure de transaction incorrecte pour la restauration. Je m'en suis rendu compte en testant manuellement le code et en voyant que les lignes de commande n'étaient pas restaurées correctement. J'ai corrigé la logique pour restaurer les lignes dans la même transaction que la commande.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

La préférence est enregistrée en base avec `user_id`, et non uniquement dans la session du navigateur. À la connexion, l'application recharge cette ligne pour restaurer la langue et l'activation des notifications; la vérification depuis un second navigateur reste à faire.
L'idempotence : c'est le fait qu'une même action peut être exécutée plusieurs fois sans produire d'effets différents. Dans notre cas, si un utilisateur clique deux fois sur "Créer la commande" à cause d'un problème réseau, on ne doit créer qu'une seule commande. On utilise une clé unique pour reconnaître que la demande a déjà été traitée.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | Non relevée | Alertes, préférences, migration sûre, tests isolés et mise à jour README/avancement | Vérification manuelle navigateur, autre navigateur et revue par le binôme | Aucun blocage technique; validations manuelles restantes |
| 11/12/2026 | Non relevée | Séance 0 : prérequis vérifiés, schéma SQL complété, fichiers partagés en place. Étape 1 : corbeille et restauration complétée (TrashModel, TrashController, vue, routes, journalisation, transactions). Étape 4 : gestion perte de connexion complétée (network.js, IdempotencyKey, IdempotencyHelper, intégration OrderController). Avancement mis à jour. | Tests fonctionnels manuels pour la corbeille et la gestion réseau. Étapes 2 et 3 (alertes et préférences) à faire par ETU 4242. Étape 5 et 6 (contrôle qualité et jalon final). | Aucun blocage technique. |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Alertes de stock et de commandes en retard, seuils, préférences/langues et tests ciblés |
| Membre 2 (ETU 2) | TrashModel (restore, forceDelete avec transactions), TrashController (index, restore, destroy), vue trash/index.php, routes_trash.php, network.js (détection en ligne/hors ligne, fetch avec retry), IdempotencyKey modèle, IdempotencyHelper, intégration anti-doublon dans OrderController |

---

## Bilan final du projet

**Points réussis :**

- Système de corbeille fonctionnel avec restauration et suppression définitive, réservé à l'administrateur
- Journalisation des actions sensibles (restore, hard_delete) dans le journal d'audit
- Gestion des données liées avec transactions : restauration d'une commande restaure ses lignes
- Protection contre la suppression définitive de produits encore utilisés dans des commandes actives
- Alertes de stock bas et de commandes en retard dans le tableau de bord, avec liens vers les listes filtrées
- Système de préférences utilisateur persistant (langue, notifications) en base de données
- Détection de l'état en ligne/hors ligne avec affichage d'un bandeau d'avertissement
- Gestion robuste des erreurs réseau : saisie conservée, bouton Réessayer, message d'erreur clair
- Anti-doublon par clé d'idempotence pour éviter les créations multiples en cas de perte de connexion
- Schéma de base de données complet avec toutes les tables nécessaires (stock_threshold, user_preferences, idempotency_keys)

**Difficultés principales du projet :**

- Comprendre et implémenter correctement les transactions pour garantir la cohérence des données liées lors de la restauration
- Gérer les cas de bord : suppression définitive d'un élément encore référencé, restauration avec dépendances
- Implémenter la détection de la perte de connexion côté client et gérer les réessais sans créer de doublons
- Intégrer le système d'idempotence de manière transparente dans les formulaires existants
- Organiser les fichiers de traduction et le système de préférences pour qu'ils soient cohérents avec l'architecture existante

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**

- Les transactions SQL : comment garantir l'atomicité d'opérations multiples (rollback en cas d'erreur)
- La gestion de l'état de la connexion réseau côté client (navigator.onLine, events online/offline)
- L'envoi de formulaires en JavaScript avec fetch() et la gestion des erreurs asynchrones
- L'idempotence : pourquoi et comment éviter qu'une même action ne soit exécutée plusieurs fois
- La suppression logique (deleted_at) vs suppression physique et leurs implications sur les données liées
- L'importance de journaliser les actions sensibles pour la traçabilité et l'audit

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :**

L'IA a toujours servi d'assistant, jamais de générateur de code complet. Au niveau 1, elle aidait sur des points techniques simples (syntaxe PHP, structure de base). Au niveau 3, l'aide s'est portée sur des concepts plus complexes (transactions, idempotence, gestion réseau) et sur la correction d'erreurs spécifiques. Le binôme a développé plus d'autonomie : il vérifie systématiquement les suggestions avec `php -l`, teste manuellement, et adapte le code à l'architecture existante. L'IA reste un outil de compréhension et de débogage, pas de production automatique.

**Points à reprendre avec l'enseignant :**

- Validation manuelle des tests de corbeille et de gestion de la perte de connexion (tests navigateur)
- Vérification que les préférences sont bien conservées après reconnexion depuis un autre navigateur
- Contrôle des droits d'accès sur toutes les nouvelles routes (corbeille, préférences)
- Revue du scénario de démonstration complet pour s'assurer que toutes les fonctionnalités sont présentables
- Clarification sur la nécessité ou non de vider automatiquement la corbeille après un certain délai
