> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Auditoría de accesibilidad

## Revisión implementada

- Existe enlace de salto al contenido y landmarks `header`, `main`, `footer`.
- El menú móvil comunica `aria-expanded` y `aria-controls`, permite Escape y conserva foco visible.
- Los enlaces y controles usan `:focus-visible` con un token centralizado.
- Los encabezados de las plantillas comienzan en un `h1` y usan niveles descendientes en sus secciones.
- Las imágenes de la Biblioteca de medios usan `alt`, dimensiones y `srcset`; los placeholders tienen una etiqueta accesible.
- Las FAQs usan `details` y `summary`, permanecen cerradas por defecto y funcionan sin JavaScript.
- Los enlaces de artículos tienen destinos reales y los estados vacíos no simulan contenido publicado.

## Pendiente de comprobación manual

- Contraste final con la paleta aprobada y con el logotipo real.
- Navegación completa con teclado en WordPress configurado con menús reales.
- Lectura con lector de pantalla de contenido editorial introducido por el administrador.
- Validación con axe/Lighthouse después de instalar contenido, Polylang y WooCommerce.

La auditoría no puede certificar contenido que todavía no existe en la base de datos.
