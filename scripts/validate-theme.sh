#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
THEME_DIR="$ROOT_DIR/wp-content/themes/clinica-eterna"

cd "$ROOT_DIR"

echo 'Validando configuración de Docker...'
docker compose config >/dev/null
docker compose ps

if ! docker compose ps | grep -q 'healthy'; then
	echo 'La base de datos no figura como saludable.' >&2
	exit 1
fi

echo 'Validando respuesta HTTP...'
curl --fail --silent --show-error --head http://localhost:8080/ >/dev/null

echo 'Validando sintaxis PHP dentro del contenedor...'
docker compose exec -T wordpress sh -lc 'find /var/www/html/wp-content/themes/clinica-eterna -type f -name "*.php" -print0 | xargs -0 -n1 php -l'

if command -v node >/dev/null 2>&1; then
	echo 'Validando sintaxis JavaScript...'
	node --check "$THEME_DIR/assets/js/navigation.js"
fi

echo 'Validando espacios y conflictos de parche...'
git diff --check

echo 'Validación completada.'
