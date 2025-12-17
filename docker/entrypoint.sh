#!/usr/bin/env sh
set -eu

if [ ! -f .env ]; then
  cp .env.example .env
fi

# APP_KEY
if [ -z "${APP_KEY:-}" ]; then
  php artisan key:generate --force
fi

DB_CONNECTION="${DB_CONNECTION:-sqlite}"

if [ "$DB_CONNECTION" = "sqlite" ]; then
  DB_DATABASE="${DB_DATABASE:-database/database.sqlite}"
  if [ "$DB_DATABASE" = ":memory:" ]; then
    :
  else
    mkdir -p "$(dirname "$DB_DATABASE")"
    [ -f "$DB_DATABASE" ] || touch "$DB_DATABASE"
  fi
else
  DB_HOST="${DB_HOST:-db}"
  DB_PORT="${DB_PORT:-5432}"

  echo "Waiting for database at ${DB_HOST}:${DB_PORT}..."
  i=0
  while ! php -r '[$h,$p]=[$_ENV["DB_HOST"]??getenv("DB_HOST"), (int)($_ENV["DB_PORT"]??getenv("DB_PORT")?:5432)]; $s=@fsockopen($h,$p,$e,$s2,1); if($s){fclose($s); exit(0);} exit(1);'; do
    i=$((i+1))
    if [ "$i" -ge 60 ]; then
      echo "Database not reachable after 60s"
      exit 1
    fi
    sleep 1
  done
fi

php artisan migrate --force --seed

exec "$@"

