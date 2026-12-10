> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Backlog de implementación — Clinica Eterna

Este documento define las tareas independientes para convertir `clinica-eterna` en un tema clásico independiente para WordPress.

El estado de cada tarea se mantiene en [`docs/ESTADO_TAREAS.md`](ESTADO_TAREAS.md). Antes de implementar una tarea hay que consultarlo; las tareas `Completadas` no deben repetirse. Al cerrar una tarea, actualiza ese registro en el mismo cambio con la fecha, el resumen, las validaciones y los archivos afectados. Si el alcance cambia, reabre la tarea y documenta el motivo antes de modificarla.

Las validaciones locales del backlog se ejecutan con Docker Compose desde WSL2 contra `http://localhost:8080`. Una tarea no puede marcarse como completada si WordPress no responde en ese puerto o si la base de datos no figura como saludable.

## Decisiones comunes

- Tema independiente `clinica-eterna`.
- Sin WooCommerce ni Storefront.
- Polylang gratuito para castellano y catalán.
- Contenido editable mediante páginas normales, bloques nativos y patrones.
- Sin ACF inicialmente.
- Sin Elementor, Bricks ni bloques Gutenberg personalizados.
- Figma v2 como referencia visual vigente, especialmente los frames marcados con `✅` del HOME.
- El backlog específico de adaptación visual está en [`docs/BACKLOG_FIGMA_V2.md`](BACKLOG_FIGMA_V2.md).
- Imágenes administradas desde la Biblioteca de medios.
- Los CTAs de reserva apuntan inicialmente a Contacto.
- No inventar contenido clínico, legal, testimonios ni datos de contacto.

## Cómo solicitar una tarea

Usar el identificador de la tarea, por ejemplo:

> Implementa la tarea T-007 — Header reutilizable.

La implementación deberá respetar los requisitos, especificaciones y validaciones descritos aquí.

---

## T-001 — Convertir el tema hijo en tema independiente

### Objetivo

Eliminar la dependencia de Storefront y convertir `clinica-eterna` en un tema clásico autónomo.

### Casos de uso

- El administrador activa el tema sin instalar Storefront.
- El tema funciona sin WooCommerce.
- El tema se puede subir como ZIP desde wp-admin.

### Requisitos

- Eliminar `Template: storefront`.
- Eliminar dependencias `storefront-child-style`.
- Eliminar referencias a WooCommerce.
- Mantener una cabecera válida en `style.css`.
- Incluir `index.php`, `header.php`, `footer.php`, `page.php` y `single.php`.

### Especificación

- Reemplazar la portada actual dependiente de productos.
- Crear una estructura base de tema clásico.
- Usar funciones de WordPress para URLs y assets.
- No modificar WordPress ni plugins.

### Validaciones

- El tema aparece como independiente en Apariencia → Temas.
- Se activa sin Storefront.
- No existen referencias a `storefront` ni `woocommerce`.
- `php -l` no muestra errores.
- La portada no genera errores con plugins desactivados.

---

## T-002 — Reorganizar `functions.php`

### Objetivo

Crear un `functions.php` pequeño y mantenible.

### Casos de uso

- Un desarrollador localiza rápidamente la configuración de assets, navegación o Polylang.
- Una modificación de una responsabilidad no rompe las demás.

### Requisitos

Separar responsabilidades en:

- `inc/setup.php`
- `inc/assets.php`
- `inc/navigation.php`
- `inc/widgets.php`
- `inc/helpers.php`
- `inc/polylang.php`
- `inc/patterns.php`

### Especificación

- Comprobar `ABSPATH`.
- Cargar los archivos internos desde `functions.php`.
- Evitar grandes bloques de lógica en `functions.php`.
- No hacer consultas innecesarias.
- No imprimir HTML directamente salvo hooks justificados.

### Validaciones

- Todos los PHP pasan `php -l`.
- El tema se activa correctamente.
- No hay funciones duplicadas.
- No aparecen warnings con `WP_DEBUG` activo.

---

## T-003 — Configurar capacidades base del tema

### Objetivo

Registrar correctamente las capacidades estándar de WordPress.

### Requisitos

Registrar:

- `title-tag`
- `post-thumbnails`
- `custom-logo`
- `automatic-feed-links`
- HTML5
- tamaños de imagen personalizados
- menús de navegación

### Validaciones

- Aparece el selector de logo.
- Aparece la imagen destacada en páginas y entradas.
- Los menús aparecen en Apariencia → Menús.
- El HTML generado usa etiquetas semánticas.

---

## T-004 — Crear sistema de design tokens

### Objetivo

