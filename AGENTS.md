# Reglas del proyecto Clínica ETERNA

## Arquitectura y alcance actual

- Tema clásico independiente `clinica-eterna`, sin tema padre ni dependencia de WooCommerce. No añadir `Template: storefront`.
- Código propio en `wp-content/themes/clinica-eterna/`. No editar núcleo ni plugins.
- Entorno de desarrollo: Docker Compose en WSL2, URL canónica `http://localhost:8080/`.
- Páginas, bloques, traducciones, menús, widgets y ajustes viven en WordPress, fuera del tema.
- Castellano y catalán son obligatorios en los cambios públicos, también en móvil.
- Consultar `docs/ESTADO_ACTUAL.md` para decisiones y mapa de diseño; `docs/ESTADO_TAREAS.md` es el registro operativo único. Los backlogs v1/v2 son históricos.
- La tienda es externa: `https://eternaskinlab.com/`. URL editable en Integraciones ETERNA.

## Preferencias confirmadas del usuario

- Conservar las fotografías originales disponibles. Las tres fotos de Proceso de About llevan un oscurecimiento ligero por petición del usuario. Mantener el brillo original en el resto de fotos y prescindir de fondos oscuros y sombras de texto.
- About usa Figma v6. El contenido editorial de categorías, FAQs, legales y entradas parte de v5. Las flechas de Inicio siguen la referencia v4 aprobada.
- No cambiar los horarios actuales por compararlos con mockups.
- Dos estilos de CTA: azul sólido y contorno transparente. Los controles de carrusel blancos son la excepción expresa de diseño.
- Mostrar Instagram y TikTok de @drapatriciacorrea; no Facebook/YouTube.
- No generar ZIP salvo petición nueva. Nunca desplegar directamente a producción.
- No inventar datos fiscales, condiciones comerciales, credenciales médicas ni proveedores. Si falta un dato legal, omitirlo de la salida pública y registrar la revisión pendiente internamente.

## Implementación

- `style.css` contiene metadatos, requisitos mínimos y versión. Cada cambio desplegable de CSS/PHP incrementa versión y actualiza `CHANGELOG.md`.
- Colores y medidas comunes en `assets/css/tokens.css`; fuentes locales en typography.css. No introducir CSS de marca en Customizer.
- `inc/assets.php` conserva el orden de la cascada y carga los módulos CSS de cada familia tanto en la web como en Gutenberg. Consultar ese mapa antes de mover reglas.
- No actualizar contenido, opciones ni revisiones al recibir visitas públicas. Mantenimiento explícito desde Herramientas → Mantenimiento ETERNA o `wp eterna maintain`.
- Mantenimiento: vista previa, permiso administrativo, nonce o CLI autorizado, lotes limitados, control de cambios concurrentes, bloqueo y copias/revisiones. No desactivar KSES globalmente.
- Generadores históricos: vista previa por defecto, `--apply` y alcance explícito para escribir. Conservar páginas, títulos, estados, menús y widgets editados; no usar borrado definitivo como actualización.
- Usar imágenes con dimensiones y lazy bajo el primer bloque visible; hero eager/prioritario y selección nativa de variantes mediante picture. Los bloques originales siguen editables.
- Recursos consolidados: mantener alias/redirects de rutas históricas y referencias de revisiones. Conservar fuentes y licencias.

## Validación y trazabilidad

- Antes de cerrar cambios: `docker compose config`, `docker compose ps` con MariaDB saludable y WordPress activo, y HTTP correcto en localhost:8080.
- Si Docker no está disponible, registrar el bloqueo y las pruebas alternativas; no marcar formalmente la tarea Completada.
- No ejecutar `docker compose down -v`: elimina los datos locales.
- Verificar sintaxis PHP/JS apropiada, ES/CA y los tamaños afectados. No enviar correos, reservas o formularios sin autorización para esa prueba.
- Registrar cada tarea una sola vez. Una tarea completada que cambia de alcance se reabre con motivo; conservar su historial y la evidencia anterior.
- Seguridad de producción: conservar el contexto de `docs/REVISION_PRODUCCION_2026-11-27.md`. Una revisión de tema/HTML no certifica núcleo, plugins, BD, cron ni una exportación completa.
