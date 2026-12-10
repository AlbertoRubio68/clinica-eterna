# Cuentas e integraciones de ETERNA

Actualizado para el tema **3.3.90**, 10 de diciembre de 2026. Ajustes en **WordPress → Ajustes → Integraciones ETERNA**. Su configuración se guarda en WordPress, fuera del tema.

| Integración disponible | Configuración |
| --- | --- |
| Doctoralia | URL HTTPS de reserva de Doctoralia España. Los CTA de cita usan ese destino cuando está configurado; si está vacío, llevan a Contacto. |
| Tarjeta de regalo | URL HTTPS definitiva. Sin URL, los botones de regalo quedan desactivados. Destino común ES/CA. |
| Eterna Skin Lab | URL HTTPS de tienda; valor inicial https://eternaskinlab.com/. Se aplica a cabecera, pie y secciones de Inicio/About ES/CA. |
| WhatsApp Business | Número internacional; valor inicial +34 601 887 005. Vaciarlo oculta los accesos del tema. El mensaje se adapta a ES/CA. |

Por petición del usuario se han retirado Google Tag Manager, Google Search Console, correo de recepción y newsletter. Ya no se insertan el contenedor ni los eventos de GTM, la etiqueta de verificación, el formulario de solicitudes o el enlace de suscripción. Los cuatro valores antiguos quedan ignorados al leer ajustes y excluidos al guardarlos. No se realizan borrados de opciones durante las visitas.

El correo informativo de la clínica, info@eternamedicinaestetica.com, permanece como dato de contacto y enlace mailto. La retirada del receptor elimina el formulario del tema y sus acciones de envío; no crea un formulario alternativo ni envía correos de prueba. Doctoralia, teléfono y WhatsApp mantienen sus canales.

## Google Maps y consentimiento

FAZ Cookie Manager sigue gestionando las preferencias y su retirada en ES/CA. Su API debe estar cargada. El iframe de Maps empieza sin src, se activa tras aceptar Funcionales y vuelve a bloquearse al retirar esa categoría. El enlace Abrir en Google Maps sigue disponible. Eliminar GTM no elimina el consentimiento del mapa.

El plugin, sus ajustes, categorías, inventario y registros se guardan fuera del tema. La configuración local documentada usa FAZ 1.40.0 y Polylang 3.9.2; esas versiones son una referencia del entorno. Usar paquetes oficiales compatibles y revisar el inventario real al migrar. Repetir rechazo, aceptación funcional y retirada en una sesión nueva; ver [MIGRACION_ARSYS.md](MIGRACION_ARSYS.md).

La preferencia local antigua del tema no se convierte en consentimiento FAZ. Se conserva la localización nativa de botones e inventario; no se han modificado archivos del plugin ni las decisiones guardadas de los visitantes.

## Validación

`scripts/check-faz-consent.cjs` comprueba disponibilidad de FAZ, separación de categorías, eventos repetidos, retirada del mapa y ausencia de GTM incluso ante una configuración antigua. No usa red ni WordPress. Las comprobaciones de la simplificación y sus bloqueos se registran en [ESTADO_TAREAS.md](ESTADO_TAREAS.md).