Centralizar colores, tipografías, espaciados y medidas del diseño.

### Casos de uso

- Un cambio de color se realiza en un único archivo.
- Una actualización de Figma no obliga a modificar todos los componentes.
- El diseño mantiene coherencia entre escritorio y móvil.

### Requisitos

Crear `assets/css/tokens.css` con variables para:

- colores
- tipografías
- tamaños
- espaciados
- radios
- sombras
- anchos máximos
- breakpoints
- estados de foco

### Especificación

- Usar la paleta de Figma v1 como provisional.
- Documentar que todavía no es una paleta aprobada.
- No introducir colores de marca fuera de `tokens.css`.
- No cargar fuentes externas sin aprobación.

### Validaciones

- No hay colores hexadecimales de marca fuera de `tokens.css`.
- Las variables funcionan en escritorio y móvil.
- El cambio de un token modifica los componentes dependientes.

---

## T-005 — Crear CSS base y sistema de carga

### Objetivo

Crear una carga de estilos ordenada, cacheable y modular.

### Requisitos

Carga mediante dependencias:

```text
style.css
tokens.css
base.css
header.css
footer.css
home.css
pages.css
blog.css
```

### Especificación

- Usar `get_theme_file_uri()`.
- Usar la versión de `style.css` para todos los assets propios.
- Cargar CSS específico solo cuando sea necesario.
- Mantener `style.css` únicamente como cabecera del tema.
- Crear estilos globales para body, enlaces, botones, formularios y focus.

### Validaciones

- En el HTML aparecen las dependencias en el orden correcto.
- La versión coincide con la de `style.css`.
- No hay CSS inline de marca.
- No se cargan hojas de WooCommerce o Storefront.

---

## T-006 — Crear JavaScript de navegación móvil

### Objetivo

Implementar el menú móvil sin dependencias externas.

### Casos de uso

- El usuario abre y cierra el menú en móvil.
- El estado del menú es accesible mediante teclado.
- El botón informa correctamente de su estado.

### Requisitos

- JavaScript vanilla.
- Uso de `aria-expanded`.
- Uso de `aria-controls`.
- Cierre con tecla Escape.
- Foco visible.
- Carga con `defer` o en footer.

### Validaciones

- Funciona a 375 px.
- Funciona con teclado.
- El botón cambia entre abierto y cerrado.
- No genera errores si el menú no existe.

---

## T-007 — Implementar header reutilizable

### Objetivo

Crear el header común de todas las páginas.

### Casos de uso

- El administrador cambia el logo desde WordPress.
- El menú cambia desde Apariencia → Menús.
- El CTA de reserva aparece en todas las páginas.
- El selector de idioma aparece cuando Polylang está activo.

### Requisitos

- `header.php`.
- `template-parts/header/site-header.php`.
- Logo mediante `the_custom_logo()`.
- Menú principal editable.
- Menú específico para CTA o fallback a Contacto.
- Selector compatible con Polylang.
- Navegación móvil.

### Especificación visual

- Logo a la izquierda.
- Menú horizontal en escritorio.
- CTA destacado.
- Menú compacto en móvil.
- Estilos basados en Figma v1.

### Validaciones

- Header visible en todas las plantillas.
- Logo con texto alternativo.
- El CTA enlaza a Contacto.
- El menú admite traducciones.
- No hay URLs absolutas hardcodeadas.

---

## T-008 — Implementar footer configurable

### Objetivo

Crear el footer común y editable desde el administrador.

### Casos de uso

- El administrador edita contacto y horarios desde widgets.
- Puede cambiar enlaces legales.
- Puede añadir redes sociales sin modificar PHP.

### Requisitos

Crear áreas de widgets para:

- Contacto
- Horario
- Servicios
- Información legal
- Redes sociales
- Copyright

### Especificación

- `footer.php`.
- `template-parts/footer/site-footer.php`.
- Menú legal independiente.
- Sin datos clínicos o legales ficticios.
- Fallback visual neutro si un widget está vacío.

### Validaciones

- Las columnas funcionan.
- El footer no muestra contenido inventado.
- Se adapta correctamente a móvil.
- Los enlaces tienen foco visible.
- Aparece en todas las plantillas.

---

## T-009 — Crear sistema de patrones de bloques

### Objetivo

Permitir construir páginas desde el editor sin crear bloques personalizados.

### Requisitos

Crear patrones para:

- Hero
- CTA
- Tarjetas de objetivos
- Tarjetas de tratamientos
- Bloques alternos imagen/texto
- Grid de tecnologías
- Testimonios como placeholder
- Artículos relacionados
- Bloque de contacto
- FAQ con Details

