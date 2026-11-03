# Registro de cambios

## 2.1.0 — 2026-11-03

- Implementa la portada editable: el contenido de la página tiene prioridad y, si está vacío, se muestra un scaffold responsive con hero, objetivos, tratamientos, recomendación, tecnologías, presentación, CTAs y testimonios pendientes.
- Añade el diseño responsive de las nuevas secciones para escritorio y móvil sin introducir productos, WooCommerce ni datos clínicos inventados.

## 2.0.0 — 2026-11-03

- Centraliza la resolución de páginas, traducciones opcionales con Polylang, URLs de Contacto, clases CSS e imágenes responsive en `inc/helpers.php`.
- Añade `srcset`, `alt`, dimensiones de WordPress y placeholders accesibles para imágenes sin adjunto, y aplica los helpers a listados, entradas y portada.

## 1.9.0 — 2026-11-03

- Registra diez patrones de bloques nativos para hero, CTAs, tarjetas, composición imagen/texto, tecnología, testimonios placeholder, artículos, contacto y FAQ con Details.
- Documenta los patrones y mantiene como pendientes de confirmar los contenidos de negocio y los frames de Figma v1.

## 1.8.0 — 2026-11-03

- Extrae el footer a `template-parts/footer/site-footer.php` y añade seis áreas de widgets editables para contenido del administrador.
- Añade el menú legal independiente con compatibilidad hacia el menú de pie existente y estados vacíos neutros sin datos inventados.
- Adapta las columnas del footer a escritorio y móvil.

## 1.7.0 — 2026-11-03

- Extrae el header reutilizable a `template-parts/header/site-header.php`.
- Añade el CTA configurable de reserva, fallback a Contacto y selector de idioma compatible con Polylang.
- Mantiene el logo configurable, el menú principal editable y la navegación móvil accesible.

## 1.6.0 — 2026-11-03

- Añade navegación móvil accesible con botón, `aria-expanded`, `aria-controls`, cierre con Escape y gestión de foco.
- Carga el JavaScript vanilla en el footer con la versión del tema como cache-buster y mantiene el menú cerrado por defecto en móvil.

## 1.5.0 — 2026-11-03

- Consolida la carga de estilos propios mediante `get_theme_file_uri()` y dependencias explícitas en el orden `style.css`, `tokens.css`, `header.css`, `home.css` y `tienda.css`.
- Usa la versión del tema como cache-buster para toda la cadena y completa los estilos base compartidos sin añadir hojas externas.

## 1.4.0 — 2026-11-03

- Completa el sistema de design tokens con tipografía, escalas de tamaño y espaciado, radios, sombras, anchos, breakpoints y estados de foco; aplica los tokens a los estilos existentes.
- Documenta en `tokens.css` que la paleta de colores de Figma v1 continúa siendo provisional y no aprobada.

## 1.3.0 — 2026-11-03

- Completa las capacidades base del tema: soportes estándar de WordPress, menús y tamaños de imagen para portada, tarjetas y composiciones cuadradas.

## 1.2.0 — 2026-11-03

- Reorganiza la configuración del tema en módulos independientes dentro de `inc/`.
- Separa la carga de assets, la configuración general, los menús y las funciones auxiliares.
- Deja preparados los módulos de widgets, Polylang y patrones sin activar funcionalidades no confirmadas.

## 1.1.0 — 2026-11-03

- Convierte `clinica-eterna` en un tema clásico independiente, sin tema padre ni dependencias de tienda.
- Añade las plantillas base `index.php`, `header.php`, `footer.php`, `page.php` y `single.php`.
- Reemplaza la portada dependiente del catálogo por una portada autónoma y mantiene la carga ordenada de estilos.

## 1.0.0 — 2026-10-08

- Crea la estructura inicial del tema hijo Storefront.
- Añade carga ordenada de estilos, tokens visuales provisionales y estilos adaptables para cabecera, portada y WooCommerce.
- Añade una portada dinámica que no presupone productos ni entradas.
- Prepara el entorno local Docker Compose y el empaquetado del tema para wp-admin.
- Documenta las decisiones confirmadas y las cuestiones pendientes.
