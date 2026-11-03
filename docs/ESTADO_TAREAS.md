# Estado de tareas

Este es el registro operativo para evitar volver a desarrollar una tarea ya terminada.

## Regla de uso

Antes de empezar una tarea, consulta esta tabla. Una tarea con estado `Completada` no se implementa de nuevo. Si aparece una necesidad nueva sobre esa tarea, se marca como `Reabierta`, se explica el cambio de alcance y se vuelve a registrar su cierre cuando termine.

Al completar una tarea, actualiza en el mismo cambio su estado, fecha, resumen, validaciones y archivos afectados. No basta con que el código exista: el cierre debe quedar reflejado aquí.

## Registro

| Identificador | Tarea | Estado | Fecha | Nota de cierre o siguiente paso |
| --- | --- | --- | --- | --- |
| DOC-001 | Definir regla de trazabilidad de tareas | Completada | 2026-11-03 | Regla añadida a `AGENTS.md`, `README.md` y `docs/BACKLOG_IMPLEMENTACION.md`; creado este registro. Validación: revisión de los documentos y enlaces internos. Archivos: `AGENTS.md`, `README.md`, `docs/BACKLOG_IMPLEMENTACION.md`, `docs/ESTADO_TAREAS.md`. |
| DOC-002 | Fijar Docker y `localhost:8080` como entorno de desarrollo y validación | Completada | 2026-11-03 | Documentados Docker Compose, el puerto canónico, los criterios mínimos de cierre y la protección de volúmenes. Validación real: `docker compose config` correcto; MariaDB saludable; WordPress activo en `0.0.0.0:8080->80`; `HEAD http://localhost:8080/` devuelve `HTTP 200 OK`. Archivos: `AGENTS.md`, `README.md`, `docs/BACKLOG_IMPLEMENTACION.md`, `docs/ESTADO_TAREAS.md`. |
| T-001 | Convertir el tema hijo en tema independiente | Completada | 2026-11-03 | Tema autónomo, sin referencias a Storefront/WooCommerce, con plantillas base. Validación: revisión de archivos y referencias; registrado en `CHANGELOG.md`. Archivos: `wp-content/themes/clinica-eterna/`, `CHANGELOG.md`. |
| T-002 | Reorganizar `functions.php` | Completada | 2026-11-03 | `functions.php` queda como punto de entrada y carga los siete módulos de `inc/`; se mantienen las capacidades, menús y estilos existentes sin activar funciones pendientes. Validación: `php -l` correcto en todos los PHP del tema; `docker compose config` correcto; servicios Docker activos con MariaDB saludable; `curl --fail http://localhost:8080/` devuelve respuesta HTTP correcta. Archivos: `wp-content/themes/clinica-eterna/functions.php`, `wp-content/themes/clinica-eterna/inc/`, `wp-content/themes/clinica-eterna/style.css`, `CHANGELOG.md`, `docs/ESTADO_TAREAS.md`. |
| T-003 | Configurar capacidades base del tema | Pendiente | — | — |
| T-004 | Crear sistema de design tokens | Pendiente | — | — |
| T-005 | Crear CSS base y sistema de carga | Pendiente | — | — |
| T-006 | Crear JavaScript de navegación móvil | Pendiente | — | — |
| T-007 | Implementar header reutilizable | Pendiente | — | — |
| T-008 | Implementar footer configurable | Pendiente | — | — |
| T-009 | Crear sistema de patrones de bloques | Pendiente | — | — |
| T-010 | Crear helpers de páginas, enlaces e imágenes | Pendiente | — | — |
| T-011 | Implementar Inicio | Pendiente | — | — |
| T-012 | Implementar Categorías de tratamientos | Pendiente | — | — |
| T-013 | Implementar Estética avanzada | Pendiente | — | — |
| T-014 | Implementar Medicina estética facial | Pendiente | — | — |
| T-015 | Implementar Medicina estética corporal | Pendiente | — | — |
| T-016 | Implementar Objetivos | Pendiente | — | — |
| T-017 | Implementar Regeneración y calidad de la piel | Pendiente | — | — |
| T-018 | Implementar Tecnología médica | Pendiente | — | — |
| T-019 | Implementar Tricología y medicina capilar | Pendiente | — | — |
| T-020 | Implementar About | Pendiente | — | — |
| T-021 | Implementar Contacto | Pendiente | — | — |
| T-022 | Implementar Blog | Pendiente | — | — |
| T-023 | Implementar entrada individual de blog | Pendiente | — | — |
| T-024 | Implementar FAQs | Pendiente | — | — |
| T-025 | Implementar Legal | Pendiente | — | — |
| T-026 | Preparar compatibilidad con Polylang | Pendiente | — | — |
| T-027 | Actualizar Docker y documentación local | Pendiente | — | — |
| T-028 | Actualizar empaquetado del tema | Pendiente | — | — |
| T-029 | Documentar migración a Arsys | Pendiente | — | — |
| T-030 | Crear flujo de actualización desde Figma | Pendiente | — | — |
| T-031 | Auditoría de accesibilidad | Pendiente | — | — |
| T-032 | Auditoría de rendimiento | Pendiente | — | — |
| T-033 | Pruebas finales de regresión | Pendiente | — | — |