### Especificación

- Usar solamente bloques nativos.
- Los patrones deben poder editarse después de insertarlos.
- No usar contenido clínico real.
- Los placeholders deben estar marcados como pendientes.
- Identificar el frame de Figma relacionado mediante comentarios o documentación.

### Validaciones

- Los patrones aparecen en el editor.
- Se pueden insertar en páginas normales.
- El contenido insertado es editable.
- No se registran bloques personalizados.
- No se requieren plugins adicionales.

---

## T-010 — Crear helpers de páginas, enlaces e imágenes

### Objetivo

Centralizar la resolución de URLs y recursos.

### Requisitos

Crear helpers para:

- Obtener la URL de una página por slug.
- Resolver la traducción de una página con Polylang.
- Obtener Contacto como destino por defecto.
- Generar imágenes responsive.
- Mostrar placeholders cuando falte una imagen.
- Obtener clases CSS consistentes.

### Validaciones

- Los enlaces funcionan con Polylang activo.
- Hay fallback si Polylang está desactivado.
- No existen rutas absolutas.
- Las imágenes incluyen `alt`, `width` y `height` cuando corresponde.

---

## T-011 — Implementar Inicio

### Objetivo

Construir la portada según `HOME - Desktop.png` y `HOME - Mobile.png`.

### Casos de uso

- El visitante entiende la propuesta principal.
- Puede acceder a objetivos y tratamientos.
- Puede llegar a Contacto.
- El administrador modifica textos, imágenes y botones desde la página.

### Secciones

- Hero principal.
- Grid de objetivos.
- Grid de tratamientos.
- Bloque de recomendación médica.
- Tecnologías.
- Presentación de la clínica.
- CTA de Skin Lab.
- CTA de valoración.
- Testimonios como contenido pendiente.
- Footer.

### Validaciones

- Coincidencia visual aproximada con Figma v1.
- Responsive a 1440 px y 375 px.
- Todos los CTAs tienen destino.
- No aparecen productos ni WooCommerce.
- El contenido se modifica desde el editor.

---

## T-012 — Implementar Categorías de tratamientos

### Objetivo

Construir la página de categorías.

### Secciones

- Hero.
- Estética avanzada.
- Tecnología médica.
- Medicina estética facial.
- Regeneración y calidad de la piel.
- Medicina estética corporal.
- Tricología y medicina capilar.
- CTA final.

### Validaciones

- Se pueden editar textos e imágenes desde bloques.
- Las tarjetas enlazan a las páginas correspondientes.
- El orden alterno escritorio/móvil coincide con Figma.
- No se inventan tratamientos concretos.

---

## T-013 — Implementar Estética avanzada

### Objetivo

Crear la plantilla y estructura de Estética avanzada.

### Requisitos

- Hero editable.
- Introducción editable.
- Grid o listado de tratamientos.
- Imágenes configurables.
- CTA a Contacto.
- Placeholder si todavía no existe catálogo.

### Validaciones

- Página normal con plantilla asignable.
- No se muestran tratamientos ficticios.
- Funciona con contenido vacío.
- Responsive validado.

---

## T-014 — Implementar Medicina estética facial

### Objetivo

Implementar la página de medicina estética facial.

### Requisitos

- Arquitectura reutilizable de páginas de tratamiento.
- Contenido editable desde bloques.
- CTA a Contacto.
- Imágenes desde Biblioteca de medios.
- Sin mensajes de eficacia médica no aprobados.

### Validaciones

- La plantilla se asigna desde el editor.
- El contenido no depende de ACF.
- Se adapta a móvil.
- Los textos pendientes están identificados.

---

## T-015 — Implementar Medicina estética corporal

### Objetivo

Implementar la página de medicina estética corporal.

### Validaciones

- Hero y secciones alternas según Figma.
- Tarjetas editables.
- CTA funcional.
- Sin tratamientos o resultados inventados.
- Compatibilidad con Polylang.

---

## T-016 — Implementar Objetivos

### Objetivo

Construir la página de objetivos estéticos.

### Requisitos

- Grid de objetivos.
- Imagen por objetivo.
- Enlace opcional a tratamiento o Contacto.
- Edición mediante bloques.
- Placeholder visual si falta imagen.

### Validaciones

- Grid de escritorio y móvil.
- No se crean objetivos no aprobados.
- Los enlaces se pueden editar en el editor.

---

## T-017 — Implementar Regeneración y calidad de la piel

### Objetivo

Crear la página específica de regeneración y calidad de la piel.

### Validaciones

- Estructura coincidente con Figma.
- Contenido editable.
- Sin afirmaciones clínicas inventadas.
- Responsive y accesible.

