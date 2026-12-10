# Migración de Clínica ETERNA a Arsys

Procedimiento para una migración expresamente autorizada. Este documento no autoriza publicar ni importar datos automáticamente. No generar ZIP salvo petición del usuario.

## Preparación

1. Guardar y verificar copias de BD, uploads, tema, plugins y ajustes. Conservar las copias fuera de la carpeta pública.
2. Revisar la integridad del origen completo antes de importar una exportación. La auditoría del tema no certifica núcleo, plugins, MU-plugins, uploads, usuarios, opciones ni tareas de la BD. Ver el seguimiento histórico de seguridad.
3. Preparar una instalación limpia de WordPress y plugins de fuentes oficiales, PHP compatible y actualizado y configuración nueva. No reutilizar archivos de la instalación comprometida.

## Componentes y datos necesarios

| Componente | Dónde vive / qué trasladar |
| --- | --- |
| Tema independiente clinica-eterna | Código y assets del tema; WordPress >= 6.7, PHP técnico >= 8.0 (desarrollo PHP 8.3) |
| Polylang | Plugin oficial, idiomas ES/CA, relaciones de traducción, menús y widgets en BD |
| FAZ Cookie Manager | Plugin oficial y configuración/inventario en BD; no forma parte del tema |
| Contenido y medios | Páginas, entradas, bloques, metadatos y uploads revisados |
| Integraciones ETERNA | URLs, número, identificadores y destinatarios configurados en esa instalación |

El último inventario documentado de local recoge Polylang 3.9.2 y FAZ 1.40.0. Es una referencia del entorno, no una recomendación de instalar versiones antiguas: usar versiones oficiales compatibles y verificarlas juntas antes del cambio.

## Instalación y configuración

1. Importar únicamente el contenido/BD previamente revisado y copiar los uploads necesarios.
2. Instalar y activar Polylang y FAZ antes de considerar completa la migración del sitio bilingüe y su consentimiento.
3. Instalar el tema independiente. No instalar Storefront o WooCommerce por seguir instrucciones históricas.
4. Sustituir URLs con una herramienta compatible con datos serializados, por ejemplo WP-CLI search-replace con copia y dry-run; nunca reemplazar directamente todo el SQL como texto.
5. Revisar portada, página de entradas, plantillas, traducciones, menús, widgets, permalinks e Integraciones ETERNA. Skin Lab usa https://eternaskinlab.com/ salvo cambio confirmado.
6. El mantenimiento del tema es explícito: vista previa en Herramientas → Mantenimiento ETERNA o `wp eterna maintain`; aplicar solo tras revisar el alcance. No ejecutar generadores históricos para actualizar contenido ya editado.

## Consentimiento y verificación

- FAZ debe estar realmente cargado, no solo nombrado en active_plugins. Sin su API, Maps y GTM permanecen bloqueados y no se ofrecen controles que dependan de un plugin inexistente.
- Trasladar GDPR opt-in, idiomas, categorías, inventario, caducidad y registros conforme a la configuración aprobada. Revisar dominio/cookies y cachés en el nuevo entorno.
- En una sesión nueva sin autenticar: comprobar rechazo, aceptar solo Funcionales y retirar. El mapa debe empezar sin src, cargar únicamente tras el permiso y volver a bloquearse al revocar; comprobar ES/CA y móvil.
- El tema ya no integra GTM, Search Console, correo receptor ni newsletter. Los valores antiguos no deben activar esos servicios tras una importación; los ajustes disponibles son Doctoralia, Tarjeta de regalo, Skin Lab y WhatsApp.
- Verificar las 38 rutas públicas, enlaces, alias de assets históricos, imágenes, horarios y destinos. Los datos legales no confirmados se omiten: no atribuir a esa omisión una validación jurídica.
- El formulario de correo del tema se ha retirado. Comprobar el destino de Doctoralia y los canales manuales; no considerar activa una reserva porque su botón devuelva HTTP 200.

La entrega del tema, la migración de BD y los plugins son operaciones distintas. Revisar núcleo, permisos, tareas y accesos del hosting antes de cerrar la recuperación de seguridad.
