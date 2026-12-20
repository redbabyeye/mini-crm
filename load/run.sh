#!/bin/sh
# From the repository root, Docker + POSIX shell.
set -eu
network="crm-load-$$"
db="load-db-$$"
api="load-api-$$"
out=${1:-load/results}
mkdir -p "$out"
docker build -t "crm-load:$$" .
docker network create "$network" >/dev/null
cleanup() {
  docker rm -fv "$api" "$db" >/dev/null 2>&1 || true
  docker network rm "$network" >/dev/null
}
trap cleanup EXIT
docker run -d --name "$db" --network "$network" -e POSTGRES_DB=crm_perf \
  -e POSTGRES_USER=mini_crm -e POSTGRES_PASSWORD=perf postgres:17-alpine
sql() { docker exec -i "$db" psql -X -A -t -v ON_ERROR_STOP=1 -U mini_crm -d crm_perf; }
for i in $(seq 1 60); do
  if docker exec "$db" pg_isready -h 127.0.0.1 -U mini_crm -d crm_perf; then break; fi
  sleep 1
done
docker run -d --name "$api" --network "$network" --network-alias crm-perf \
  -e DB_CONNECTION=pgsql -e DB_HOST="$db" -e DB_DATABASE=crm_perf -e DB_USERNAME=mini_crm \
  -e DB_PASSWORD=perf -e ANNA_PASSWORD=perf -e IVAN_PASSWORD=perf -e CACHE_STORE=array "crm-load:$$"
for i in $(seq 1 60); do
  if docker exec "$api" php -r 'exit(@file_get_contents("http://127.0.0.1:8000/api/health") === false);'; then break; fi
  sleep 1
done
# Only the disposable container is modified. Restore the exact index definition.
index=$(echo "SELECT indexdef FROM pg_indexes WHERE indexname='deals_won_closed'" | sql)
test -n "$index"
echo "DROP INDEX deals_won_closed" | sql
sql < load/seed.sql
for phase in before after; do
  if [ "$phase" = after ]; then echo "$index" | sql; fi
  for i in 1 2 3 4; do sql < load/profile.sql; done > "$out/$phase.txt"
  docker run --rm --network "$network" -i grafana/k6:1.0.0 run -q -e RUN="$phase" - \
    < load/sales.js > "$out/$phase.csv"
  cat "$out/$phase.csv"
done
