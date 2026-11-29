#!/bin/bash
# Pruebas EV1 - 5 rutas CRUD
BASE="http://localhost:8000/api/solicitudes"

echo "=== 1) GET lista ==="
curl -s $BASE | jq

echo "=== 2) POST crear ==="
curl -s -X POST $BASE \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Test EV1","contacto":"test@example.com","formato":"Bolsa 5 kg","cantidad":3,"sector":"Sur"}' | jq

echo "=== 3) GET por id ==="
curl -s $BASE/1 | jq

echo "=== 4) PUT actualizar ==="
curl -s -X PUT $BASE/1 \
  -H "Content-Type: application/json" \
  -d '{"cantidad":7,"estado":"confirmada"}' | jq

echo "=== 5) DELETE ==="
curl -s -o /dev/null -w "HTTP %{http_code}\n" -X DELETE $BASE/1

echo "=== 6) POST inválido (cantidad 0) ==="
curl -s -X POST $BASE \
  -H "Content-Type: application/json" \
  -d '{"nombre":"","cantidad":0}' | jq