#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"

if ! command -v docker >/dev/null 2>&1 || ! docker compose version >/dev/null 2>&1; then
	echo 'Se necesita Docker con el comando docker compose disponible desde WSL.' >&2
	exit 1
fi

if [[ ! -f "$ROOT_DIR/.env" ]]; then
	cp "$ROOT_DIR/.env.example" "$ROOT_DIR/.env"
	echo 'Se creó .env con credenciales locales de ejemplo.'
fi

docker compose -f "$ROOT_DIR/docker-compose.yml" --project-directory "$ROOT_DIR" up -d
WEB_PORT="$(sed -n 's/^WEB_PORT=//p' "$ROOT_DIR/.env" | head -n 1)"
WEB_PORT="${WEB_PORT:-8080}"
echo "WordPress está iniciando en http://localhost:$WEB_PORT"
echo 'Completa el asistente de instalación en el navegador.'
