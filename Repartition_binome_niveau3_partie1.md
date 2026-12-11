# Répartition du travail : niveau 3, partie 1 (sécurité du compte et traçabilité)

**Projet :** Gestion Quincaillerie (FlightPHP)
**Dépôt :** https://github.com/andry-stack/FlightPhp

| Membre | ETU | Bloc confié |
|---|---|---|
| Ranton1704 | 4242 | **Sécurité du compte** : étapes 1 et 2 + service d'envoi d'e-mails simulé |
| andry-stack | 4371 | **Traçabilité** : étapes 3 et 4 + service de limitation des requêtes |

> Principe : on se met d'accord **ensemble au début** sur le schéma SQL et sur les « contrats » (signatures des fonctions partagées), puis chacun avance **en parallèle**, dans des fichiers séparés, sans attendre l'autre.
>
> Les chemins de fichiers suivent le squelette FlightPHP (`app/controllers`, `app/models`, `app/views`, `app/config/routes.php`). Adaptez-les à l'arborescence réelle du dépôt.

---

## Sommaire

1. [Séance 0 : à faire ensemble](#séance-0--à-faire-ensemble-environ-1-h-30)
2. [ETU 4242 : sécurité du compte](#etu-4242--ranton1704-sécurité-du-compte)
3. [ETU 4371 : traçabilité](#etu-4371--andry-stack-traçabilité)
4. [Pourquoi ce découpage limite les dépendances](#pourquoi-ce-découpage-limite-les-dépendances)
5. [Fin de partie : à faire ensemble](#fin-de-partie--à-faire-ensemble-étape-6)
6. [Checklist de suivi](#checklist-de-suivi)

---

## Séance 0 : à faire ensemble (environ 1 h 30)

Obligatoire avant de se séparer : elle évite presque tous les conflits Git et toute attente.

### 1. Écrire tout le schéma SQL d'un coup, en un seul commit

Fichier : `database/schema.sql`

| Table / colonne | Utilisée par |
|---|---|
| `users.email_verified_at` (DATETIME NULL) | ETU 4242 |
| `users.pending_email` (VARCHAR NULL) | ETU 4242 |
| `password_resets` (id, user_id, token_hash, expires_at, used_at, created_at) | ETU 4242 |
| `email_verifications` (id, user_id, email, token_hash, expires_at, used_at, created_at) | ETU 4242 |
| `audit_log` (id, user_id NULL, action, entity, entity_id, details JSON, ip, created_at) | ETU 4371 |
| `order_status_history` (id, order_id, old_status, new_status, user_id, changed_at) | ETU 4371 |
| `rate_limits` (id, rate_key, hits, window_start) | ETU 4371 |

### 2. Fixer les contrats et créer des « bouchons » (stubs)

Des classes avec les bonnes signatures mais un corps vide, commitées tout de suite :

```php
// app/services/AuditLogger.php  → rempli ensuite par ETU 4371
AuditLogger::log(string $action, ?int $userId, ?string $entity = null, ?int $entityId = null, array $details = []): void

// app/services/RateLimiter.php  → rempli ensuite par ETU 4371
RateLimiter::tooManyAttempts(string $key, int $max, int $windowSeconds): bool
RateLimiter::hit(string $key, int $windowSeconds): void

// app/services/Mailer.php       → rempli ensuite par ETU 4242
Mailer::send(string $to, string $subject, string $body): void
```

Grâce aux bouchons, ETU 4242 peut appeler `AuditLogger::log()` et `RateLimiter` dès le premier jour, et ETU 4371 peut appeler `Mailer` sans attendre.

### 3. Séparer les routes pour éviter les conflits

- Créer `app/config/routes_account.php` (ETU 4242).
- Créer `app/config/routes_admin.php` (ETU 4371).
- Les inclure toutes les deux depuis `app/config/routes.php`.
- Ensuite, chacun n'édite **que son propre fichier** de routes.

### 4. Créer les branches Git

- `feature/securite-compte` → ETU 4242
- `feature/tracabilite` → ETU 4371

---

## ETU 4242 : Ranton1704, sécurité du compte

### A. Service Mailer (envoi simulé)

| Tâche | Fichiers |
|---|---|
| Écrire chaque e-mail (date, destinataire, sujet, corps avec le lien) dans un fichier de log | `app/services/Mailer.php` |
| Créer le dossier de logs et l'ignorer dans Git | `storage/logs/`, `.gitignore` (ajouter `storage/logs/mail.log`) |

### B. Étape 1 : mot de passe oublié

| Tâche | Fichiers |
|---|---|
| Formulaire « mot de passe oublié » | `app/views/auth/forgot.php`, `PasswordResetController::showForm()` |
| Génération du jeton `bin2hex(random_bytes(32))`, stockage du **hash** (`hash('sha256', ...)`), expiration à 30 min | `app/controllers/PasswordResetController.php`, `app/models/PasswordReset.php` |
| Message identique que l'adresse existe ou non | `PasswordResetController` |
| Limite de demandes : `RateLimiter::tooManyAttempts('reset:' . $email, 3, 900)` | `PasswordResetController` (utilise le service d'ETU 4371) |
| Envoi du lien via `Mailer::send()` | `PasswordResetController` |
| Formulaire du nouveau mot de passe + vérification du jeton (existe, non expiré, `used_at` NULL) | `app/views/auth/reset.php`, `PasswordResetController::reset()` |
| Invalidation après emploi (`used_at = NOW()`) + `AuditLogger::log('password_reset', ...)` | `PasswordResetController` |
| Routes `/mot-de-passe-oublie` et `/reinitialiser/@token` | `app/config/routes_account.php` |

**Choix à justifier dans la fiche :**

- Durée de validité : 30 min (assez pour lire l'e-mail, assez court pour limiter le risque si le lien fuit).
- Jeton haché en base : si la base fuit, les jetons ne sont pas utilisables directement.
- Envoi simulé dans `storage/logs/mail.log`.

### C. Étape 2 : vérification de l'adresse e-mail

| Tâche | Fichiers |
|---|---|
| Envoi du lien de vérification à l'inscription | méthode d'inscription existante (**seule modification dans un fichier partagé, à signaler au binôme**) |
| Page de confirmation `/verifier-email/@token` → remplit `email_verified_at` | `app/controllers/EmailVerificationController.php`, `app/models/EmailVerification.php` |
| Bouton « renvoyer le lien » (limité aussi par `RateLimiter`) | `EmailVerificationController`, `app/views/auth/verify_notice.php` |
| Blocage de certaines pages si l'adresse n'est pas vérifiée | `app/middlewares/VerifiedMiddleware.php` |
| Changement d'adresse : stockage dans `pending_email`, lien envoyé à la **nouvelle** adresse, remplacement de `email` seulement après confirmation | `EmailVerificationController`, vue du profil |
| Routes de vérification | `app/config/routes_account.php` |

**Règle d'accès proposée :** l'utilisateur non vérifié peut se connecter et consulter, mais ne peut ni créer ni valider de commande, ni modifier son profil.

### D. Tests et documentation

- Tests de l'étape 5 :
  - jeton de réinitialisation expiré ;
  - jeton déjà utilisé ;
  - adresse inconnue (même message) ;
  - demandes rapprochées (limite appliquée).
- `README` : section « Méthode d'envoi des e-mails ».
- `seed.sql` : un compte vérifié et un compte non vérifié.

---

## ETU 4371 : andry-stack, traçabilité

### A. Service RateLimiter (générique)

| Tâche | Fichiers |
|---|---|
| Compter les essais par clé dans une fenêtre de temps (table `rate_limits`) | `app/services/RateLimiter.php` |

Réutilisable pour la réinitialisation, le renvoi de lien et même les connexions.

### B. Étape 3 : journal des actions sensibles

| Tâche | Fichiers |
|---|---|
| Remplir `AuditLogger::log()` (insertion dans `audit_log` + IP) | `app/services/AuditLogger.php`, `app/models/AuditLog.php` |
| Journaliser les connexions échouées | méthode de connexion du contrôleur d'authentification existant (ETU 4242 n'y touche pas) |
| Journaliser les suppressions logiques et définitives | contrôleurs produits et commandes existants |
| Journaliser les changements de rôle | contrôleur de gestion des utilisateurs |
| Middleware administrateur (403 sinon) | `app/middlewares/AdminMiddleware.php` |
| Écran `/admin/journal` paginé, filtres par action, utilisateur et dates (requêtes préparées) | `app/controllers/AdminJournalController.php`, `app/views/admin/journal.php` |
| Vérifier qu'aucun mot de passe ni jeton n'est passé dans `details` | relecture de **tous** les appels à `log()`, y compris ceux d'ETU 4242 |
| Routes admin | `app/config/routes_admin.php` |

**Actions journalisées proposées :**

| Action | Raison |
|---|---|
| `login_failed` | Repérer les tentatives de force brute |
| `password_reset` | Savoir quand un mot de passe a changé (compte peut-être compromis) |
| `email_changed` | Un changement d'adresse peut servir à voler un compte |
| `soft_delete` / `hard_delete` | Retrouver qui a supprimé quoi et quand |
| `role_changed` | Une élévation de droits non prévue est un incident grave |
| `order_status_changed` | Traçabilité des opérations commerciales |

### C. Étape 4 : historique des changements de statut

| Tâche | Fichiers |
|---|---|
| Tableau des transitions autorisées (constante) + méthode `canTransition($from, $to, $role)` | `app/models/Order.php` (ou `app/services/OrderStatus.php`) |
| Refus côté serveur si la transition est interdite | contrôleur des commandes, méthode de changement de statut |
| Insertion automatique dans `order_status_history` à chaque changement (dans la même transaction) | même méthode, `app/models/OrderStatusHistory.php` |
| Affichage chronologique dans le détail d'une commande | vue de détail d'une commande existante |

**Transitions proposées** (à adapter à vos statuts et rôles réels) :

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| en_attente | validee, annulee | admin / vendeur |
| validee | en_preparation, annulee | admin / vendeur |
| en_preparation | livree | admin / vendeur |
| livree | aucun (état final) | — |
| annulee | aucun (état final) | — |

### D. Tests et documentation

- Tests de l'étape 5 :
  - accès au journal avec un compte non administrateur (403) ;
  - changement de statut non autorisé (refus).
- `README` : sections « Comptes de démonstration » et « Journal ».
- `seed.sql` : un compte admin et quelques commandes avec historique.

---

## Pourquoi ce découpage limite les dépendances

| Risque de blocage | Solution |
|---|---|
| L'un attend la table de l'autre | Tout le schéma est écrit ensemble en séance 0 |
| L'un attend le service de l'autre | Les bouchons existent dès le jour 1 : on code contre la signature |
| Conflits Git dans `routes.php` | Deux fichiers de routes séparés |
| Conflits dans le contrôleur d'authentification | ETU 4242 travaille dans de **nouveaux** contrôleurs ; seul ETU 4371 modifie la connexion |
| Conflits dans `seed.sql` et `README` | Chacun écrit dans sa propre section, fusion en fin de partie |

Les seuls points de contact sont `Mailer`, `AuditLogger` et `RateLimiter`. Ils dépendent d'un **contrat commun**, pas de l'avancement de l'autre.

**Équilibre :** environ 13 fonctions pour chaque membre (étapes 1 + 2 + Mailer d'un côté, étapes 3 + 4 + RateLimiter + branchement du journal dans le code existant de l'autre).

---

## Fin de partie : à faire ensemble (étape 6)

1. **Fusion** : ETU 4371 fusionne d'abord (ses services sont utilisés par l'autre), puis ETU 4242.
2. **Tests croisés** : chacun teste les fonctions de l'autre. C'est aussi ce qui permet à chacun de **pouvoir expliquer le code de l'autre**, comme l'exige la fiche.
3. Mise à jour finale du `README`, de `schema.sql` et de `seed.sql`.
4. Relevé de l'adresse du dernier commit.
5. Remplissage de la fiche d'avancement, y compris la section « Usage de l'IA » (par exemple : « Claude, proposition de répartition du travail, relue et adaptée à notre code »).

---

## Checklist de suivi

### Séance 0 (ensemble)

- [x] `schema.sql` complet commité
- [x] Bouchons `Mailer`, `AuditLogger`, `RateLimiter` commités
- [x] `routes_account.php` et `routes_admin.php` créés et inclus
- [x] Branches créées

### ETU 4242 : Ranton1704

- [x] Mailer simulé
- [x] Page de demande de réinitialisation
- [x] Jeton haché avec expiration
- [x] Lien envoyé
- [x] Page du nouveau mot de passe
- [x] Jeton à usage unique
- [x] Message identique (compte existant ou non)
- [ ] Limite des demandes branchée
- [x] Lien de vérification à l'inscription
- [ ] Renvoi du lien (en attente de l'implémentation du `RateLimiter`)
- [x] Middleware « adresse vérifiée »
- [x] Changement d'adresse via `pending_email`
- [ ] 4 tests de sécurité
- [x] Sections `README` et `seed.sql`

### ETU 4371 : andry-stack

- [ ] RateLimiter
- [ ] AuditLogger
- [ ] Connexions échouées journalisées
- [ ] Suppressions journalisées
- [ ] Changements de rôle journalisés
- [ ] Middleware admin (403)
- [ ] Écran `/admin/journal` paginé et filtré
- [ ] Relecture : aucune donnée sensible dans le journal
- [ ] Transitions de statut contrôlées côté serveur
- [ ] Historique enregistré automatiquement
- [ ] Historique affiché dans le détail d'une commande
- [ ] 2 tests de sécurité
- [ ] Sections `README` et `seed.sql`

### Fin de partie (ensemble)

- [ ] Fusion des deux branches
- [ ] Tests croisés
- [ ] `README`, `schema.sql`, `seed.sql` finalisés
- [ ] Fiche d'avancement remplie
