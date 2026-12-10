# Flujo de cambios desde Figma

La referencia vigente se determina por página en [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md): About v6; contenido editorial v5; flechas de Inicio v4 y cambios posteriores del registro. Los documentos v1/v2 describen etapas históricas.

1. Consultar el registro operativo y la orden del usuario. Identificar el frame y la sección afectados.
2. Localizar los bloques/plantillas y módulos CSS de esa familia en inc/assets.php. Conservar la edición en WordPress y compartir estilos con Gutenberg.
3. Mantener fotografías originales, horarios, ES/CA y móvil. No restaurar fondos oscuros ni sombras siguiendo una captura histórica.
4. Separar visualización pública de cambios persistentes de contenido. Utilizar la herramienta de mantenimiento con vista previa y copias; los generadores antiguos no sincronizan contenido editado.
5. Comprobar responsive, destinos, teclado, imágenes y consentimiento cuando proceda. No enviar mensajes/formularios sin autorización para la prueba.
6. Incrementar versión para PHP/CSS desplegable, actualizar CHANGELOG y el registro. Documentar qué se comprobó y los bloqueos reales.
7. No generar ZIP ni publicar salvo nueva petición expresa. Una actualización de tema no migra BD, widgets ni plugins.

Comparación opcional: scripts/compare-figma.py genera una comparación local con Pillow y Playwright cuando el entorno lo permite. Sus dependencias y acceso deben verificarse; no interpretar una captura como certificación de todas las páginas o de su contenido clínico/legal.
