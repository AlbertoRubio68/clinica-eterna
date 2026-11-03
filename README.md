# clinica eterna

Base de WordPress con el tema clásico independiente `clinica-eterna`.

## Desarrollo local

Requisitos: Docker Desktop con integración WSL2 y el comando `docker compose` disponible desde WSL. El compose publica WordPress siempre en el puerto `8080` del host.

1. Copia `.env.example` como `.env`. Las credenciales del ejemplo son solo para el entorno local.
2. Ejecuta `./scripts/setup-local.sh` o `docker compose up -d`.
3. Abre [http://localhost:8080](http://localhost:8080) y completa el asistente de instalación de WordPress.
4. En **Apariencia → Temas**, activa `clinica-eterna`, que ya está montado en el contenedor.
5. Crea las páginas y menús desde wp-admin; asigna una página de inicio en **Ajustes → Lectura** para poder añadir bloques editables bajo la portada. Configura desde ahí entradas y el resto del contenido. Todo se guarda en WordPress, fuera del ZIP del tema.

La URL canónica para desarrollar y validar la aplicación es [http://localhost:8080](http://localhost:8080). Antes de cerrar cambios, ejecuta `docker compose config`, comprueba que `docker compose ps` muestra MariaDB como saludable y WordPress activo, y verifica que `curl --fail http://localhost:8080/` devuelve una respuesta correcta. No uses `docker compose down -v`, porque elimina los volúmenes locales.

El tema incluye una estructura clásica autónoma y una portada con presentación editable. No se crean servicios, productos, formularios de reserva ni afirmaciones clínicas de ejemplo.

Para Polylang, instala y configura el plugin desde wp-admin con castellano (`es`) como idioma por defecto y catalán (`ca`) como segundo idioma. Crea las traducciones de las páginas y asigna un menú principal por idioma; el tema muestra códigos de idioma y resuelve los enlaces traducidos cuando la API de Polylang está disponible. Sin Polylang, el tema funciona con una sola lengua y sus rutas internas de fallback.

Las páginas de contacto, FAQs y legales son estructuras editables: no publican datos de contacto, preguntas clínicas ni textos legales hasta que el negocio los confirme.

Para detener el entorno sin borrar sus datos: `docker compose down`. Para reiniciarlo: `docker compose up -d`. El comando `docker compose down -v` también borra la base de datos y los archivos locales guardados en volúmenes.

## Crear el ZIP para producción

Ejecuta `./pack.sh`. El archivo `dist/clinica-eterna-<versión>.zip` contiene únicamente la carpeta del tema, lista para subir desde **Apariencia → Temas → Añadir tema → Subir tema**. El contenido guardado en WordPress no forma parte del ZIP.

Antes de desplegar cambios PHP o CSS, incrementa la versión en `wp-content/themes/clinica-eterna/style.css` y registra el cambio en `CHANGELOG.md`.

## Documentación

- [Definición de producto](docs/DEFINICION_PRODUCTO.md): decisiones confirmadas y pendientes.
- [Plan de mejora](docs/PLAN_MEJORA.md): fases propuestas y condiciones para avanzar.
- [Estado de tareas](docs/ESTADO_TAREAS.md): registro de tareas completadas, en curso y pendientes.
- [Reglas del proyecto](AGENTS.md): estructura, estilos, paleta provisional y límites de implementación.
