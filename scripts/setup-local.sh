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
echo 'WordPress está iniciando en http://localhost:8080'
echo 'Completa el asistente de instalación en el navegador.'
