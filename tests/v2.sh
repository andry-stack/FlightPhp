#!/bin/bash
BASE=http://localhost:8000/api/v2

echo "=== Test 1 : Liste des commandes (v2 avec enveloppe data/meta) ==="
curl -s -i "$BASE/commandes"
echo ""

echo "=== Test 2 : Liste avec pagination (page=1&limite=5) ==="
curl -s -i "$BASE/commandes?page=1&limite=5"
echo ""

echo "=== Test 3 : Liste avec filtre statut (statut=payee) ==="
curl -s -i "$BASE/commandes?statut=payee"
echo ""

echo "=== Test 4 : Lecture d'une commande (id=1) ==="
curl -s -i "$BASE/commandes/1"
echo ""

echo "=== Test 5 : Commande inexistante (404) ==="
curl -s -i "$BASE/commandes/99999"
echo ""

echo "=== Test 6 : Création d'une commande ==="
curl -s -i -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"client_id": 1, "utilisateur_id": 1, "total_ht": 100, "total_tva": 20, "total_ttc": 120, "statut": "en_cours"}'
echo ""

echo "=== Test 7 : Validation (400) - données invalides ==="
curl -s -i -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"client_id": "", "total_ht": -10, "statut": "statut_invalide"}'
echo ""

echo "=== Test 8 : Suppression d'une commande ==="
curl -s -i -X DELETE "$BASE/commandes/1"
echo ""
