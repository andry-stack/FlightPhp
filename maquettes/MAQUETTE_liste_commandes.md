# Maquette : Liste des commandes

**Auteur :** andry-stack (ETU 4371)  
**Date :** 07/12/2026

## Description
Page listant toutes les commandes avec pagination et filtres.

## Éléments

### En-tête
- Titre : "Commandes"
- Bouton : "Nouvelle commande" (vert, à droite)

### Filtres (optionnel)
- Barre de recherche par client
- Filtre par statut (En cours, Payée, Annulée)
- Filtre par date

### Tableau
Colonnes :
- Date (format JJ/MM/AAAA HH:MM)
- Client (Nom Prénom)
- Vendeur (Nom Prénom)
- Total TTC (formaté)
- Statut (badge coloré)
- Actions (Voir)

### Pagination
- Numéros de page
- "Page X sur Y (Z commandes)"

### États
- Liste vide : "Aucune commande"
- Résultats de recherche vides : "Aucun résultat pour..."

## Couleurs
- Vert principal : #4CAF50
- Badge En cours : jaune (#fff3cd)
- Badge Payée : vert (#d4edda)
- Badge Annulée : rouge (#f8d7da)

## Notes
- Les vendeurs ne voient que leurs propres commandes
- Les gestionnaires et admins voient toutes les commandes
