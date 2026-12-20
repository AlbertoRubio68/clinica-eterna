# Clínica ETERNA

WordPress con el tema clásico independiente `clinica-eterna`, versión 3.3.104.

## Estado vigente

El [índice actual](docs/ESTADO_ACTUAL.md) recoge arquitectura, diseño por página y decisiones confirmadas. About usa v6; catálogos y contenido editorial, v5. La web funciona en ES/CA y móvil, conserva las fotos originales y no añade fondos oscuros ni sombras. No generar ZIP salvo petición ni desplegar directamente a producción.

## Desarrollo local

Se utiliza Docker Compose con WSL2. Copiar `.env.example` a `.env` solo en una instalación nueva, ejecutar `./scripts/setup-local.sh` o `docker compose up -d`, y abrir [localhost:8080](http://localhost:8080/). Activar el tema independiente desde wp-admin. Conservar la base de datos actual si ya existe: páginas, bloques, traducciones, menús, widgets y ajustes se guardan en WordPress.

Polylang gestiona castellano y catalán. FAZ Cookie Manager gestiona las preferencias; sus ajustes e inventario quedan fuera del tema. Configurar ambos según [la guía de migración](docs/MIGRACION_ARSYS.md). Los destinos de reserva, tarjeta regalo y Skin Lab se configuran en [Integraciones ETERNA](docs/INTEGRACIONES.md).

Antes de cerrar cambios: `docker compose config`, `docker compose ps` con MariaDB saludable y WordPress activo, y HTTP correcto en localhost. Registrar los bloqueos reales si alguno falla. Para detener: `docker compose down`; para arrancar: `docker compose up -d`. No ejecutar `docker compose down -v`, porque elimina los datos locales.

## Mantenimiento y generadores

Las visitas públicas no actualizan contenido. Usar **Herramientas → Mantenimiento ETERNA** para revisar y aplicar lotes de 20, con copias y revisiones. CLI: `wp eterna maintain` muestra la vista previa; `wp eterna maintain --apply --user=<administrador>` aplica el recorrido expresamente autorizado. `--dry-run` prevalece sobre `--apply`.

Los scripts antiguos son bootstrap histórico y no sincronizan el Figma actual. Muestran vista previa por defecto. `populate-figma-pages.php` exige `--apply` y uno de `--v3`, `--v4`, `--home-only` o `--bootstrap`; `--force` permite sustituir el contenido seleccionado, con copia. Los modos v3/v4 conservan sus alcances históricos y no equivalen a importar v5/v6. Menús y widgets editados se conservan. Los contenidos nuevos se crean como borrador salvo `--publish-new`. `create-pages.php` conserva título, estado, contenido y plantilla de páginas existentes.

Ejemplo en una instalación vacía: `docker compose exec -T wordpress php -f /dev/stdin -- --apply < scripts/create-pages.php`. Revisar y publicar los borradores desde WordPress. Para navegar o comparar referencias actuales, consultar [Flujo Figma](docs/FLUJO_FIGMA.md).

## Pruebas aisladas

Desde la raíz, con PHP CLI, sin cargar WordPress ni modificar la BD:

```sh
php scripts/tests/maintenance-test.php
php scripts/tests/generators-test.php
php scripts/tests/create-pages-test.php
```

## Empaquetado opcional

Solo si se solicita un paquete, `./pack.sh` genera el ZIP del tema. No incluye contenido, plugins ni ajustes de WordPress. Incrementar `Version` en style.css y actualizar CHANGELOG en cada cambio desplegable.

## Documentación

- [Estado de tareas](docs/ESTADO_TAREAS.md): registro operativo único.
- [Definición de producto](docs/DEFINICION_PRODUCTO.md): decisiones y alcance.
- [Reglas del proyecto](AGENTS.md): implementación y validación.
- [Correcciones de auditoría](docs/CORRECCIONES_AUDITORIA_2026-12-10.md): resultados y límites de la versión 3.3.89.
