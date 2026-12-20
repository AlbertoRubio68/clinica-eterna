# Estado actual y decisiones de Clínica ETERNA

Actualizado: 2026-12-20. Tema: 3.3.102. Registro de tareas: [ESTADO_TAREAS.md](ESTADO_TAREAS.md).

## Arquitectura

Tema clásico independiente, sin Storefront/WooCommerce. Contenido en bloques nativos y datos de navegación/widgets en la base de datos. Polylang ofrece ES/CA; FAZ Cookie Manager es la dependencia de consentimiento. WordPress mínimo técnico 6.7; PHP mínimo técnico 8.0. El desarrollo usa PHP 8.3: mantener una rama soportada y actualizada; los mínimos no son una recomendación de instalar versiones antiguas.

## Referencia por página y decisiones visuales

| Área | Referencia actual |
| --- | --- |
| About ES/CA y móvil | Figma v6 y fotografías originales suministradas |
| Contenido de Objetivos, categorías, FAQ, legales y Blog | Documento editorial v5, con actualizaciones posteriores registradas |
| Inicio | Composición actual aprobada y cambios posteriores del registro; flechas según v4 |
| Cabecera | Desplegables 3.3.88; ajuste de anclaje y CTA móvil 3.3.93; logo azul en cabeceras claras y blanco sobre fotos |
| Portada del Blog | PNG originales específicos para escritorio/móvil aportados el 11/12/2026, tema 3.3.94; compartidos ES/CA |
| Fotografías | Originales disponibles, WebP sin pérdida. Las tres fotos de Proceso de About llevan un oscurecimiento ligero y el texto gana peso. Sin capas, recuadros ni sombras de texto |

El usuario mantiene dos CTA (azul/contorno) y círculos blancos de carrusel como excepción. No restaurar overlays siguiendo un backlog antiguo. La entrada de ácido hialurónico usa las dos fotos originales de cabecera aportadas el 19/12/2026. Quedan cuatro archivos originales del Blog pendientes.

## Datos confirmados

- ETERNA Medicina Estética y Regenerativa, dirección médica Dra. Patricia Correa.
- Passeig de Pere III, 57B, Entresuelo 2ª, 08242 Manresa, Barcelona.
- +34 601 887 005; info@eternamedicinaestetica.com.
- Lunes 10:00–14:30; martes 10:00–14:30 y 15:00–19:30; miércoles 10:00–18:00; jueves 10:00–19:30; viernes 10:00–14:00; fin de semana cerrado.
- Skin Lab: https://eternaskinlab.com/, configurable en Integraciones ETERNA.
- Instagram y TikTok: @drapatriciacorrea.

La titularidad fiscal, NIF/CIF, condiciones especiales y proveedores no confirmados se omiten públicamente, por petición del usuario del 10/12/2026. Esto no equivale a una revisión jurídica ni confirma que el aviso legal definitivo esté completo. No inventar esos datos ni usar la dirección médica como razón social.

## Integraciones vigentes

Solo Doctoralia, Tarjeta de regalo, Eterna Skin Lab y WhatsApp. Retirados GTM, Search Console, correo receptor y newsletter por petición del usuario. Los ajustes antiguos de esos servicios se ignoran; no hay carga de seguimiento, verificación HTML, formulario del tema ni suscripción. El correo público de contacto y el consentimiento funcional del mapa se conservan. Véase [INTEGRACIONES.md](INTEGRACIONES.md).

## Operación y mantenimiento

Las visitas no ejecutan migraciones de contenido. Herramientas → Mantenimiento ETERNA ofrece vista previa por lotes de 20 y aplicación explícita con nonce, permisos, bloqueo y comprobación del hash previo. Guarda copia fuente y revisión antes de cambiar un contenido. Alternativa CLI: `wp eterna maintain` (vista previa) y `wp eterna maintain --apply --user=<administrador>`; no ejecutar contra producción sin una orden expresa.

Los filtros públicos entregan imágenes responsive, destinos Skin Lab y FAQ cerradas sin reescribir los bloques de la BD. Los datos pueden consolidarse después con la herramienta administrativa. Nunca forzar esa consolidación en init.

Los generadores de `scripts/` son herramientas históricas de bootstrap, no sincronizadores de Figma. Por defecto no escriben. Usar un modo explícito y `--apply`; `create-pages.php` conserva lo existente y crea borradores salvo `--publish-new`. Menús y widgets existentes no se borran ni reemplazan.

## CSS compartido con Gutenberg

El mapa de `inc/assets.php` carga en orden layout, tarjetas comunes, Inicio, contenido, bloques Inicio, About, páginas de clínica, layout editorial, ajustes Inicio, contenido editorial e integraciones, seleccionando módulos según la familia. Los fragmentos conservan su orden original para evitar regresiones de cascada. Base, tarjetas, tokens y cabecera son compartidos. Las reglas de posicionamiento de ce-image-card siempre se cargan: los títulos absolutos deben quedar dentro de su tarjeta y nunca sobre el hero. Cada página y su traducción usan el mismo criterio de layout, incluido Regeneración.

## Publicación y límites de validación

No generar ZIP salvo petición; nunca publicar directamente. El tema no incluye BD, uploads ni plugins. Ver [MIGRACION_ARSYS.md](MIGRACION_ARSYS.md). La configuración/activación de FAZ y Polylang deben trasladarse y verificarse por separado.

El acceso a Docker Desktop ha estado bloqueado por permisos al motor. Compose config y las pruebas HTTP/PHP portátiles/navegador no sustituyen `compose ps` ni la revisión completa de los volúmenes. Mantener el bloqueo en el registro mientras siga vigente.
