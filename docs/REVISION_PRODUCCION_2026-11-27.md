# Revisión de producción — 2026-11-27

URL revisada: https://eternamedicinaestetica.com/.

## Cabecera

El HTML publicado contiene `<p><!-- clinica-eterna-figma-content v1 --></p>` antes del bloque `.ce-home-hero`. El párrafo cumple `p:empty`, aunque contiene un comentario HTML. La regla original de transparencia exige que el hero sea `:first-child`; por eso no coincide y queda el fondo azul de `.site-header`.

La versión 3.3.47 selecciona `:nth-child(1 of :not(p:empty))`, exige una portada conocida con imagen y oculta los párrafos vacíos que la preceden. La regla nueva se comprobó con `Element.matches` sobre el HTML de producción: coincide, mientras que la antigua no. En local se verificaron Inicio ES/CA, Contacto, FAQs y menú móvil a 375 px. El cambio está en el tema local y se incluye en el ZIP 3.3.48; no se ha subido al WordPress publicado.

## Tarjetas

La versión 3.3.48 aplica `background: none` a `.ce-image-card`. Se verificaron las 24 tarjetas de cada portada ES/CA: fondo calculado transparente e imagen de fondo CSS inexistente. Las fotografías siguen siendo elementos de imagen.

## Contenido ajeno observado

Antes de la cabecera hay una sección `data-seo-auto="1"` con contenido en checo y enlaces bajo `/cz/kasino-bonusy/`. Su marcado usa posición absoluta, ancho/alto de 1 px, margen negativo, overflow oculto y clip para ocultarlo visualmente. Uno de sus títulos es «Online kasina v Česku: bonusy za registraci a recenze».

Este contenido no corresponde a los textos de la clínica. Es un indicio de inyección SEO que requiere investigar WordPress y el hosting. La revisión pública no permite determinar el archivo, plugin, cuenta o mecanismo responsable. No se han seguido esos enlaces ni se ha modificado ese contenido. No se observó el contenedor en la portada local.

## Entrega y validación pendiente

Paquete: `outputs/clinica-eterna-3.3.48.zip` en el espacio de trabajo de Codex. Contiene solo el tema `clinica-eterna/` y reúne la corrección de cabecera y las tarjetas sin fondo.

Actualizar el tema en producción desde Apariencia → Temas → Añadir tema → Subir tema y reemplazar la versión existente; después vaciar las cachés de WordPress/hosting/CDN y verificar ES/CA. La actualización del tema no modifica la base de datos ni el contenido de las páginas.

El entorno local responde en el navegador. `docker compose config --quiet` pasa; `docker compose ps` sigue sin acceso al motor Docker, por lo que las tareas conservan su estado abierto en el registro.