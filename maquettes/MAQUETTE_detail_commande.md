# Maquette : Détail d'une commande

**Auteur :** andry-stack (ETU 4371)  
**Date :** 07/12/2026

## Description
Page affichant le détail complet d'une commande avec ses articles.

## Éléments

### En-tête
- Titre : "Commande #123"
- Bouton : "← Retour à la liste"
- Bouton : "Annuler la commande" (rouge, visible seulement si statut = en cours et rôle = manager/admin)

### Carte : Informations
- Date (format JJ/MM/AAAA HH:MM)
- Statut (badge coloré)
- Client (Nom Prénom, Email, Téléphone)
- Vendeur (Nom Prénom)

### Carte : Articles
Tableau avec colonnes :
- Référence
- Article
- Quantité
- Prix unitaire HT
- Total HT

### Totaux
- Total HT
- TVA (20%)
- Total TTC (en vert, plus grand)

## Couleurs
- Vert principal : #4CAF50
- Badge En cours : jaune (#fff3cd)
- Badge Payée : vert (#d4edda)
- Badge Annulée : rouge (#f8d7da)
- Bouton annuler : rouge (#f44336)

## Notes
- Confirmation avant annulation ("Annuler cette commande ? Le stock sera restauré.")
- Les vendeurs ne peuvent voir que leurs propres commandes
