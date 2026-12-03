#!/usr/bin/env bash
# Deja la app lista para usar: dependencias, estilos compilados, .env y base de datos con datos de ejemplo.
set -euo pipefail

composer install --no-interaction --prefer-dist --no-progress
npm ci --no-audit --no-fund
npm run build

[ -f .env ] || cp .env.example .env
if grep -q '^APP_KEY=$' .env; then php artisan key:generate; fi

# artisan serve no pasa la variable CODESPACES a la app; se guarda en .env (ver AppServiceProvider).
if [ -n "${CODESPACES:-}" ] && ! grep -q '^CODESPACES=' .env; then
  echo "CODESPACES=true" >> .env
fi

if [ ! -s database/database.sqlite ]; then
  touch database/database.sqlite
  php artisan migrate --seed --force
else
  php artisan migrate --force
fi