---

## T-018 — Implementar Tecnología médica

### Objetivo

Crear la página de tecnología médica.

### Requisitos

- Grid de tecnologías.
- Imagen por tecnología.
- Descripción editable.
- CTA a Contacto.
- Placeholders para tecnologías no confirmadas.

### Validaciones

- No aparecen marcas o equipos no aprobados.
- Las tarjetas funcionan sin imagen.
- El grid se adapta a móvil.

---

## T-019 — Implementar Tricología y medicina capilar

### Objetivo

Crear la página de tricología y medicina capilar.

### Validaciones

- Plantilla normal de WordPress.
- Contenido editable mediante bloques.
- Sin promesas clínicas ni resultados garantizados.
- Soporte de traducción.
- Responsive validado.

---

## T-020 — Implementar About

### Objetivo

Crear la página de presentación de la clínica.

### Requisitos

- Hero.
- Historia y propuesta editables.
- Imágenes editables.
- Sección de equipo solo con contenido aprobado.
- CTA a Contacto.

### Validaciones

- No se inventan credenciales.
- Las imágenes tienen texto alternativo.
- Los textos se editan desde WordPress.

---

## T-021 — Implementar Contacto

### Objetivo

Crear la página de contacto.

### Requisitos

- Hero.
- Información editable.
- Horarios editables.
- Mapa mediante imagen, iframe o bloque aprobado.
- Botones de teléfono, correo o contacto solo con datos definitivos.
- CTA de reserva.

### Validaciones

- No se muestran datos de ejemplo.
- Los enlaces `tel:` y `mailto:` funcionan cuando se configuran.
- El mapa no rompe el responsive.
- La página sigue siendo útil aunque falte el mapa.

---

## T-022 — Implementar Blog

### Objetivo

Crear el archivo visual de entradas.

### Casos de uso

- El administrador publica entradas normales.
- La primera entrada puede destacarse visualmente.
- El visitante navega por artículos.
- El archivo funciona en castellano y catalán.

### Requisitos

- Entrada destacada.
- Grid de artículos.
- Imagen destacada.
- Título, fecha, extracto y enlace.
- Paginación.
- Consulta estándar de WordPress.

### Validaciones

- No hay datos ficticios cuando no existen entradas.
- Las entradas respetan el idioma actual.
- La paginación funciona.
- Las tarjetas tienen enlaces accesibles.

---

## T-023 — Implementar entrada individual de blog

### Objetivo

Crear `single.php` según `ENTRADA BLOG`.

### Requisitos

- Imagen destacada.
- Título.
- Fecha.
- Contenido editable desde el editor de entradas.
- Imágenes responsive.
- Artículos relacionados.
- Navegación anterior/siguiente opcional.

### Validaciones

- Funciona con entradas sin imagen.
- Respeta el contenido del editor.
- Los artículos relacionados no repiten la entrada actual.
- Se adapta a móvil.

---

## T-024 — Implementar FAQs

### Objetivo

Crear la página de preguntas frecuentes.

### Requisitos

- Usar el bloque nativo Details o HTML accesible.
- Preguntas y respuestas editables.
- No inventar preguntas legales o clínicas.
- Estado cerrado por defecto.

### Validaciones

- Navegación con teclado.
- Lectores de pantalla reciben pregunta y respuesta.
- Funciona sin JavaScript.
- Las preguntas se traducen con Polylang.

---

## T-025 — Implementar Legal

### Objetivo

Crear la plantilla legal.

### Requisitos

- Contenedor editorial legible.
- Índice opcional.
- Contenido completamente editable.
- Sin textos legales inventados.
- Compatible con enlaces desde el footer.

### Validaciones

- Se puede introducir contenido legal real desde el editor.
- La tipografía es legible.
- Los enlaces internos funcionan.
- No se muestran placeholders como contenido legal definitivo.

---

## T-026 — Preparar compatibilidad con Polylang

### Objetivo

Preparar el tema para castellano y catalán.

### Requisitos

- Helpers seguros para Polylang.
- Selector de idioma.
- Menús traducibles.
- Enlaces internos traducibles.
- URLs `/es/` y `/ca/`.
- Traducciones del tema para textos de interfaz.

### Configuración

- Castellano: `es`, idioma por defecto.
- Catalán: `ca`.
- Código de idioma visible también para el idioma por defecto.
- Una página traducida para cada vista.
- Menús separados por idioma.

### Validaciones

- Cambiar de idioma desde header.
- El selector enlaza a la traducción equivalente.
- Si no existe traducción, el comportamiento es seguro.
- No aparecen errores con Polylang desactivado.

