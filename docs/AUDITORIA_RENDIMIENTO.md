> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Auditoría de rendimiento

## Medidas aplicadas

- El tema solo carga el JavaScript vanilla de navegación y lo encola en el footer.
- Las hojas propias se cargan con dependencias y la versión del tema como cache-buster.
- Las imágenes administradas desde WordPress usan `wp_get_attachment_image`, por lo que reciben tamaños, `srcset`, `sizes`, dimensiones y lazy loading según WordPress.
- Los placeholders son CSS y no descargan imágenes externas.
- No se cargan fuentes, librerías ni recursos de terceros desde el tema.

## Pendiente de medición

- LCP, CLS, INP y peso total con el contenido, logotipo y fotografías finales.
- Compresión y formatos de las imágenes que se suban a la Biblioteca de medios.
- Auditoría de las hojas y scripts de WooCommerce cuando el plugin y sus páginas estén configurados.

Las métricas deben medirse en una instalación representativa con el dominio y contenido finales; no se inventan resultados a partir del scaffold vacío.
