# Cuentas e integraciones de ETERNA

Los ajustes están en **WordPress → Ajustes → Integraciones ETERNA**. Los identificadores públicos y las URL se guardan en WordPress. El ZIP del tema contiene el código, mientras que los ajustes se configuran en cada instalación.

| Servicio | Configuración |
| --- | --- |
| Google Tag Manager | Usa un contenedor web revisado. Pega su ID GTM en WordPress una vez configurados los activadores y el consentimiento. Mantén una sola fuente de inserción del contenedor. |
| Google Analytics 4 | Crea el flujo web para el dominio definitivo y configura su ID G en el contenedor. Usa el evento ce_site_view para medir la visita de forma explícita. |
| Google Search Console | Añade una propiedad para el dominio definitivo. Una propiedad de dominio se verifica mediante DNS. Para una propiedad de prefijo de URL puedes pegar el valor de la etiqueta de verificación en WordPress. Envía el sitemap público de WordPress en /wp-sitemap.xml o el de tu plugin SEO. |
| Google Business Profile | Actualiza la ficha existente con el dominio y el enlace de reserva cuando estén confirmados. WordPress publica datos estructurados de la clínica y enlaza a la ficha desde Contacto. |
| Google Ads | Vincula Google Ads con GA4 si vas a importar un evento clave, o usa una etiqueta de Google Ads con el identificador y la etiqueta de conversión de la cuenta. Elige una sola fuente para contabilizar cada acción. |
| Meta y TikTok | El punto de integración es Tag Manager. Los píxeles quedan desactivados hasta comprobar la elegibilidad de la clínica y el alcance autorizado en cada cuenta. Mantén fuera de estas plataformas los clics de solicitud o reserva y los datos que puedan revelar atención sanitaria. |
| WhatsApp Business | El enlace de Contacto usa el número configurado. El número de la clínica está precargado. La cuenta Business se gestiona en WhatsApp. |
| Doctoralia | Pega el enlace público HTTPS de reserva de Doctoralia España. La cabecera y los botones de cita usan ese destino cuando está configurado. El formulario sigue disponible desde Contacto si hay correo receptor. |
| Formulario | Guarda el correo receptor para mostrar el formulario de contacto y valoración. Configura y verifica el transporte de correo y una entrega real a ese buzón. |
| Newsletter | Cuando elijas un proveedor, pega la URL HTTPS de su formulario público de suscripción. Se añade un enlace al pie. La captación y la baja se gestionan en el proveedor por separado. |

## Etiquetas y consentimiento

- El tema carga el contenedor solo para visitantes de Inicio y Sobre nosotros que acepten al menos una categoría. Las páginas de contacto, tratamientos, solicitudes, cuenta y tienda quedan fuera de la medición del tema. El panel y el enlace para modificar la elección están disponibles en las páginas públicas cuando se configura GTM.
- Usa activadores por evento personalizado y controles adicionales de consentimiento. Para GA4 exige analytics_storage. Para una etiqueta publicitaria aprobada exige ad_storage y cualquier requisito propio de la plataforma. El tema mantiene ad_personalization y ad_user_data en denied. Los productos o etiquetas que requieran estos permisos necesitan otra configuración revisada.
- En el contenedor, configura el modo básico. Desactiva las visitas automáticas, la medición mejorada de formularios y clics salientes, el autoetiquetado que lea datos de formulario, las conversiones mejoradas, la coincidencia avanzada y el remarketing de la clínica. Usa valores fijos o redactados para los parámetros de ubicación, título y referencia, sin enviar el enlace de Doctoralia, parámetros de URL ni detalles de salud. Revisa las solicitudes de red con Tag Assistant y las herramientas de cada plataforma.
- Los eventos del tema contienen solo el nombre del evento, sin campos del formulario ni URL de destino.

| Evento | Significado |
| --- | --- |
| ce_site_view | Vista de una página informativa incluida en la medición tras el consentimiento. |
| ce_contact_click | Clic en un botón de cita que lleva al contacto interno. |
| ce_booking_click | Clic hacia Doctoralia. Una reserva confirmada requeriría una señal del proveedor y la revisión del uso de esa señal. |

La ficha de Google Maps se carga al pulsar **Cargar mapa**. El enlace **Abrir en Google Maps** está disponible también sin JavaScript.

## Formularios y verificación

El formulario pide nombre, correo, teléfono opcional y el tipo de solicitud. El correo y los datos introducidos van al buzón receptor mediante WordPress. El tema no guarda el contenido de la solicitud en la base de datos ni envía eventos de formulario a plataformas de publicidad. La confirmación indica que se recibió una solicitud, con independencia de que se confirme una cita más adelante.

En el entorno local se desactivó la carga automática de GTM4WP y se conservó su configuración. Si también está activo en producción, revisa su contenedor y desactiva el plugin antes de guardar el ID en Integraciones ETERNA. La web local mantiene la indexación desactivada.

Referencias oficiales: [Consent Mode](https://developers.google.com/tag-platform/security/concepts/consent-mode), [Verificación en Search Console](https://support.google.com/webmasters/answer/9008080?hl=es), [Enlaces de reserva en Google Business Profile](https://support.google.com/business/answer/6218037?hl=es), [Reserva de Doctoralia](https://pro.doctoralia.es/blog/clinicas/widget-agendamiento-en-linea), [Guía de cookies de la AEPD](https://www.aepd.es/guias/guia-cookies.pdf), [Protección de datos en GA4](https://support.google.com/analytics/answer/6366371?hl=es) y [Política de datos de TikTok](https://ads.tiktok.com/resources/help/article/how-to-resolve-notifications-of-potentially-prohibited-data-sharing-on-tiktok).