---

## T-027 — Actualizar Docker y documentación local

### Objetivo

Documentar el entorno local sin referencias antiguas.

### Archivos

- `README.md`
- `readme.txt`
- `scripts/setup-local.sh`
- `docker-compose.yml` si fuera necesario
- `.env.example`

### Validaciones

- `./scripts/setup-local.sh` inicia WordPress.
- El tema está montado mediante volumen.
- La instalación funciona en `http://localhost:8080`.
- `docker compose down` no elimina datos.
- La documentación coincide con el entorno real.

---

## T-028 — Actualizar empaquetado del tema

### Objetivo

Generar un ZIP limpio para producción.

### Requisitos

`pack.sh` debe:

- Leer la versión desde `style.css`.
- Incluir únicamente el tema.
- Excluir `.DS_Store`, `Thumbs.db` y temporales.
- Crear `dist/clinica-eterna-<version>.zip`.

### Validaciones

- El ZIP se instala desde wp-admin.
- No incluye WordPress.
- No incluye plugins.
- No incluye Storefront.
- Contiene todas las plantillas y assets necesarios.

---

## T-029 — Documentar migración a Arsys

### Objetivo

Preparar una migración reproducible.

### Requisitos

Documentar:

- Exportación de base de datos.
- Copia de `wp-content/uploads`.
- Instalación de WordPress en Arsys.
- Creación de base de datos.
- Instalación de Polylang.
- Subida y activación del tema.
- Importación SQL.
- Reemplazo seguro de URLs.
- Regeneración de enlaces permanentes.
- Verificación de medios y traducciones.

### Validaciones

- La web funciona con el dominio definitivo.
- No quedan URLs locales.
- Las imágenes cargan correctamente.
- Las dos lenguas funcionan.
- Los menús y plantillas permanecen asignados.

---

## T-030 — Crear flujo de actualización desde Figma

### Objetivo

Documentar cómo modificar el tema sin romper otras páginas.

### Requisitos

El documento debe explicar:

1. Identificar el frame modificado.
2. Localizar el patrón o componente asociado.
3. Actualizar tokens si procede.
4. Actualizar CSS específico.
5. Mantener textos e imágenes en WordPress.
6. Revisar escritorio y móvil.
7. Incrementar versión.
8. Actualizar changelog.
9. Generar el ZIP.
10. Subirlo desde wp-admin.

### Validaciones

- Un cambio en Home no modifica estilos de Blog.
- Un cambio de token se refleja globalmente.
- El contenido del editor no se pierde al actualizar el tema.
- El ZIP se puede instalar sobre una versión anterior.

---

## T-031 — Auditoría de accesibilidad

### Validaciones

- Navegación completa con teclado.
- Foco visible.
- Jerarquía correcta de encabezados.
- Imágenes con `alt`.
- Botones y enlaces distinguibles.
- Menú móvil con estados ARIA.
- Contraste suficiente.
- FAQ usable sin JavaScript.

---

## T-032 — Auditoría de rendimiento

### Validaciones

- No se cargan scripts innecesarios.
- CSS específico cargado condicionalmente.
- Imágenes mediante tamaños responsive de WordPress.
- No se cargan fuentes externas sin necesidad.
- No se realizan consultas duplicadas.
- No hay dependencias de plugins salvo Polylang.

---

## T-033 — Pruebas finales de regresión

### Matriz mínima

| Área | Escritorio | Móvil |
|---|---:|---:|
| Inicio | 1440 px | 375 px |
| Categorías | 1440 px | 375 px |
| Tratamientos | 1440 px | 375 px |
| Objetivos | 1440 px | 375 px |
| Contacto | 1440 px | 375 px |
| Blog | 1440 px | 375 px |
| Entrada | 1440 px | 375 px |
| FAQs | 1440 px | 375 px |
| Legal | 1440 px | 375 px |
| Castellano | Sí | Sí |
| Catalán | Sí | Sí |

### Validaciones finales

- No aparecen errores PHP.
- No existen rutas absolutas.
- No existen referencias a Storefront o WooCommerce.
- Todas las páginas cargan con contenido vacío.
- Todas las plantillas aparecen en el editor.
- El cambio de idioma funciona.
- El ZIP contiene únicamente el tema.

## Orden recomendado

```text
T-001 → T-002 → T-003 → T-004 → T-005
                         ↓
                    T-007 + T-008
                         ↓
                    T-009 + T-010
                         ↓
                    T-011 Inicio
                         ↓
          T-012 a T-025 páginas restantes
                         ↓
             T-026 a T-033 documentación y QA
```
