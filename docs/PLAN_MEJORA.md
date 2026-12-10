> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Plan de mejora

El roadmap mantiene separadas las tareas de base y las funciones que dependen de decisiones del negocio.

## Fase 1 — Confirmar la definición

- Aprobar identidad, tono, referencias, imágenes y paleta.
- Definir catálogo, categorías, servicios y la información necesaria en cada ficha.
- Definir el flujo de reserva y decidir si requiere integración adicional.
- Especificar el test, sus resultados y los datos que se recogerán.
- Precisar wishlist, dominio y textos legales.

## Fase 2 — Construir contenido y navegación

- Crear páginas y asignar menús en WordPress.
- Configurar las páginas de tienda, carrito y cuenta de WooCommerce.
- Cargar categorías y productos aprobados.
- Preparar acerca de, contacto, FAQs, blog y páginas legales con contenido aprobado.

## Fase 3 — Aplicar la identidad visual aprobada

- Reemplazar la paleta provisional de `assets/css/tokens.css`.
- Incorporar logotipo y fotografía aprobada desde el tema o la biblioteca de medios.
- Afinar navegación, portada, catálogo, fichas y vistas móviles según las referencias recibidas.

## Fase 4 — Completar funciones específicas

- Implementar el flujo de citas después de confirmar el proceso y la herramienta.
- Diseñar y desarrollar el test y sus resultados después de aprobar preguntas, reglas y privacidad.
- Resolver wishlist después de especificar su alcance y aprobar cualquier plugin requerido.

## Fase 5 — Preparar cada actualización

- Revisar el contenido y configuración de WordPress por separado del tema.
- Incrementar versión del tema y actualizar `CHANGELOG.md` para los cambios CSS/PHP.
- Generar con `./pack.sh` el ZIP instalable y subirlo desde wp-admin.
