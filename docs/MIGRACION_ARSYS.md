# Guía de migración a Arsys

Esta guía describe el orden de trabajo. Los datos reales, credenciales, dominio y textos legales deben confirmarse antes de ejecutar la migración.

## Preparación y copias

1. Poner el sitio local en modo de mantenimiento si procede y hacer una copia de seguridad verificable.
2. Exportar la base de datos completa en formato SQL.
3. Copiar `wp-content/uploads/` conservando nombres, fechas y permisos.
4. Guardar una copia del ZIP del tema generado con `./pack.sh` y de la configuración de Polylang.

## Instalación en Arsys

1. Crear la base de datos y el usuario de WordPress en el panel de Arsys.
2. Instalar una versión de WordPress compatible con el tema y PHP soportado por el proveedor.
3. Importar el SQL en la base de datos vacía.
4. Copiar `uploads` a `wp-content/uploads/`.
5. Instalar y activar Polylang si el sitio bilingüe está aprobado.
6. Subir y activar el ZIP de `clinica-eterna` desde wp-admin.

## URLs y verificación

1. Sustituir la URL local por el dominio definitivo mediante una herramienta segura para URLs serializadas, como WP-CLI `search-replace` con copia previa.
2. No hacer un reemplazo textual directo sobre el SQL sin tener en cuenta datos serializados.
3. Guardar los enlaces permanentes en **Ajustes → Enlaces permanentes** para regenerar reglas.
4. Comprobar portada, páginas, menús, traducciones, imágenes, entradas, productos y cuenta de WooCommerce si están configurados.
5. Comprobar que no quedan referencias a `localhost:8080` y que no hay contenido legal o clínico pendiente publicado accidentalmente.

La migración de la base de datos y de medios es independiente del ZIP del tema. El ZIP solo actualiza el código de `wp-content/themes/clinica-eterna/`.
