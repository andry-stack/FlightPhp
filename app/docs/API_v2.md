# API v2

## Routes

### GET /api/v2/commandes

Liste des commandes avec pagination et filtrage par statut.

**Paramètres de requête :**
- `page` (entier, optionnel) : Numéro de page (défaut: 1, minimum: 1)
- `limite` (entier, optionnel) : Nombre d'éléments par page (défaut: 10, entre 1 et 100)
- `statut` (string, optionnel) : Filtrer par statut (`en_attente`, `en_cours`, `payee`, `annulee`)

**Codes de retour :**
- 200 : Succès
- 400 : Paramètres invalides

**Exemple :**
```bash
curl http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=en_cours
```

**Réponse :**
```json
{
  "data": [
    {
      "id": 1,
      "client_id": 1,
      "utilisateur_id": 1,
      "date_commande": "2026-12-15 10:30:00",
      "total_ht": {
        "valeur": 100.0,
        "devise": "MGA"
      },
      "total_tva": {
        "valeur": 20.0,
        "devise": "MGA"
      },
      "total_ttc": {
        "valeur": 120.0,
        "devise": "MGA"
      },
      "statut": "en_cours"
    }
  ],
  "meta": {
    "page": 1,
    "limite": 5,
    "total": 10
  }
}
```

---

### GET /api/v2/commandes/{id}

Récupère une commande par son identifiant.

**Codes de retour :**
- 200 : Succès
- 404 : Commande non trouvée

**Exemple :**
```bash
curl http://localhost:8000/api/v2/commandes/1
```

**Réponse :**
```json
{
  "id": 1,
  "client_id": 1,
  "utilisateur_id": 1,
  "date_commande": "2026-12-15 10:30:00",
  "total_ht": {
    "valeur": 100.0,
    "devise": "MGA"
  },
  "total_tva": {
    "valeur": 20.0,
    "devise": "MGA"
  },
  "total_ttc": {
    "valeur": 120.0,
    "devise": "MGA"
  },
  "statut": "en_cours"
}
```

---

### POST /api/v2/commandes

Crée une nouvelle commande.

**Corps de la requête (JSON) :**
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

**Codes de retour :**
- 201 : Créé avec succès (en-tête `Location: /api/v2/commandes/{id}`)
- 400 : JSON invalide ou erreur de validation

**Exemple :**
```bash
curl -X POST http://localhost:8000/api/v2/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id": 1, "utilisateur_id": 1, "total_ht": 100, "total_tva": 20, "total_ttc": 120, "statut": "en_cours"}'
```

**Réponse :**
```json
{
  "id": 5,
  "client_id": 1,
  "utilisateur_id": 1,
  "date_commande": "2026-12-15 11:00:00",
  "total_ht": {
    "valeur": 100.0,
    "devise": "MGA"
  },
  "total_tva": {
    "valeur": 20.0,
    "devise": "MGA"
  },
  "total_ttc": {
    "valeur": 120.0,
    "devise": "MGA"
  },
  "statut": "en_cours"
}
```

**Erreur de validation :**
```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Erreur de validation",
    "champs": {
      "client_id": "client : obligatoire",
      "total_ht": "total_ht : entier positif attendu"
    }
  }
}
```

---

### PUT /api/v2/commandes/{id}

Modifie une commande existante.

**Corps de la requête (JSON) :**
```json
{
  "statut": "payee"
}
```

**Codes de retour :**
- 200 : Modifié avec succès
- 400 : JSON invalide ou erreur de validation
- 404 : Commande non trouvée

**Exemple :**
```bash
curl -X PUT http://localhost:8000/api/v2/commandes/1 \
  -H "Content-Type: application/json" \
  -d '{"statut": "payee"}'
```

**Réponse :**
```json
{
  "id": 1,
  "client_id": 1,
  "utilisateur_id": 1,
  "date_commande": "2026-12-15 10:30:00",
  "total_ht": {
    "valeur": 100.0,
    "devise": "MGA"
  },
  "total_tva": {
    "valeur": 20.0,
    "devise": "MGA"
  },
  "total_ttc": {
    "valeur": 120.0,
    "devise": "MGA"
  },
  "statut": "payee"
}
```

---

### DELETE /api/v2/commandes/{id}

Supprime une commande (soft delete).

**Codes de retour :**
- 204 : Supprimé avec succès (sans corps de réponse)
- 404 : Commande non trouvée

**Exemple :**
```bash
curl -X DELETE http://localhost:8000/api/v2/commandes/1
```

---

## Différences entre v1 et v2

| Élément | v1 | v2 |
|---------|----|----|
| **Champ email** | Présent dans la réponse | Supprimé (changement 1) |
| **Champ date** | `date_cmd` | `date_commande` (changement 2) |
| **Montant** | Nombre simple | Objet `{valeur, devise: "MGA"}` (changement 3) |
| **Pagination** | Pas de pagination native | Paramètres `page` et `limite` (changement 4) |
| **Enveloppe de réponse** | Tableau direct | `{data: [...], meta: {...}}` (changement 5) |
| **Filtre statut** | Non disponible | Paramètre `?statut=` (changement 6) |
| **Erreur 404** | Liste vide si non trouvé | Erreur 404 explicite |
| **Format d'erreur** | `{ "erreur": "message" }` | `{ "erreur": { "code", "message", "champs" } }` |
| **ID** | Peut être string | Toujours entier |

### Justification des changements

**Changement 1 (suppression email) :** Changement cassant (breaking change) - concerne la structure des données.

**Changement 2 (renommage date_cmd → date_commande) :** Changement cassant (breaking change) - concerne le nom d'un champ existant.

**Changement 3 (montant en objet) :** Changement cassant (breaking change) - concerne le type d'un champ existant.

**Changement 4 (pagination page/limite) :** Changement non cassant (additive) - ajoute de nouvelles fonctionnalités sans modifier le comportement existant.

**Changement 5 (enveloppe data/meta) :** Changement cassant (breaking change) - modifie la structure de la réponse de liste.

**Changement 6 (filtre statut) :** Changement non cassant (additive) - ajoute une nouvelle fonctionnalité de filtrage.
