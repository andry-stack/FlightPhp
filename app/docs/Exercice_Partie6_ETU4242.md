# Exercice Partie 6 - ETU 4242

## Classification des changements 1, 2, 3

### Changement 1 : Suppression du champ email
**Type :** Changement cassant (breaking change)
**Justification :** Ce changement supprime un champ existant de la réponse, ce qui break toute application cliente qui utilise ce champ.

### Changement 2 : Renommage `date_cmd` → `date_commande`
**Type :** Changement cassant (breaking change)
**Justification :** Ce changement modifie le nom d'un champ existant, rendant inutilisable tout code client qui accède à ce champ par son ancien nom.

### Changement 3 : Montant transformé en objet `{valeur, devise: "MGA"}`
**Type :** Changement cassant (breaking change)
**Justification :** Ce changement modifie le type de données d'un champ existant (nombre → objet), ce qui empêche les clients de lire directement la valeur comme un nombre.

---

## Questions de réflexion - Partie 7

### Question 1 : Pourquoi le SQL n'est-il pas dupliqué entre v1 et v2 ?

Le SQL n'est pas dupliqué parce que les deux versions de l'API utilisent le même modèle (`OrderModel`). La logique d'accès aux données est centralisée dans le modèle, et les contrôleurs v1 et v2 appellent les mêmes méthodes du modèle (`lister`, `trouver`, `creer`, etc.). Les différences entre v1 et v2 sont uniquement au niveau de la présentation des données (présentateurs) et de la structure des réponses, pas au niveau de l'accès aux données.

### Question 2 : Où modifier une nouvelle règle de validation ?

Une nouvelle règle de validation doit être ajoutée dans la méthode `valider()` de `OrderModel`. Cette méthode est partagée entre :
- Le formulaire web (contrôleur web)
- L'API v1 (via `CommandeControllerV1`)
- L'API v2 (via `CommandeControllerV2`)

En modifiant la règle à un seul endroit (le modèle), elle s'applique automatiquement à tous les endroits où la commande est créée ou modifiée, garantissant la cohérence des données.

### Question 3 : Pourquoi est-il possible de modifier le modèle sans casser la v1 ?

Il est possible de modifier le modèle sans casser la v1 parce que :
1. Les signatures des méthodes du modèle ont été figées dès la séance 0 (partie 1 du TP)
2. Les changements faits dans le modèle pour la v2 (pagination, filtre statut) sont des ajouts de paramètres optionnels avec des valeurs par défaut
3. L'appel de `lister()` sans paramètres (comme le fait la v1) fonctionne toujours car les paramètres ont des valeurs par défaut (`null` pour statut et limite, `0` pour décalage)
4. Le test de non-régression (`tests/v1.sh`) permet de vérifier que la v1 continue de fonctionner identiquement après chaque modification du modèle

Cette séparation des responsabilités (modèle ≠ présentation) permet d'évoluer l'API sans briser les clients existants.
