#!/bin/bash
BASE=http://localhost:8000/api/v1

echo "=== Test 1 : Liste des commandes ==="
curl -s -i "$BASE/commandes"
echo ""

echo "=== Test 2 : Lecture d'une commande (id=2) ==="
curl -s -i "$BASE/commandes/2"
echo ""

echo "=== Test 3 : Commande inexistante (404) ==="
curl -s -i "$BASE/commandes/99999"
echo ""

echo "=== Test 4 : Création d'une commande ==="
curl -s -i -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"client_id": 1, "utilisateur_id": 1, "total_ht": 100, "total_tva": 20, "total_ttc": 120, "statut": "en_cours"}'
echo ""

echo "=== Test 5 : Validation (400) - données invalides ==="
curl -s -i -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"client_id": "", "total_ht": -10, "statut": "statut_invalide"}'
echo ""

echo "=== Test 6 : Suppression d'une commande ==="
curl -s -i -X DELETE "$BASE/commandes/1"
echo ""
