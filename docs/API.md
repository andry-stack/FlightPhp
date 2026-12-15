# API REST - Commandes

**Base URL :** `http://localhost:8000/api`

## Versions disponibles

| Version | URL | Statut | Date de dépréciation | Date de retrait (Sunset) |
|---------|-----|--------|---------------------|--------------------------|
| v1 | `/api/v1` | Déprécié | Immédiat | 31 déc 2026 |
| v2 | `/api/v2` | Stable | - | - |

## Calendrier

- **Dépréciation v1 :** Immédiat (header `Deprecation: true`)
- **Sunset v1 :** 31 décembre 2026 (header `Sunset: Sun, 31 Dec 2026 23:59:59 GMT`)
- **Version successeur :** v2 (header `Link: </api/v2/commandes>; rel="successor-version"`)

---

# API v1 - Commandes (Déprécié)

**Base URL :** `http://localhost:8000/api/v1`

## Endpoints

### Lister toutes les commandes
```
GET /commandes
```

**Réponse :** 200 OK
```json
[
  {
    "id": 1,
    "client_id": 1,
    "utilisateur_id": 2,
    "date_commande": "2026-12-01 10:30:00",
    "total_ht": 39.8,
    "total_tva": 7.96,
    "total_ttc": 47.76,
    "statut": "payee",
    "notes": null
  }
]
```

### Lire une commande
```
GET /commandes/{id}
```

**Réponse :** 200 OK
```json
{
  "id": 1,
  "client_id": 1,
  "utilisateur_id": 2,
  "date_commande": "2026-12-01 10:30:00",
  "total_ht": 39.8,
  "total_tva": 7.96,
  "total_ttc": 47.76,
  "statut": "payee",
  "notes": null
}
```

**Erreur :** 404 Not Found
```json
{
  "erreur": "Commande introuvable"
}
```

### Créer une commande
```
POST /commandes
Content-Type: application/json
```

**Corps :**
```json
{
  "client_id": 1,
  "utilisateur_id": 1,
  "total_ht": 100,
  "total_tva": 20,
  "total_ttc": 120,
  "statut": "en_cours"
}
```

**Réponse :** 201 Created
```json
{
  "id": 9
}
```

**Header :** `Location: /api/v1/commandes/9`

**Erreur :** 400 Bad Request
```json
{
  "erreur": "client_id : client : obligatoire, total_ht : total_ht : entier positif attendu"
}
```

### Modifier une commande
```
PUT /commandes/{id}
Content-Type: application/json
```

**Corps :**
```json
{
  "statut": "payee"
}
```

**Réponse :** 200 OK
```json
{
  "message": "Commande modifiée"
}
```

**Erreur :** 404 Not Found
```json
{
  "erreur": "Commande introuvable"
}
```

### Supprimer une commande
```
DELETE /commandes/{id}
```

**Réponse :** 204 No Content

**Erreur :** 404 Not Found
```json
{
  "erreur": "Commande introuvable"
}
```

## Codes HTTP

| Code | Signification | Quand utilisé |
|------|--------------|---------------|
| 200 | OK | Lecture, modification réussie |
| 201 | Created | Création réussie |
| 204 | No Content | Suppression réussie |
| 400 | Bad Request | Données invalides |
| 404 | Not Found | Ressource introuvable |
| 500 | Internal Server Error | Erreur serveur |

## Format d'erreur v1

```json
{
  "erreur": "message d'erreur"
}
```

## Headers de dépréciation

Toutes les réponses v1 incluent :
- `Deprecation: true`
- `Sunset: Sun, 31 Dec 2026 23:59:59 GMT`
- `Link: </api/v2/commandes>; rel="successor-version"`

---

# API v2 - Commandes (Stable)

**Base URL :** `http://localhost:8000/api/v2`

## Endpoints

### Lister toutes les commandes (avec pagination et filtre)
```
GET /commandes?page=1&limite=10&statut=payee
```

**Paramètres :**
- `page` (optionnel) : Numéro de page (défaut: 1)
- `limite` (optionnel) : Nombre par page (1-100, défaut: 10)
- `statut` (optionnel) : Filtrer par statut (`en_attente`, `en_cours`, `payee`, `annulee`)

