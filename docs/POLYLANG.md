# Configuración de Polylang

El tema es compatible de forma opcional con Polylang gratuito. No instala ni configura plugins automáticamente.

## Configuración recomendada

1. Instalar Polylang desde wp-admin.
2. Crear castellano (`es`) como idioma por defecto.
3. Crear catalán (`ca`) como segundo idioma.
4. Añadir `/ca/` para el catalán y ocultar el código del idioma por defecto para conservar las URLs actuales del castellano.
5. Crear una página traducida para cada vista publicada y relacionar sus traducciones desde el editor.
6. Crear y asignar un menú principal por idioma. El botón de reserva usa el canal configurado en ETERNA o el enlace a la página de contacto del idioma actual.
7. En **Apariencia → Widgets**, asignar el idioma a cada variante de los widgets de contacto, horario, servicios, enlaces legales y copyright. Compartir entre idiomas los widgets que no necesiten traducción.

El header muestra los códigos de idioma disponibles, incluido el idioma actual. El enlace a una traducción lo proporciona la API de Polylang; si no existe una traducción, Polylang aplica su comportamiento configurado sin romper el header.

Los helpers comprueban que las funciones `pll_*` existan antes de usarlas. Con Polylang desactivado, el tema sigue funcionando con una única lengua y fallbacks internos basados en slugs.

El tema incluye un catálogo `languages/ca.l10n.php` para los textos de interfaz en catalán, que WordPress 6.5 o posterior carga para el locale `ca`. El contenido editorial se traduce en las páginas y entradas de WordPress, manteniendo los bloques de Gutenberg. Asigna a cada traducción la plantilla correspondiente y revisa los enlaces internos, los textos alternativos y los widgets del pie por idioma.

La instalación local tiene la portada catalana en `/ca/`, 17 páginas y dos artículos vinculados con sus originales, un menú principal catalán y widgets del pie por idioma. Para trasladar la traducción al hosting, migra también la base de datos con [el procedimiento de Arsys](MIGRACION_ARSYS.md). Los datos de Polylang y los contenidos traducidos se guardan en WordPress.
