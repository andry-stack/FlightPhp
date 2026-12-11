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
| 1 | Mot de passe oublié | En cours | — |
| 2 | Vérification de l'adresse e-mail | En cours | — |
| 3 | Journal des actions sensibles | En cours | … |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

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
| Limite du nombre de demandes par adresse ou par période | [ ] | … | … |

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
| Renvoi possible du lien | [ ] | À compléter après RateLimiter | ETU 4242 (dépendance ETU 4371) |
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
| Jeton de réinitialisation expiré | Refusé avec un message clair | Non exécuté (tests runtime/base non lancés) |
| Jeton de réinitialisation déjà utilisé | Refusé | Non exécuté (tests runtime/base non lancés) |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Non exécuté (tests runtime/base non lancés) |
| Plusieurs demandes rapprochées | Limite appliquée | Non exécuté; RateLimiter encore en stub |
| Accès au journal avec un compte non administrateur | Refus (403) | … |
| Changement de statut non autorisé par un utilisateur | Refus | … |

**Autres tests réalisés :** `php -l` sur les fichiers PHP concernés (syntaxe uniquement); aucun test fonctionnel exécuté.

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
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

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une commande PowerShell d'édition a temporairement changé l'encodage du `README`; le problème a été repéré avec `git diff`, puis le fichier a été rétabli en UTF-8 et le diff revérifié.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non relevée | Implémentation ETU 4242; vérifications de syntaxe PHP et mise à jour de la fiche | Implémenter RateLimiter, réaliser les tests fonctionnels, tester en démonstration | RateLimiter et AuditLogger d'ETU 4371 sont encore des bouchons; tests runtime/base non lancés |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Mailer simulé, mot de passe oublié, vérification d'adresse, middleware de vérification, changement d'adresse différé, documentation et données de démonstration (ETU 4242) |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
