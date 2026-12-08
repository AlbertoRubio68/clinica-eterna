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

## Seguimiento de seguridad — 2026-12-08

Revisión dirigida mediante la sesión SFTP de WinSCP abierta por el usuario, `su207998@a08.stretch.live`, en `/home/www/public/`. Solo se han listado y descargado archivos. No se han ejecutado los PHP, visitado las puertas de acceso, consultado servidores del atacante, subido cambios ni borrado archivos remotos.

Se conservan 2.752 archivos (41.151.780 bytes): `work/remote-audit-2026-12-08` (2.705 archivos) y `work/remote-audit-root-fast` (los 47 archivos de raíz, incluidos ocultos), en el workspace de continuación 3. Se detuvo la descarga general al estimar casi dos horas. La copia contiene `wp-admin`, `cz`, `.tmb`, MU-plugins y parte de los plugins; no incluye una revisión completa de temas, uploads, `wp-includes` ni base de datos. Se excluyeron medios y exportaciones. La cola de WinSCP quedó vacía. Esto no es un respaldo completo ni una certificación de limpieza.

### Hallazgos confirmados

| Ruta relativa a `public` | Evidencia estática |
| --- | --- |
| `index.php`, `wp-blog-header.php`, `wp-load.php`, `wp-settings.php` | Código añadido descarga texto de `ys084[.]starn[.]cfd` y lo ejecuta con `eval`. Comparados con WordPress oficial 7.1.5. |
| `wp-config.php` | El mismo descargador en líneas 4–16 y ejecución del valor de una cabecera HTTP en línea 124. Se redactaron las credenciales y salts en el extracto de revisión. No reutilizar este archivo sin reconstruirlo. |
| `wp-load.php` | Además del descargador, ejecuta una cabecera HTTP en línea 62. |
| `wp-login.php` | Bloque añadido antes del login que obtiene código desde una URL aportada en la petición, lo escribe en un temporal y lo incluye. |
| `wp-config-sample.php` | Código ofuscado con ejecución mediante `eval` en línea 92. La diferencia no se limita a traducción o formato. |
| `wp-content/mu-plugins/leo-seo-section.php` y `.html` | El PHP inserta mediante `wp_body_open` y `wp_footer` el HTML oculto `data-seo-auto="1"` con enlaces de casinos observado el 27 de noviembre. También contiene el descargador malicioso. Se identifica el mecanismo de inserción, no la vía inicial de entrada. |
| `wp-content/mu-plugins/test-mu-plugin.php` | Ejecuta el contenido de una cabecera HTTP y carga `compress.zlib://wp-admin/images/privacy-assets.svg`. |
| `wp-admin/images/privacy-assets.svg` | Contenedor gzip con 50.670 bytes de código PHP al descomprimirlo como datos; no es una imagen SVG normal. No se ejecutó. |
| `wp-content/mu-plugins/automation-by-installatron.php` y `disable-batch-api-for-unauth.php` | Contienen el mismo descargador y ejecución externa. Sus nombres no prueban legitimidad del contenido actual. |
| `wp-content/plugins/wp-file-manager/file_folder_manager.php` y `lib/php/elFinderFlysystemGoogleDriveNetmount.php` | Ambos contienen el descargador externo. Esto prueba alteración del plugin; no demuestra que fuera la vía inicial de entrada. |
| `.tmb/764193/index.php` y `fgaxfj` | Cargador `php://filter` ofuscado. Descodificados como datos sus filtros y una segunda capa base64/XOR/deflate: aparece un gestor de archivos con subida, escritura, borrado, acceso SQL y ejecución de comandos, disfrazado de “WP Security Guard”. No se ejecutó ninguna capa. |

Se observaron otros diez cargadores con el mismo formato ofuscado, junto a archivos `fgaxfj`, en `cz`, `wp-admin`, MU-plugins y `wp-file-manager/languages`. No se da por hecho que todos tengan un payload idéntico. En `cz/kasino-bonusy` siguen presentes las páginas de casinos. Los tres archivos apartados por el usuario el 7 de diciembre siguen siendo solo una contención parcial.

Referencia descargada de WordPress.org: paquete 7.1.5 y checksums `en_US` de la API oficial. El paquete coincide con los checksums. Dentro de la copia disponible, 583 archivos coinciden y seis archivos oficiales de raíz difieren; se han confirmado sus inyecciones. Los 18 archivos diferentes y 571 adicionales de la salida SSH anterior son evidencia aportada por el usuario, no una nueva comprobación completa por SFTP. Un archivo adicional o una coincidencia de `eval` por sí solos no se clasifican automáticamente como malware.

### Recuperación propuesta, pendiente de ejecutar

