# Registro de cambios

## 3.0.0 — 2026-11-03

- Añade plantillas editables y fallbacks seguros para About, Contacto, FAQs y páginas legales, sin publicar datos no confirmados.
- Implementa el archivo visual del Blog, la entrada individual con artículos relacionados y navegación anterior/siguiente.
- Refuerza la compatibilidad opcional con Polylang mostrando códigos de idioma y documenta su configuración.
- Fija Docker en `http://localhost:8080`, añade validación reproducible y documenta migración a Arsys, flujo desde Figma, accesibilidad y rendimiento.

## 2.9.0 — 2026-11-03

- Añade la página de `Tricología y medicina capilar` con plantilla asignable y fallback automático por slug.
- Reutiliza la estructura de categorías de tratamiento con contenido editable mediante bloques y CTA a Contacto.
- Mantiene los textos pendientes sin promesas clínicas ni resultados garantizados y conserva la compatibilidad de traducción del tema.

## 2.8.0 — 2026-11-03

- Añade la página de `Tecnología médica` con plantilla asignable y fallback automático por slug.
- Incluye un grid responsive con imagen placeholder y descripción editable por tecnología, además de CTA a Contacto.
- Mantiene pendientes los nombres, marcas y equipos hasta su confirmación.

## 2.7.0 — 2026-11-03

- Añade la página de `Regeneración y calidad de la piel` con plantilla asignable y fallback automático por slug.
- Reutiliza la estructura editable de categorías de tratamiento, con catálogo pendiente y CTA a Contacto.
- Mantiene placeholders y textos pendientes sin inventar tratamientos, resultados ni afirmaciones clínicas.

## 2.6.0 — 2026-11-03

- Añade la página de `Objetivos` con plantilla asignable y fallback automático por slug.
- Prioriza el contenido de bloques para que cada objetivo pueda editar su imagen y enlace, y muestra placeholders accesibles cuando todavía no hay contenido aprobado.
- Mantiene el CTA a Contacto sin inventar objetivos, tratamientos, resultados ni afirmaciones clínicas.

## 2.5.0 — 2026-11-03

- Añade la plantilla asignable y el fallback automático de `Medicina estética corporal`.
- Incluye hero, composiciones alternas y tarjetas visuales editables mediante el contenido de bloques, con placeholders cuando faltan decisiones, imágenes o tratamientos.
- Mantiene el CTA funcional a Contacto y no inventa tratamientos, resultados ni afirmaciones clínicas.

## 2.4.0 — 2026-11-03

- Añade la plantilla asignable y el fallback automático de `Medicina estética facial`.
- Generaliza el template part de categorías de tratamiento para reutilizarlo con distintas áreas.
- Usa la imagen destacada de la Biblioteca de medios en el hero, con placeholder accesible cuando falta.
- Mantiene el contenido de bloques editable, el CTA a Contacto y los placeholders pendientes sin inventar mensajes de eficacia médica.

## 2.3.0 — 2026-11-03

- Añade la plantilla asignable y el fallback automático de `Estética avanzada`.
- Incluye hero editable, placeholder de catálogo vacío y CTA a Contacto sin inventar tratamientos concretos.

## 2.2.0 — 2026-11-03

- Añade la plantilla `page-tratamientos.php` para las categorías de tratamientos con hero, seis áreas alternas y CTA final.
- Mantiene el contenido editable desde bloques, enlaces internos por slug y placeholders sin tratamientos concretos ni datos clínicos inventados.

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
