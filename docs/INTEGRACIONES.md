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
| WhatsApp Business | Botón flotante en todas las páginas, enlace en el pie y acceso de Contacto, con el mismo número configurable. Está precargado +34 601 887 005. El mensaje inicial cambia entre castellano y catalán según la página. Vaciar el número oculta los accesos. La cuenta Business se gestiona en WhatsApp. |
| Doctoralia | Pega el enlace público HTTPS de reserva de Doctoralia España. La cabecera y los botones de cita usan ese destino cuando está configurado. El formulario sigue disponible desde Contacto si hay correo receptor. |
| Tarjeta de regalo | Pega la URL HTTPS definitiva en este campo. Hasta entonces, el botón junto a Reserva cita se muestra desactivado; al guardar la URL se convierte en un enlace. El mismo destino se usa en castellano y catalán. |
| Formulario | Guarda el correo receptor para mostrar el formulario de contacto y valoración. Configura y verifica el transporte de correo y una entrega real a ese buzón. |
| Newsletter | Cuando elijas un proveedor, pega la URL HTTPS de su formulario público de suscripción. Se añade un enlace al pie. La captación y la baja se gestionan en el proveedor por separado. |

## Etiquetas y consentimiento

WhatsApp utiliza [el enlace oficial de inicio de chat](https://faq.whatsapp.com/5913398998672934), con un saludo genérico editable por el visitante antes de enviarlo. El sitio no carga un chat externo ni envía mensajes automáticamente. Esta integración abre WhatsApp Business del número configurado si ese número está registrado en Business; no registra ni verifica la cuenta, ni configura la API de Meta o respuestas automáticas. El acceso flotante se oculta mientras esté abierto el panel de cookies.

- El tema carga el contenedor solo para visitantes de Inicio y Sobre nosotros que acepten explícitamente la categoría Analíticas en FAZ. Las páginas de contacto, tratamientos, solicitudes, cuenta y tienda quedan fuera de la medición del tema. FAZ ofrece el panel y la retirada del permiso en todas las páginas públicas, aunque GTM esté vacío.
- Usa activadores por evento personalizado y controles adicionales de consentimiento. Para GA4 exige analytics_storage. Para una etiqueta publicitaria aprobada exige ad_storage y cualquier requisito propio de la plataforma. FAZ es la única fuente de las señales Consent Mode; la medición del tema depende de analytics. No se han configurado herramientas publicitarias. Los productos o etiquetas que requieran estos permisos necesitan otra configuración revisada.
- En el contenedor, configura el modo básico. Desactiva las visitas automáticas, la medición mejorada de formularios y clics salientes, el autoetiquetado que lea datos de formulario, las conversiones mejoradas, la coincidencia avanzada y el remarketing de la clínica. Usa valores fijos o redactados para los parámetros de ubicación, título y referencia, sin enviar el enlace de Doctoralia, parámetros de URL ni detalles de salud. Revisa las solicitudes de red con Tag Assistant y las herramientas de cada plataforma.
- Los eventos del tema contienen solo el nombre del evento, sin campos del formulario ni URL de destino.

| Evento | Significado |
| --- | --- |
| ce_site_view | Vista de una página informativa incluida en la medición tras el consentimiento. |
| ce_contact_click | Clic en un botón de cita que lleva al contacto interno. |
| ce_booking_click | Clic hacia Doctoralia. Una reserva confirmada requeriría una señal del proveedor y la revisión del uso de esa señal. |

La ficha de Google Maps se carga únicamente después de aceptar Funcionales en FAZ. Retirar esa categoría recarga la página con el iframe bloqueado y sin src. El enlace **Abrir en Google Maps** está disponible también sin JavaScript.

## Formularios y verificación

El formulario pide nombre, correo, teléfono opcional y el tipo de solicitud. El correo y los datos introducidos van al buzón receptor mediante WordPress. El tema no guarda el contenido de la solicitud en la base de datos ni envía eventos de formulario a plataformas de publicidad. La confirmación indica que se recibió una solicitud, con independencia de que se confirme una cita más adelante.

En el entorno local se desactivó la carga automática de GTM4WP y se conservó su configuración. Si también está activo en producción, revisa su contenedor y desactiva el plugin antes de guardar el ID en Integraciones ETERNA. La web local mantiene la indexación desactivada.

Referencias oficiales: [Consent Mode](https://developers.google.com/tag-platform/security/concepts/consent-mode), [Verificación en Search Console](https://support.google.com/webmasters/answer/9008080?hl=es), [Enlaces de reserva en Google Business Profile](https://support.google.com/business/answer/6218037?hl=es), [Reserva de Doctoralia](https://pro.doctoralia.es/blog/clinicas/widget-agendamiento-en-linea), [Guía de cookies de la AEPD](https://www.aepd.es/guias/guia-cookies.pdf), [Protección de datos en GA4](https://support.google.com/analytics/answer/6366371?hl=es) y [Política de datos de TikTok](https://ads.tiktok.com/resources/help/article/how-to-resolve-notifications-of-potentially-prohibited-data-sharing-on-tiktok).

## FAZ Cookie Manager — configuración local 2026-11-26

FAZ 1.40.0 es el único gestor. El panel antiguo del tema se ha retirado y sus preferencias locales no se migran como consentimiento. Se ha seleccionado GDPR opt-in para todos los visitantes, ES/CA mediante Polylang, caducidad de 180 días, registro local durante 12 meses y Consent Mode básico. TCF, geolocalización, estadísticas propias de FAZ y excepciones de pagos/antispam están desactivados. Se conserva un botón de retirada de FAZ y el enlace localizado del pie.

Se ha ejecutado un escaneo de las 40 páginas locales. El inventario incluye fazcookie-consent (necesaria, 180 días) y pll_language (funcional, un año). Las cookies de autenticación de WordPress no se presentan como cookies de los visitantes. La categoría Funcionales incluye la preferencia de idioma y el servicio Google Maps. El bloqueo de cookies emitidas por PHP está activado para respetar también esa clasificación. La tabla publicada en la política usa el inventario de FAZ; los datos legales del titular pendientes no se inventan.

El GTM de ETERNA está vacío: no hay contenedor de seguimiento activo. Antes de añadir uno, declarar sus cookies reales, revisar sus etiquetas y comprobar aceptar solo Funcionales / solo Analíticas / rechazo / retirada con tráfico de red. No usar el escaneo de la sesión administrativa como certificado de ausencia de cookies de terceros. Google Maps se declara como servicio externo y se bloquea completo; sus cookies de dominio Google dependen del navegador y deben verificarse también en producción.

Los ajustes y registros del plugin están en la base de datos y el plugin en el volumen de WordPress: no forman parte del ZIP del tema. Para producción, migrar plugin y ajustes, revisar dominio/cookies, vaciar cachés y repetir escaneo y pruebas con una sesión nueva sin autenticar. Queda pendiente verificar Docker desde una sesión con acceso al motor; la web local sí está accesible en el navegador.
Validación adicional: peticiones HTTP nuevas sin autenticación a las 38 URLs de páginas/entradas expuestas por REST y ambas portadas, todas 200, sin Set-Cookie ni cargas declaradas mediante src externo en script/iframe/img antes del consentimiento. Los estilos propios no importan fuentes ni CSS externos. Se han probado en el navegador ES/CA el rechazo, la aceptación, la selección funcional y la retirada; mapa sin src antes/después del rechazo y con src tras el permiso. Rechazo conservado al cambiar de idioma. Interfaz y botones comprobados en 320 px y tamaño normal, con WhatsApp oculto mientras se muestra el panel. El registro de FAZ recoge aceptación, rechazo y consentimiento parcial. Pruebas aisladas de disponibilidad de FAZ, separación de categorías, eventos repetidos y revocación: scripts/check-faz-consent.cjs.

Al introducir una herramienta o finalidad nueva, declarar su inventario y usar Invalidate all consents antes de ponerla en servicio; no reutilizar la aceptación de categorías que antes no se ofrecían. Las descripciones y duraciones de fazcookie-consent y pll_language se completan en los campos nativos ES/CA una sola vez mediante el modelo del plugin. Los valores anteriores quedan en ce_faz_inventory_before_i18n y la marca de migración en ce_faz_inventory_i18n_v1. No se han modificado archivos del plugin.
