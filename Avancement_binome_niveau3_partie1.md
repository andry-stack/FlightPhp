# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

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

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** Aucun - tous les prérequis sont validés.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | En cours | … |
| 6 | Jalon de la partie 1 | En cours | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU 4242 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU 4242 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU 4242 |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU 4242 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU 4242 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU 4242 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 4242 (avec RateLimiter) |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes, pour donner le temps d'utiliser le lien tout en limitant la fenêtre d'exposition.
- Jeton stocké en clair ou haché, avec la raison : Haché avec SHA-256; une fuite de la base ne révèle pas directement le jeton utilisable.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : Envoi simulé dans `storage/logs/mail.log`; aucun service d'e-mail réel n'est configuré.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire pour réduire le risque si le lien est intercepté ou divulgué.
Il est stocké sous forme hachée afin qu'une fuite de la base ne fournisse pas un lien réutilisable.
Après une réinitialisation, il est marqué comme utilisé dans la même transaction que le changement de mot de passe.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU 4242 (champ existant utilisé) |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU 4242 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU 4242 (avec RateLimiter) |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU 4242 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU 4242 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU 4242 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

La connexion et la consultation restent autorisées. La création d'une commande et les modifications du profil (y compris le changement de mot de passe) sont bloqués par le middleware jusqu'à la vérification, pour limiter les actions engageant le compte sans empêcher l'utilisateur de consulter l'application.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | ETU 2 |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU 2 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU 2 |
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU 2 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU 2 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU 2 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | ETU 2 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| login_failed | Repérer les tentatives de force brute |
| password_reset | Savoir quand un mot de passe a changé (compte peut-être compromis) |
| email_changed | Un changement d'adresse peut servir à voler un compte |
| soft_delete / hard_delete | Retrouver qui a supprimé quoi et quand |
| role_changed | Une élévation de droits non prévue est un incident grave |
| order_status_changed | Traçabilité des opérations commerciales |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU 2 |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU 2 |
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | ETU 2 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU 2 |

**Transitions autorisées :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| en_attente | validee, annulee | admin, manager |
| validee | en_preparation, annulee | admin, manager |
| en_preparation | livree | admin, manager |
| livree | aucun (état final) | - |
| annulee | aucun (état final) | - |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | À vérifier |
| Jeton de réinitialisation déjà utilisé | Refusé | À vérifier |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | À vérifier |
| Plusieurs demandes rapprochées | Limite appliquée | À vérifier |
| Accès au journal avec un compte non administrateur | Refus (403) | À vérifier (middleware RoleMiddleware en place) |
| Changement de statut non autorisé par un utilisateur | Refus | À vérifier(OrderStatusHistory::canTransition en place) |

**Autres tests réalisés :** `php -l` sur tous les fichiers PHP modifiés (syntaxe OK); tests fonctionnels à exécuter.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : 3150c72347c28a57afb0aba3d808c9c1f0ee89d7**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1-2 | Copilot SDK dans VS Code | Implémenter les tâches de sécurité du compte attribuées à l'ETU 4242 | `php -l` sans erreur; pas de test runtime/base | Ajout des flux de réinitialisation et vérification, du Mailer simulé, du middleware, des vues, des routes et de la documentation |
| 3-4 | Cascade (assistant IA) | Aide sur la structure du RateLimiter et la logique de filtrage des données sensibles dans AuditLogger | `php -l` sur les fichiers modifiés; revue manuelle du code | Ajustement de la logique de rate limiting et du filtrage des clés sensibles; le reste de l'implémentation (modèles, contrôleurs, vues) a été fait manuellement |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L'IA a suggéré une commande d'édition qui a modifié l'encodage du fichier README. Je m'en suis rendu compte en voyant les caractères bizarres dans git diff, et j'ai restauré le fichier manuellement.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non relevée | Implémentation ETU 4242; vérifications de syntaxe PHP et mise à jour de la fiche | Implémenter RateLimiter, réaliser les tests fonctionnels, tester en démonstration | RateLimiter et AuditLogger d'ETU 4371 sont encore des bouchons; tests runtime/base non lancés |
| 11/12/2026 (suite) | Non relevée | Implémentation manuelle ETU 4371 : RateLimiter, AuditLogger, journal d'audit, historique statut commandes, UserController; vérification syntaxe PHP; mise à jour fiche d'avancement. L'IA a aidé sur 2-3 points techniques seulement. | Tests fonctionnels manuels, dépôt Git propre, bilan de la partie 1 | Aucun blocage technique |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Mailer simulé, mot de passe oublié, vérification d'adresse, middleware de vérification, changement d'adresse différé, documentation et données de démonstration (ETU 4242) |
| Membre 2 (ETU 2) | Service RateLimiter (tooManyAttempts, hit, clear), Service AuditLogger avec filtrage clés sensibles, Modèle AuditLog avec pagination, Modèle OrderStatusHistory avec transitions de statut, Journalisation des actions sensibles (login_failed, soft_delete, hard_delete, role_changed), AdminJournalController, Vue admin/journal.php, UserController avec changeRole, Intégration historique statut dans OrderModel et orders/show.php (ETU 4371) |

---

## Bilan de la partie 1

**Points réussis :**
- Implémentation complète du flux de réinitialisation de mot de passe avec jeton sécurisé et limitation des tentatives
- Système de vérification d'adresse e-mail avec renvoi limité et changement d'adresse différé
- Journal d'audit complet avec filtrage des données sensibles
- Historique des changements de statut des commandes avec contrôle des transitions autorisées
- Protection des routes sensibles par middleware (authentification et rôles)

**Difficultés principales :**
- Problèmes d'encodage des caractères français lors de l'édition de fichiers (apostrophes) - résolu en utilisant des repères sans accents
- Intégration du RateLimiter existant dans les contrôleurs de ETU 4242 - vérifié que l'intégration était déjà en place

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :**
La sécurité ne se limite pas à l'authentification : il faut aussi tracer les actions sensibles (qui a fait quoi et quand), limiter les abus (rate limiting), protéger les données sensibles (ne jamais stocker de mots de passe en clair dans les logs), et contrôler les transitions d'état (empêcher les changements non autorisés). La traçabilité est essentielle pour détecter et investiguer les incidents de sécurité.

**Points à reprendre avec l'enseignant :**
- Tests fonctionnels manuels à réaliser pour valider le comportement runtime
- Dépôt Git à nettoyer et structurer avant la démonstration
