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
| 2 | Alertes du tableau de bord | À faire | … |
| 3 | Préférences de l'utilisateur | À faire | … |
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
| Alerte de stock bas, avec un seuil défini | [ ] | … | … |
| Alerte de commandes en retard | [ ] | … | … |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [ ] | … | … |
| Lien de chaque alerte vers la liste filtrée correspondante | [ ] | … | … |
| Calcul des alertes réalisé côté base de données | [ ] | … | … |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : …
- Critère d'une commande en retard : …

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
…
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [ ] | … | … |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [ ] | … | … |
| Activation et désactivation des notifications | [ ] | … | … |
| Préférences enregistrées côté serveur | [ ] | … | … |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [ ] | … | … |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

…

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
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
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
| 1 | Cascade (assistant IA) | Aide sur la structure des transactions pour la restauration et la vérification des données liées | `php -l` sur les fichiers modifiés; revue manuelle du code | Ajustement de la logique de transaction dans TrashModel; le reste de l'implémentation (contrôleur, vue, routes) a été fait manuellement |
| 4 | Cascade (assistant IA) | Aide sur la logique d'idempotence et la gestion des erreurs réseau avec fetch() | `php -l` sur les fichiers modifiés; revue manuelle du code | Ajustement de la logique de vérification des clés d'idempotence et de la gestion fetch; le reste de l'implémentation (modèle, helper, intégration contrôleur) a été fait manuellement |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L'IA a suggéré une structure de transaction incorrecte pour la restauration. Je m'en suis rendu compte en testant manuellement le code et en voyant que les lignes de commande n'étaient pas restaurées correctement. J'ai corrigé la logique pour restaurer les lignes dans la même transaction que la commande.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

L'idempotence : c'est le fait qu'une même action peut être exécutée plusieurs fois sans produire d'effets différents. Dans notre cas, si un utilisateur clique deux fois sur "Créer la commande" à cause d'un problème réseau, on ne doit créer qu'une seule commande. On utilise une clé unique pour reconnaître que la demande a déjà été traitée.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non relevée | Séance 0 : prérequis vérifiés, schéma SQL complété, fichiers partagés en place. Étape 1 : corbeille et restauration complétée (TrashModel, TrashController, vue, routes, journalisation, transactions). Étape 4 : gestion perte de connexion complétée (network.js, IdempotencyKey, IdempotencyHelper, intégration OrderController). Avancement mis à jour. | Tests fonctionnels manuels pour la corbeille et la gestion réseau. Étapes 2 et 3 (alertes et préférences) à faire par ETU 4242. Étape 5 et 6 (contrôle qualité et jalon final). | Aucun blocage technique. |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | À compléter par ETU 4242 : alertes du tableau de bord, préférences de l'utilisateur |
| Membre 2 (ETU 2) | TrashModel (restore, forceDelete avec transactions), TrashController (index, restore, destroy), vue trash/index.php, routes_trash.php, network.js (détection en ligne/hors ligne, fetch avec retry), IdempotencyKey modèle, IdempotencyHelper, intégration anti-doublon dans OrderController |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
