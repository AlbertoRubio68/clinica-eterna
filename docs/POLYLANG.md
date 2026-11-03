# Configuración de Polylang

El tema es compatible de forma opcional con Polylang gratuito. No instala ni configura plugins automáticamente.

## Configuración recomendada

1. Instalar Polylang desde wp-admin.
2. Crear castellano (`es`) como idioma por defecto.
3. Crear catalán (`ca`) como segundo idioma.
4. Configurar la estructura de URLs con el idioma en la ruta (`/es/` y `/ca/`) según la configuración aprobada del sitio.
5. Crear una página traducida para cada vista publicada y relacionar sus traducciones desde el editor.
6. Crear un menú principal y un menú CTA para cada idioma y asignarlos a sus ubicaciones correspondientes.

El header muestra los códigos de idioma disponibles, incluido el idioma actual. El enlace a una traducción lo proporciona la API de Polylang; si no existe una traducción, Polylang aplica su comportamiento configurado sin romper el header.

Los helpers comprueban que las funciones `pll_*` existan antes de usarlas. Con Polylang desactivado, el tema sigue funcionando con una única lengua y fallbacks internos basados en slugs.

La traducción de los textos de interfaz del tema requiere un catálogo generado por las herramientas habituales de WordPress y la revisión lingüística correspondiente. El contenido editorial no se traduce desde PHP.
