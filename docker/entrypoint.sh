#!/bin/sh
set -e

intentos=0
until php artisan migrate --force; do
  intentos=$((intentos+1))
  if [ "$intentos" -ge 10 ]; then
    echo "[entrypoint] No se pudo conectar con la base de datos"
    exit 1
  fi
  echo "[entrypoint] Base de datos no disponible, reintento en 3 s..."
  sleep 3
done

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
