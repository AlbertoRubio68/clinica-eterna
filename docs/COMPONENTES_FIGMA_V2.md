> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Inventario de componentes visuales Figma v2

Este inventario traduce los frames `✅ HOME`, `✅ ABOUT` y `✅ CONTACTO` de `figma/v2/Web Eterna/` a
componentes del tema. Los textos de negocio, testimonios, datos de contacto y
destinos no confirmados siguen siendo editables desde WordPress o aparecen
marcados como pendientes.

| Componente | Clase/variante | Desktop | Móvil | Estado |
| --- | --- | --- | --- | --- |
| Header | `.site-header` | Navegación junto al logo y CTA de reserva a la derecha en todas las páginas. Fondo transparente sobre una portada con imagen y azul en las demás vistas | Variante Skin Lab e icono de menú en todo el sitio | Implementado |
| Botón | `.ce-button--solid`, `.ce-button--outline` | Píldora, uppercase, estados hover/focus | Ancho natural o apilado en hero | Implementado |
| Acción de sección | `.ce-section-heading__action` | Píldora azul alineada a la derecha | Segunda línea alineada a la derecha | Implementado |
| Hero | `.ce-home-hero` | Imagen full-bleed, copy centrado | Recorte responsive con copy centrado | Implementado |
| Carrusel de objetivos | `[data-ce-carousel]` + `.ce-image-card` | Cuatro tarjetas visibles | Una tarjeta y parte de la siguiente; scroll táctil | Implementado |
| Grid de tratamientos | `.ce-treatment-grid` + `.ce-treatment-card` | Tres columnas por dos filas | Dos columnas | Implementado |
| Banner editorial | `.ce-home-recommendation` | Full-width con textura y overlay | Imagen alta con copy centrado | Implementado |
| Carrusel de tecnologías | `[data-ce-carousel]` + `.ce-technology-card` | Tres tarjetas visibles y continuidad | Una tarjeta y parte de la siguiente | Implementado |
| Presentación | `.ce-home-about` | Imagen izquierda y texto derecha | Imagen arriba y texto debajo | Implementado |
| Banner Skin Lab | `.ce-home-skinlab` | Imagen full-width y CTA superpuesto | Variante móvil del recurso | Implementado |
| Valoración | `.ce-home-valuation` | Bloque centrado | Bloque centrado | Implementado |
| Testimonios | `.ce-home-testimonials` + `.ce-testimonial-card` | Fondo rosa y dos tarjetas | Una tarjeta visible | Estructura pendiente de contenido aprobado |
| Footer | `.site-footer` | Cinco columnas sobre fondo azul y copyright separado a todo el ancho | Contacto y horario apilados, servicios y legal en dos columnas, redes debajo | Implementado; faltan las URLs sociales y de Términos y condiciones |

## Estados de interacción

- Los enlaces y botones tienen foco visible mediante `:focus-visible`.
- Los carruseles usan `scroll-snap`, permiten desplazamiento táctil y ofrecen
  botones de anterior/siguiente en escritorio.
- La navegación móvil conserva `aria-expanded`, `aria-controls`, Escape y
  gestión de foco existentes.
- `prefers-reduced-motion` desactiva desplazamiento suave y transiciones.

## Tipografía

- Lora para titulares y Mulish para destacados y texto largo. Los archivos WOFF2 y las licencias se incluyen en `assets/fonts/`. [Lora](https://github.com/google/fonts/tree/main/ofl/lora), [Mulish](https://github.com/google/fonts/tree/main/ofl/mulish).
- La portada y el lienzo de Gutenberg comparten las fuentes y las familias definidas en `assets/css/typography.css`.

## Decisiones pendientes

- La paleta se ha centralizado como referencia visual de v2, pero no se
  presenta como paleta de marca aprobada.
- Los nombres definitivos de objetivos, tecnologías, testimonios y copy del
  hero deben cargarse desde WordPress después de su aprobación.
