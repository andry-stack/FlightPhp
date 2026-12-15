# API v1 - Commandes

**Base URL :** `http://localhost:8000/api/v1`

**Statut :** Déprécié (voir headers HTTP)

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
{"erreur": "Commande introuvable"}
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
  "utilisateur_id": 2,
  "total_ht": 50,
  "total_tva": 10,
  "total_ttc": 60,
  "statut": "en_cours"
}
```

**Réponse :** 201 Created
```json
{"id": 8}
```

**Headers :** `Location: /api/v1/commandes/8`

**Erreur :** 400 Bad Request
```json
{"erreur": "client_id : obligatoire et doit être un entier, total_ht : entier positif attendu"}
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
{"message": "Commande modifiée"}
```

**Erreur :** 404 Not Found
```json
{"erreur": "Commande introuvable"}
```

### Supprimer une commande
```
DELETE /commandes/{id}
```

**Réponse :** 204 No Content

**Erreur :** 404 Not Found
```json
{"erreur": "Commande introuvable"}
```

## Codes HTTP

- `200` : OK
- `201` : Created
- `204` : No Content
- `400` : Bad Request (validation)
- `404` : Not Found
- `500` : Internal Server Error

## Headers de dépréciation

Toutes les réponses de l'API v1 incluent :
- `Deprecation: true`
- `Sunset: Sun, 31 Dec 2026 23:59:59 GMT`
- `Link: </api/v2/commandes>; rel="successor-version"`

