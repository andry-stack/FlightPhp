#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/../.."

php init_db.php >/tmp/fp_init.log 2>&1
COOKIE=$(mktemp)
php -S 127.0.0.1:8085 -t public >/tmp/fp_server.log 2>&1 &
PID=$!
cleanup(){ kill "$PID" >/dev/null 2>&1 || true; rm -f "$COOKIE"; }
trap cleanup EXIT
sleep 1

LOGIN_PAGE=$(curl -s -c "$COOKIE" http://127.0.0.1:8085/login)
LOGIN_TOKEN=$(printf '%s' "$LOGIN_PAGE" | grep -oP 'name="csrf_token" value="\K[^"]+')

LOGIN_HEADERS=$(curl -s -i -b "$COOKIE" -c "$COOKIE" -X POST -d "csrf_token=$LOGIN_TOKEN&email=manager@quincaillerie.com&password=password123" http://127.0.0.1:8085/login)
printf '%s' "$LOGIN_HEADERS" | grep -q "HTTP/1.1 302"

ORDER_CREATE_PAGE=$(curl -s -b "$COOKIE" -c "$COOKIE" http://127.0.0.1:8085/orders/create)
ORDER_TOKEN=$(printf '%s' "$ORDER_CREATE_PAGE" | grep -oP 'name="csrf_token" value="\K[^"]+')

CLIENT_ID=$(sqlite3 database.sqlite "SELECT id FROM clients ORDER BY id LIMIT 1;")
ARTICLE_ID=$(sqlite3 database.sqlite "SELECT id FROM articles WHERE stock > 1 ORDER BY id LIMIT 1;")
STOCK_BEFORE=$(sqlite3 database.sqlite "SELECT stock FROM articles WHERE id=$ARTICLE_ID;")

ORDER_CREATE_HEADERS=$(curl -s -i -b "$COOKIE" -c "$COOKIE" -X POST \
  --data-urlencode "csrf_token=$ORDER_TOKEN" \
  --data-urlencode "client_id=$CLIENT_ID" \
  --data-urlencode "articles[]=$ARTICLE_ID" \
  --data-urlencode "quantites[$ARTICLE_ID]=1" \
  http://127.0.0.1:8085/orders/create)

ORDER_LOCATION=$(printf '%s' "$ORDER_CREATE_HEADERS" | awk '/^Location:/ {print $2}' | tr -d '\r')
ORDER_ID=$(printf '%s' "$ORDER_LOCATION" | grep -oE '[0-9]+$')
STOCK_AFTER_CREATE=$(sqlite3 database.sqlite "SELECT stock FROM articles WHERE id=$ARTICLE_ID;")

ORDER_SHOW=$(curl -s -b "$COOKIE" -c "$COOKIE" "http://127.0.0.1:8085/orders/$ORDER_ID")
CANCEL_TOKEN=$(printf '%s' "$ORDER_SHOW" | grep -oP 'name="csrf_token" value="\K[^"]+' | head -n1)

CANCEL_HEADERS=$(curl -s -i -b "$COOKIE" -c "$COOKIE" -X POST --data-urlencode "csrf_token=$CANCEL_TOKEN" "http://127.0.0.1:8085/orders/$ORDER_ID/cancel")
printf '%s' "$CANCEL_HEADERS" | grep -q "HTTP/1.1 302"

STOCK_AFTER_CANCEL=$(sqlite3 database.sqlite "SELECT stock FROM articles WHERE id=$ARTICLE_ID;")
ORDER_STATUS=$(sqlite3 database.sqlite "SELECT statut FROM commandes WHERE id=$ORDER_ID;")

DASHBOARD_CODE=$(curl -s -o /tmp/fp_dashboard.html -w "%{http_code}" -b "$COOKIE" http://127.0.0.1:8085/dashboard)
grep -q "Top 10 articles" /tmp/fp_dashboard.html

echo "LOGIN=OK"
echo "ORDER_ID=$ORDER_ID"
echo "STOCK_BEFORE=$STOCK_BEFORE"
echo "STOCK_AFTER_CREATE=$STOCK_AFTER_CREATE"
echo "STOCK_AFTER_CANCEL=$STOCK_AFTER_CANCEL"
echo "ORDER_STATUS=$ORDER_STATUS"
echo "DASHBOARD_HTTP=$DASHBOARD_CODE"
echo "DASHBOARD_CONTENT=OK"