**Réponse :** 200 OK
```json
{
  "data": [
    {
      "id": 1,
      "client_id": 1,
      "utilisateur_id": 2,
      "date_commande": "2026-12-01 10:30:00",
      "total_ht": {
        "valeur": 39.8,
        "devise": "MGA"
      },
      "total_tva": {
        "valeur": 7.96,
        "devise": "MGA"
      },
      "total_ttc": {
        "valeur": 47.76,
        "devise": "MGA"
      },
      "statut": "payee",
      "notes": null
    }
  ],
  "meta": {
    "page": 1,
    "limite": 10,
    "total": 8
  }
}
```

### Lire une commande
```
GET /commandes/{id}
```

**Réponse :** 200 OK
```json
{
  "id": 1,
  "client_id": 1,
  "utilisateur_id": 2,
  "date_commande": "2026-12-01 10:30:00",
  "total_ht": {
    "valeur": 39.8,
    "devise": "MGA"
  },
  "total_tva": {
    "valeur": 7.96,
    "devise": "MGA"
  },
  "total_ttc": {
    "valeur": 47.76,
    "devise": "MGA"
  },
  "statut": "payee",
  "notes": null
}
```

**Erreur :** 404 Not Found
```json
{
  "erreur": {
    "code": "NOT_FOUND",
    "message": "Commande non trouvée",
    "champs": {
      "id": "Commande non trouvée"
    }
  }
}
```

### Créer une commande
```
POST /commandes
Content-Type: application/json
```

**Corps :**
```json
{
  "client_id": 1,
  "utilisateur_id": 1,
  "total_ht": 100,
  "total_tva": 20,
  "total_ttc": 120,
  "statut": "en_cours"
}
```

**Réponse :** 201 Created
```json
{
  "id": 13,
  "client_id": 1,
  "utilisateur_id": 1,
  "date_commande": "2026-12-15 07:55:31",
  "total_ht": {
    "valeur": 100,
    "devise": "MGA"
  },
  "total_tva": {
    "valeur": 20,
    "devise": "MGA"
  },
  "total_ttc": {
    "valeur": 120,
    "devise": "MGA"
  },
  "statut": "en_cours",
  "notes": null
}
```

**Header :** `Location: /api/v2/commandes/13`

**Erreur :** 400 Bad Request
```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Erreur de validation",
    "champs": {
      "client_id": "client : obligatoire",
      "total_ht": "total_ht : entier positif attendu",
      "statut": "statut : valeur non autorisée (en_attente, en_cours, payee, annulee)"
    }
  }
}
```

### Modifier une commande
```
PUT /commandes/{id}
Content-Type: application/json
```

**Corps :**
```json
{
  "statut": "payee"
}
```

**Réponse :** 200 OK
```json
{
  "message": "Commande modifiée"
}
```

### Supprimer une commande
```
DELETE /commandes/{id}
```

**Réponse :** 204 No Content

## Codes HTTP

| Code | Signification | Quand utilisé |
|------|--------------|---------------|
| 200 | OK | Lecture, modification réussie |
| 201 | Created | Création réussie |
| 204 | No Content | Suppression réussie |
| 400 | Bad Request | Données invalides |
| 404 | Not Found | Ressource introuvable |

## Format d'erreur v2

```json
{
  "erreur": {
    "code": "VALIDATION | NOT_FOUND",
    "message": "message d'erreur",
    "champs": {
      "champ": "message spécifique"
    }
  }
}
```

---

# Différences entre v1 et v2

| Changement | v1 | v2 | Type |
|------------|----|----|------|
| Structure de liste | Tableau direct | Enveloppe `{data: [], meta: {}}` | Cassant |
| Montants | Nombres décimaux | Objets `{valeur, devise: "MGA"}` | Cassant |
| Pagination | Non disponible | `page` et `limite` | Compatible |
| Filtre statut | Non disponible | `?statut=` | Compatible |
| Format d'erreur | `{erreur: "message"}` | `{erreur: {code, message, champs}}` | Cassant |

---

# Conseil de migration v1 → v2

Pour migrer votre client de v1 vers v2 :
1. Remplacez l'URL de base `/api/v1` par `/api/v2`
2. Adaptez votre code pour lire les données dans `data` au lieu du tableau racine
3. Transformez les montants de nombres en objets `{valeur, devise}`
4. Mettez à jour le traitement des erreurs pour le nouveau format imbriqué
5. Utilisez les paramètres `page` et `limite` pour la pagination si nécessaire