Solicitar a Arsys el aislamiento y una copia completa de archivos, base de datos y registros, así como la revisión de tareas programadas, procesos y accesos de la cuenta. Reconstruir en un directorio vacío con WordPress y plugins de fuentes oficiales, un `wp-config.php` nuevo y solo contenido previamente revisado. Sobrescribir el núcleo dejaría archivos adicionales y MU-plugins. Revisar la copia local antes de restaurarla: aún no se ha certificado libre de malware. Rotar credenciales de hosting/SFTP, administradores y base de datos, renovar salts y revisar usuarios, opciones y tareas de WordPress durante la recuperación. Referencia: [guía oficial de WordPress para sitios comprometidos](https://wordpress.org/documentation/article/faq-my-site-was-hacked/).

No se ha determinado la fecha de entrada, el atacante ni una posible extracción de datos. No se accedió a base de datos, registros privados, procesos o cron del sistema. El sitio remoto continúa comprometido; esta sesión no realizó una limpieza ni un despliegue. El tema local permanece en 3.3.88.

Inventario SHA-256, coincidencias, comparaciones y payloads descodificados como texto: `work/remote-audit-results-2026-12-08` en el workspace de continuación 3. Las copias originales contienen código malicioso y configuración privada: conservarlas como evidencia local y no publicarlas.

## Reconstrucción autorizada — 2026-12-08/09

El usuario autoriza hacer una copia y limpiar la instalación sin solicitar soporte a Arsys. Después aclara que todo el contenido procede de local y que no necesita conservar el contenido remoto. Se realiza una reconstrucción vacía para importar de nuevo desde local; no se despliega automáticamente el tema ni el contenido local.

### Copias realizadas

- Exportación completa de `dbs15392959` desde phpMyAdmin: 21 tablas, 5.411.475 bytes, cierre `COMMIT`, sin procedimientos ni triggers en el volcado. Copia local en `work/recovery-2026-12-08/backup/database-current.sql`. SHA-256: `31464e74f209ffb7c5ff83ea0dde3372257db4f903ac9dce7d6c2dac720c3c8f`.
- Duplicación recursiva de `/home/www/public` en `/home/www/eterna-backup-before-reset-20261208` mediante la función Duplicar de WinSCP y una sesión shell separada del propio programa. Completada sin errores; la raíz de la copia conserva sus 52 elementos, incluidos ocultos. No se ha hecho un cotejo SHA de cada archivo de esta copia. La copia permanece en el hosting, fuera de la carpeta pública, y contiene código malicioso.
- La instalación original se conserva además en `/home/www/eterna-quarantine-live-20261208`, resultado de renombrar la antigua carpeta pública. No se ha borrado. Las copias previas `_ProviderRestore` y `eterna-cuarentena.mz4c6fJj` no se han modificado.

### Sustitución realizada

La API oficial de WordPress indica 7.2 como versión disponible. Descargado `wordpress-7.2.tar.gz` desde WordPress.org, comprobados los 4.127 archivos con la referencia oficial `en_US` y verificado que el archivo subido conserva el SHA-512 local. Se extrae mediante UnTar/GZip de WinSCP en una carpeta nueva `/home/www/wordpress`, que después se renombra a `/home/www/public`. No se han conservado plugins, MU-plugins, temas, uploads, `.htaccess` ni PHP adicionales de la instalación comprometida en la carpeta nueva.

`wp-config.php` se reconstruye desde cero. Solo se recuperan como literales los cuatro datos de conexión a la base de datos, sin incluir ni ejecutar la configuración infectada. Se generan ocho claves/salts nuevos y se usa el prefijo `ceclean_`, separado de las tablas antiguas `cnmo_`, que siguen guardadas. Se desactiva el editor de archivos y se fija HTTPS para el administrador y las URLs del sitio. No se publica ninguna contraseña en los registros de trabajo.

HTTP después del cambio: la raíz devuelve 200 y redirige al instalador oficial `/wp-admin/install.php`, sin las marcas de casinos y descarga externa muestreadas. En el navegador integrado se selecciona Español y se prepara la pantalla de instalación con título Clínica ETERNA y el correo público de la clínica. No se ha creado ni enviado una nueva credencial de administrador; ese paso queda para el usuario directamente en el navegador.

### Pendiente para cerrar el incidente

Completar la creación del administrador, renovar las contraseñas de hosting/SFTP/base de datos y actualizar la conexión correspondiente, revisar tareas/procesos de la cuenta y comprobar que no reaparecen archivos maliciosos. La sustitución de la carpeta pública no certifica el estado de toda la cuenta de hosting. No se ha accedido al crontab del sistema. Revisar la copia local antes de importarla; aún no se ha hecho una auditoría completa de ese archivo. El tema local sigue en 3.3.88 y no se ha importado automáticamente.

Estado y manifiestos: `work/recovery-2026-12-08/recovery-state.json`. La copia local SQL y `wp-config.php` contienen información privada y no deben publicarse. No se ha creado un ZIP de entrega.
