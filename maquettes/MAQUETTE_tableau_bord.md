# Maquette : Tableau de bord

**Auteur :** andry-stack (ETU 4371)  
**Date :** 07/12/2026

## Description
Page d'accueil avec les statistiques de ventes et indicateurs clés.

## Éléments

### En-tête
- Titre : "Tableau de bord"

### Cartes de statistiques (grille 3 colonnes)
1. **Ventes du jour**
   - Valeur : Total TTC en euros
   - Sous-titre : X commande(s)

2. **Ventes du mois**
   - Valeur : Total TTC en euros
   - Sous-titre : X commande(s)

3. **Articles en stock bas**
   - Valeur : Nombre d'articles
   - Sous-titre : "À réapprovisionner"
   - Couleur : rouge si > 0

### Graphiques (grille 2 colonnes)

1. **Top 10 articles les plus vendus**
   - Graphique à barres
   - Axe X : Noms des articles (tronqués à 20 caractères)
   - Axe Y : Quantité vendue

2. **Ventes du mois (HT vs TTC)**
   - Graphique à barres
   - Deux barres : HT et TTC
   - Couleurs : bleu pour HT, vert pour TTC

### Liste : Stock bas
Tableau avec colonnes :
- Référence
- Article
- Stock actuel (en rouge si bas)
- Stock minimum

État vide : "Aucun article en stock bas"

### Liste : Commandes récentes
Tableau avec colonnes :
- Date
- Client
- Total TTC
- Statut

État vide : "Aucune commande récente"

## Couleurs
- Vert principal : #4CAF50
- Bleu secondaire : #2196F3
- Rouge alerte : #d32f2f
- Fond cartes : blanc avec ombre légère

## Notes
- Les vendeurs ne voient que leurs propres commandes dans la liste récente
- Graphiques utilisés Chart.js
