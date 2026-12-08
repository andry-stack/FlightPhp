# Répartition des tâches - 08/12/2026

**A = andry-stack (ETU 4371)** · **B = Ranton1704 (ETU 4242)**

**Objectif de la journée :** Finaliser le projet, tester toutes les fonctionnalités, corriger les bugs et préparer la livraison.

---

## Tâches restantes à compléter

### A - andry-stack

| Tâche | Priorité | Estimation | Etat |
|---|---|---|---|
| Créer les vues manquantes pour Articles (index, create, edit, show) | Haute | 1h | [x] |
| Créer les vues manquantes pour Catégories (index, create, edit, show) | Haute | 1h | [x] |
| Appliquer les middlewares AuthMiddleware et RoleMiddleware sur les routes | Haute | 30 min | [x] |
| Ajouter le layout commun (header, menu selon rôle, footer) | Moyenne | 1h | [x] |
| Créer le CSS de base (grille, couleurs, boutons, tableaux) | Moyenne | 1h | [x] |
| Créer le helper de messages flash (succès et erreur) | Moyenne | 30 min | [x] |
| Tester le CRUD commandes complet (création, annulation, stock) | Haute | 1h |
| Tester le tableau de bord et les graphiques Chart.js | Haute | 30 min |
| Corriger les bugs détectés lors des tests | Haute | 1h |
| Mettre à jour le README avec les instructions finales | Moyenne | 30 min | [x] |

### B - Ranton1704

| Tâche | Priorité | Estimation |
|---|---|---|
| Créer les vues manquantes pour Clients (create, edit) | Haute | 1h |
| Tester l'authentification complète (inscription, connexion, déconnexion) | Haute | 30 min |
| Tester le mot de passe oublié et la réinitialisation | Haute | 30 min |
| Tester le profil et le changement de mot de passe | Haute | 30 min |
| Tester le CRUD articles complet avec tri/recherche/filtres | Haute | 1h |
| Tester le CRUD catégories complet | Haute | 30 min |
| Vérifier l'état "liste vide" sur toutes les listes | Moyenne | 30 min |
| Tester la sécurité (CSRF, contrôle de propriété, rôles) | Haute | 1h |
| Corriger les bugs détectés lors des tests | Haute | 1h |
| Finaliser les maquettes manquantes (formulaire, connexion, profil) | Moyenne | 30 min |

---

## Tâches en collaboration (les deux ensemble)

| Tâche | Durée estimée |
|---|---|
| Test d'installation depuis zéro sur une machine propre | 30 min |
| Revue de code mutuelle (pull requests) | 1h |
| Tests d'intégration complets (scénarios utilisateur) | 1h |
| Mise à jour du fichier d'avancement (Flightphp-Avancement-20260712.md) | 30 min |
| Commits et push vers le dépôt Git | 30 min |

---

## Scénarios de test à valider

1. **Scénario vendeur :**
   - S'inscrire → Se connecter → Créer un client → Créer une commande → Voir ses commandes → Changer son mot de passe → Se déconnecter

2. **Scénario gestionnaire :**
   - Se connecter (compte manager) → Voir toutes les commandes → Annuler une commande → Voir le tableau de bord → Créer/modifier un article → Créer une catégorie

3. **Scénario sécurité :**
   - Tenter d'accéder à une page sans être connecté → Redirection vers login
   - Tenter d'accéder à une commande d'un autre vendeur → Erreur 403
   - Double soumission d'un formulaire → Rejet par token CSRF

---

## Ordre suggéré de la journée

**Matin (9h-12h) :**
- A : Créer les vues Articles et Catégories
- B : Créer les vues Clients (create, edit)
- Ensemble : Appliquer les middlewares et tester l'authentification

**Pause déjeuner (12h-13h)**

**Après-midi (13h-17h) :**
- A : Layout, CSS, messages flash, tests commandes et tableau de bord
- B : Tests CRUD articles/catégories, tests sécurité, maquettes
- Ensemble : Tests d'intégration, revue de code, mise à jour documentation

**Fin de journée (17h-18h) :**
- Ensemble : Commits, push, mise à jour avancement

---

## Livrables finaux attendus

- [ ] Toutes les vues créées et fonctionnelles
- [ ] Layout commun avec menu adapté au rôle
- [ ] CSS cohérent sur toutes les pages
- [ ] Tous les scénarios de test validés
- [ ] README complet et à jour
- [ ] Fichier d'avancement rempli avec les dates du 08/12/2026
- [ ] Dépôt Git propre avec commits lisible
- [ ] Test d'installation réussi
