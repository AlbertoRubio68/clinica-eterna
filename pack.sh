#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
THEME_DIR="$ROOT_DIR/wp-content/themes/clinica-eterna"
STYLE_FILE="$THEME_DIR/style.css"

if [[ ! -f "$STYLE_FILE" ]]; then
	echo "No se encuentra el tema hijo en $THEME_DIR" >&2
	exit 1
fi

if ! command -v zip >/dev/null 2>&1; then
	echo 'Se necesita el comando zip para crear el paquete.' >&2
	exit 1
fi

VERSION="$(sed -n 's/^Version:[[:space:]]*//p' "$STYLE_FILE" | head -n 1 | tr -d '\r')"
if [[ -z "$VERSION" ]]; then
	echo 'No se pudo leer Version desde la cabecera de style.css.' >&2
	exit 1
fi

OUTPUT_FILE="${1:-$ROOT_DIR/dist/clinica-eterna-$VERSION.zip}"
if [[ "$OUTPUT_FILE" != /* ]]; then
	OUTPUT_FILE="$ROOT_DIR/$OUTPUT_FILE"
fi
mkdir -p "$(dirname -- "$OUTPUT_FILE")"
rm -f -- "$OUTPUT_FILE"

(cd "$ROOT_DIR/wp-content/themes" && zip -qr "$OUTPUT_FILE" clinica-eterna \
	-x 'clinica-eterna/.DS_Store' 'clinica-eterna/*/.DS_Store' \
	-x 'clinica-eterna/Thumbs.db' 'clinica-eterna/*/Thumbs.db' \
	-x '*Zone.Identifier' '*.Identifier' '*.tmp' '*.bak')
echo "ZIP creado: $OUTPUT_FILE"
