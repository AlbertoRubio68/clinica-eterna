# Reglas del proyecto clinica eterna

## Decisiones confirmadas

- Nombre del proyecto: clinica eterna.
- Slug del tema hijo: `clinica-eterna`.
- Actividad: medicina estética y regenerativa.
- Público: personas a quienes les importa mucho la estética.
- Objetivos: informar sobre servicios y productos y facilitar la reserva de citas.
- Plataforma: WordPress con WooCommerce y Storefront como tema padre.
- Desarrollo local: Docker Compose en WSL2, en `http://localhost:8080`.
- Producción: ZIP del tema hijo subido desde wp-admin.
- Las páginas, menús, ajustes, productos y otros datos de WordPress viven en la base de datos; no se incluyen en el ZIP del tema.

## Entorno local y validaciones

- El entorno oficial de desarrollo es Docker Compose ejecutado desde WSL2.
- La URL canónica de la aplicación es `http://localhost:8080`; las pruebas funcionales y visuales deben realizarse contra esa URL.
- El servicio `wordpress` debe publicar el puerto `8080` del host hacia el puerto `80` del contenedor, y el servicio `db` debe aparecer saludable antes de validar WordPress.
- Antes de cerrar una tarea que afecte al tema, comprueba como mínimo `docker compose config`, `docker compose ps` y una petición HTTP exitosa a `http://localhost:8080/`.
- Si el entorno Docker no está disponible o la aplicación no responde en el puerto 8080, la tarea no se marca como `Completada`; se registra el bloqueo en `docs/ESTADO_TAREAS.md`.
- No uses `docker compose down -v` durante las validaciones: elimina los volúmenes locales y los datos de WordPress.

## Pendientes de confirmar

- Productos, servicios y tratamientos concretos.
- Marca, tono, referencias visuales e imágenes.
- Paleta de colores aprobada.
- Dominio definitivo.
- Flujo y herramienta para reservas.
- Contenido y lógica de los tests y la wishlist.

No conviertas estos pendientes en funciones, mensajes de eficacia médica ni datos de ejemplo presentados como reales. WooCommerce está previsto por el alcance confirmado; no añadas otros plugins sin una decisión expresa. No uses Elementor, Astra Pro ni plugins nulled.

## Reglas de implementación

- Todo el código personalizado de WordPress va dentro de `wp-content/themes/clinica-eterna/`.
- No edites Storefront, WordPress, WooCommerce ni archivos de plugins.
- No pongas CSS de marca en el Customizer. Usa los archivos de `assets/css/`.
- `style.css` contiene únicamente la cabecera del tema: nombre, `Template: storefront`, versión y metadatos.
- Separa los estilos en `tokens.css`, `header.css`, `home.css` y `tienda.css`.
- Carga los estilos en este orden y mediante dependencias: `style.css` → `tokens.css` → `header.css` → `home.css` → `tienda.css`.
- Usa la versión del tema como cache-buster para todos los estilos propios.
- Cada cambio de CSS o PHP que vaya a desplegarse incrementa `Version` en `style.css` y añade una entrada a `CHANGELOG.md`.
- Mantén los textos de interfaz en español.
- Trata `docs/DEFINICION_PRODUCTO.md` como fuente de decisiones confirmadas. Registra ideas no confirmadas como pendientes. Usa `docs/PLAN_MEJORA.md` para el roadmap.

## Trazabilidad y cierre de tareas

- `docs/ESTADO_TAREAS.md` es el registro único del estado de las tareas del backlog.
- Antes de comenzar una tarea, consulta ese registro. Una tarea marcada como `Completada` no se vuelve a desarrollar.
- Una tarea solo se considera terminada cuando, en el mismo cambio, queda marcada como `Completada` con fecha, resumen, validaciones realizadas y archivos afectados.
- Si cambia el alcance de una tarea completada, primero debe marcarse como `Reabierta` y anotarse el motivo; después podrá trabajarse como una nueva iteración.
- Las tareas `Pendiente`, `En curso` o `Bloqueada` deben conservar una nota breve que permita retomar el trabajo sin repetirlo ni perder el contexto.

## Paleta de arranque en `tokens.css`

Los colores aprobados aún están pendientes. Esta paleta es solo una propuesta temporal para que la base visual sea utilizable; no debe describirse como aprobada hasta recibir confirmación. Es nueva para este proyecto y no se ha copiado de otro sitio.

| Token | Valor | Uso propuesto |
| --- | --- | --- |
| `--ce-color-ink` | `#26312E` | Texto principal |
| `--ce-color-forest` | `#23443E` | Acciones y navegación |
| `--ce-color-forest-hover` | `#18352F` | Estado hover de acciones |
| `--ce-color-sage` | `#DFE7E0` | Fondos secundarios |
| `--ce-color-sage-soft` | `#EDF0E9` | Degradado de portada |
| `--ce-color-sage-deep` | `#D3DED6` | Degradado de portada |
| `--ce-color-paper` | `#F7F5F0` | Fondo cálido |
| `--ce-color-white` | `#FFFFFF` | Superficies |
| `--ce-color-white-rgb` | `255, 255, 255` | Transparencias de superficies |
| `--ce-color-forest-rgb` | `35, 68, 62` | Transparencias del color principal |
| `--ce-color-clay` | `#B47B64` | Acento decorativo |
| `--ce-color-clay-rgb` | `180, 123, 100` | Transparencias del acento |
| `--ce-color-muted` | `#68736E` | Texto secundario |
| `--ce-color-line` | `#DEDCD5` | Bordes y separadores |
| `--ce-color-focus` | `#9B563C` | Indicador de foco |

Al aprobar una paleta, actualiza `tokens.css` y esta tabla. No introduzcas colores de marca en hojas ajenas a `assets/css/`.
