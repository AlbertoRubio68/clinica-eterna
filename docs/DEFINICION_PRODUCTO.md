# Definición de producto — clinica eterna

Este documento es la fuente de decisiones del proyecto. Una propuesta no se considera confirmada hasta que se apruebe explícitamente.

## Confirmado

- **Tarjeta de regalo (2026-12-01):** botón junto a Reserva cita en la cabecera de escritorio, localizado en castellano y catalán. Su destino se configurará después; hasta entonces permanece desactivado.

- **Botones (2026-12-01):** el sitio usa dos variantes de acción: contorno transparente y azul sólido. Comparten comportamiento de hover, foco visible y tamaño táctil; se aplican en castellano y catalán.

- **Datos de contacto actualizados (2026-11-27):** correo público info@eternamedicinaestetica.com; horario de los jueves 10:00–19:30.

- **Negocio:** medicina estética y regenerativa.
- **Público objetivo:** personas a quienes les importa mucho la estética.
- **Objetivo del sitio:** informar sobre los servicios y productos y facilitar la reserva de citas.
- **Plataforma:** WordPress, WooCommerce y Storefront como tema padre; el código propio se aloja en el tema hijo `clinica-eterna`.
- **Desarrollo:** Docker Compose en WSL2, disponible localmente en `http://localhost:8080`.
- **Actualización de producción:** subir un ZIP del tema hijo desde wp-admin; no se usa FTP.
- **Secciones previstas:** inicio, categorías, ficha de producto, landing del test, resultados del test, inicio de sesión, carrito, cuenta, wishlist, acerca de, contacto, blog, entrada de blog, FAQs y páginas legales.
- Los menús, páginas, productos, ajustes y demás contenido de WordPress pueden guardarse en la base de datos y no forman parte del ZIP del tema.

## Pendiente

- Listado, descripción, precio y clasificación de productos, tratamientos y servicios.
- Marca, tono verbal, referencias visuales, logotipo, fotografía y otros recursos gráficos.
- Aprobación de colores. La paleta en `tokens.css` es provisional.
- Dominio de producción y URL local definitiva, si cambia de `http://localhost:8080`.
- Cómo se reservarán las citas: contacto, agenda externa, herramienta de reservas u otro flujo.
- Propósito, preguntas, resultados y tratamiento de datos del test.
- Requisitos funcionales para wishlist y cualquier plugin que pudiera requerir.
- Textos legales y contenido clínico revisado por el negocio.

## Límites actuales

- La portada puede renderizar productos destacados que ya existan, pero no inventa productos, tratamientos, testimonios, resultados ni credenciales.
- Storefront y WooCommerce aportan las plantillas estándar de tienda, producto, carrito y cuenta una vez instalados y configurados.
- El tema no implementa reservas, test, resultados personalizados ni wishlist mientras sus requisitos sigan pendientes.
- Las páginas de contenido, categorías, menús, ajustes y páginas legales se crean en wp-admin; el ZIP no migra la base de datos.
