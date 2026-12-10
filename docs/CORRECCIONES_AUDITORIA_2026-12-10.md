# Correcciones de auditoría — 10 de diciembre de 2026

Implementación aplicada al tema local **3.3.89**. Alcance autorizado: AUD-001, 002, 003, 004, 009, 011, 012, 013, 015, 016 y 018. No se ha generado ZIP ni publicado en producción. La auditoría inicial se conserva como evidencia histórica.

## Cambios

| Hallazgo | Resultado local |
| --- | --- |
| AUD-001 | Retiradas de init. Mantenimiento explícito desde Herramientas o CLI, por lotes de 20, con vista previa, permisos, nonce, bloqueo, hashes, copias y revisiones. Protege ediciones simultáneas y aborta si falla la copia. |
| AUD-002 | picture selecciona la variante del tamaño de pantalla; dimensiones en todas las imágenes del tema, hero prioritario y carga diferida debajo. Se conservan las fotos originales y los bloques editables. |
| AUD-003 | Omitidos campos desconocidos e instrucciones internas en las ocho URLs legales, siguiendo «si no tienes datos no lo pongas». No se inventan titular, NIF, fechas ni condiciones. La revisión de datos legales continúa pendiente. |
| AUD-004 | URL central https://eternaskinlab.com/, editable en Integraciones ETERNA. Corregidos cabecera, pie y CTA de Inicio/About, incluido «Consulta els productes». |
| AUD-009 | Declarados WordPress 6.7 y PHP 8.0 como mínimos técnicos. Lint con PHP 8.3.37 y comprobación en el WordPress local; no se ha probado una matriz de versiones mínimas. |
| AUD-011 | AGENTS, producto, README e índice actual conciliados; documentos antiguos marcados como históricos. Una fila por identificador, sin perder el historial del logo. |
| AUD-012 | Vista previa por defecto, escritura explícita y alcance seleccionado. Conservan menús, widgets, títulos, estados y plantillas existentes. Contenidos nuevos como borrador salvo --publish-new; copias de opciones y contenido. |
| AUD-013 | Detección mediante APIs cargadas de FAZ, no solo active_plugins. Guía de migración con FAZ, Polylang y ajustes fuera del tema. Mapa verificado con aceptación y revocación en CA, y bloqueo inicial en ES. |
| AUD-015 | CSS separado por familias y componentes, manteniendo el orden de la cascada y las reglas compartidas de Gutenberg. Detección editorial centralizada. Revisadas 38 rutas a 1440 y 375 px sin desbordamientos. |
| AUD-016 | Consolidadas 12 imágenes idénticas con respaldo y alias compatibles; los 12 enlaces históricos resuelven al recurso conservado. Retirados dos metadatos de descarga y excluidos de pack.sh. |
| AUD-018 | Las seis preguntas de cada idioma cargan cerradas. Apertura manual y recarga comprobadas en catalán móvil; generador y render comparten ese comportamiento. |

## Validación

- 38 URLs ES/CA con HTTP 200 y versión 3.3.89; sin avisos/fatales PHP en las respuestas muestreadas.
- 76 comprobaciones de DOM a 1440 × 1000 y 375 × 900: sin desbordamiento de página ni imágenes rotas observadas. Se conserva la composición; las diferencias esperadas de altura corresponden a FAQ cerradas, retirada de notas legales o pequeños ajustes de proporción. No es una comparación de píxeles completa.
- Todas las imágenes del tema declaran dimensiones. Las 76 apariciones sin atributos corresponden a dos iconos propios de FAZ por página; no se ha editado el plugin. Inicio sirve cuatro picture, una imagen prioritaria y 27 diferidas.
- 158 URLs de imágenes/scripts/source revisadas sin errores; 12 alias históricos resuelven a su imagen conservada. Recursos originales fuente y licencias conservados; bytes retirados del tema: 868,301.
- 79 archivos PHP con sintaxis válida usando PHP 8.3.37; 25 comprobaciones aisladas y 10 guardas de generadores correctas. Las pruebas sustituyen APIs de WordPress y no ejecutan escrituras sobre la BD real.
- Mapa sin src antes del consentimiento; src de Google tras aceptar Funcionales y retirada al revocar en CA. Bloqueo inicial confirmado en ES. FAQ CA: clic abre, recarga vuelve a cerrar.
- `docker compose config --quiet` correcto. `docker compose ps` sigue denegado por permisos del socket Docker Desktop.

## Operación y límites pendientes

Las tareas permanecen **En curso** en el registro porque AGENTS exige comprobar WordPress activo y MariaDB saludable con compose ps para cerrarlas formalmente. La web sí responde por HTTP y navegador. No repetir el mismo intento bloqueado ni interpretar este bloqueo como un fallo visual.

No se ha aplicado el mantenimiento a la BD: el contenido público se corrige al renderizar, conservando el material editable. Menús y widgets guardados mantienen su configuración original; los destinos visibles de Skin Lab usan la integración central. El mantenimiento opcional actualiza los bloques seleccionados con copia y revisión.

AUD-003 se resuelve en la salida pública según la orden de omitir datos desconocidos. La omisión no completa ni valida jurídicamente los documentos. Datos y condiciones pendientes siguen registrados internamente.

La previsualización autenticada de Gutenberg, una instalación nueva en Arsys y una matriz de WordPress/PHP mínimos no se han probado en esta corrección. La cascada del editor comparte el mismo mapa de módulos; Regeneración queda incluida en catálogo. No se han medido LCP/CLS ni transferencia con caché fría.

No se certifican núcleo, plugins, BD, cron ni exportación .wpress. El alcance es el proyecto local y los once hallazgos seleccionados. Las decisiones de fotos, ausencia de capas/sombras y horarios se han conservado.

## Repetir pruebas aisladas

```sh
php scripts/tests/maintenance-test.php
php scripts/tests/generators-test.php
php scripts/tests/create-pages-test.php
```

El respaldo de archivos y la evidencia detallada están en el workspace del chat, `work/fix-audit-2026-12-10/before` y `verification`. El informe visual de entrega está en `outputs/correcciones-auditoria-2026-12-10/informe.html`. La auditoría previa permanece en `outputs/auditoria-clinica-eterna-2026-12-10`.

## Seguimiento 2026-12-11 — superposición de títulos

La división CSS de AUD-015 dejó los estilos básicos de ce-image-card en un módulo que no cargaban Objetivos, Tecnología y catálogos. Los títulos absolutos se posicionaban sobre la ventana y el hero. Las comprobaciones anteriores de ancho e imágenes no detectaron esta regresión. Corregido en 3.3.91 mediante cards.css común, sin modificar contenido ni base de datos. Ver UI-HERO-STACK-001: 76 revisiones ES/CA con 316 títulos contenidos en su tarjeta y 24 comprobaciones adicionales de tamaños.
