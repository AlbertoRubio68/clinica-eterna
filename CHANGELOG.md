# Registro de cambios

## 3.3.104 — 2026-12-20

- Retira la franja adicional de reserva tras el contenido de Contacto en ES y CA. Los botones de la cabecera y de la página mantienen el enlace a Doctoralia.

## 3.3.103 — 2026-12-20

- Compacta la franja inferior del pie. El copyright y los enlaces comparten fila cuando caben, con espacio reservado para los accesos flotantes a WhatsApp y cookies.

## 3.3.102 — 2026-12-20

- Sustituye el carrusel de valoraciones de Inicio y About en ES/CA por el shortcode de Trustindex para reseñas de Google. La sección se oculta si WordPress no reconoce el shortcode.

## 3.3.101 — 2026-12-20

- Retira el crédito de diseño de Fuego Haus del pie de página en castellano y catalán.

## 3.3.100 — 2026-12-20

- Acerca las flechas de Tratamientos y Objetivos 0,25 rem a sus etiquetas en el escritorio ES/CA y conserva la separación visual entre opciones.

## 3.3.99 — 2026-12-20

- Iguala visualmente la separación entre las opciones del menú de escritorio en ES/CA. La flecha de cada desplegable marca el final de su elemento y la lista aplica el mismo espacio después de cada opción.

## 3.3.98 — 2026-12-20

- Reduce en 0,5 rem el espacio después de Tratamientos y Objetivos en el menú de escritorio, también en catalán.

## 3.3.97 — 2026-12-19

- Actualiza la cabecera de la entrada de ácido hialurónico en castellano y catalán con los PNG originales de escritorio y móvil. La portada elige la imagen según el ancho de pantalla.

## 3.3.96 — 2026-12-19

- Oscurece ligeramente las tres fotos originales de Proceso en About y refuerza el peso de sus títulos y párrafos en castellano y catalán, también en móvil.

## 3.3.95 — 2026-12-19

- Corrige el icono del botón flotante de WhatsApp en todas las páginas e idiomas. El dibujo pasa a formar parte del botón y evita el cuadrado blanco cuando no se carga el CSS de Contacto.

## 3.3.94 — 2026-12-11

- Sustituye la portada del Blog por las dos imágenes originales PNG aportadas: escritorio 681×681 y móvil 375×600, sin recomprimir ni alterar el color.
- Selección nativa mediante picture hasta 767 px, con dimensiones, carga prioritaria y encuadre específico por dispositivo; compartida por castellano y catalán.
- Recursos propios del Blog: About conserva su fotografía. Sin capas oscuras, sombras, ZIP ni publicación.

## 3.3.93 — 2026-12-11

- Ajusta el anclaje del menú móvil para que no sobresalga 3 px en pantallas de 320 px con barra de scroll clásica.
- Mantiene texto blanco, fondo y borde azul en los CTA de reserva y regalo del menú móvil: el estilo genérico de los enlaces ya no cambia el texto de Reserva cita a negro.
- Completa la revisión visual ES/CA de páginas y estados interactivos. Sin ZIP ni publicación.

## 3.3.92 — 2026-12-11

- Permite que el cuerpo se ajuste al ancho útil en pantallas pequeñas, incluida la barra de scroll clásica: elimina el mínimo fijo de 320 px que provocaba 15 px de desbordamiento en un viewport de 320 px.
- Revisión de composición de las 38 páginas ES/CA: hero, secciones inferiores, tarjetas, pies, desplegables y carruseles. Evidencia y límites en el registro; no se reintroducen capas oscuras ni sombras.
- Sin ZIP ni publicación.

## 3.3.91 — 2026-12-11

- Corrige los títulos de tarjetas que se superponían al hero en Objetivos, Tecnología y catálogos: los estilos base de ce-image-card se habían quedado en un módulo cargado solo en algunas páginas al dividir CSS en 3.3.89.
- Extrae cards.css común para todas las familias y Gutenberg. Cada imagen y título vuelve a quedar contenido en su tarjeta; no cambia los textos ni los hero, fotos, fondos o sombras.
- Verifica posición de títulos además de ancho de página e imágenes; evidencias y límites en el registro. Sin ZIP ni publicación.

## 3.3.90 — 2026-12-10

- Retira Google Tag Manager, Search Console, correo de recepción y newsletter de Integraciones ETERNA; los valores antiguos quedan ignorados al leer y excluidos al guardar.
- Elimina la carga de GTM, su seguimiento y la etiqueta de verificación, el formulario/envío de solicitudes y el enlace de newsletter. Conserva Doctoralia, tarjeta regalo, Skin Lab, WhatsApp y el consentimiento funcional del mapa en ES/CA.
- Actualiza documentación y validaciones. Sin ZIP ni publicación.

## 3.3.89 — 2026-12-10

- Retira las migraciones de init y añade mantenimiento administrativo/CLI explícito con vista previa, lotes, permisos, hashes, bloqueo y copias/revisiones.
- Entrega variantes de fotos con picture, dimensiones y carga diferida; conserva originales y bloques editables.
- Centraliza Skin Lab, omite datos legales desconocidos y notas internas por petición del usuario y unifica las FAQ cerradas en ES/CA.
- Declara WordPress 6.7/PHP 8.0 como mínimos técnicos, comprueba FAZ en ejecución y modulariza CSS por familia compartiendo la cascada con Gutenberg.
- Protege los generadores históricos, documenta las dependencias y consolida recursos idénticos manteniendo alias compatibles. Limpia metadatos de descarga y documentación contradictoria.
- Sin ZIP ni publicación. Validaciones y bloqueo Docker detallados en el registro.


## 3.3.88 — 2026-12-07

- Ajusta el espacio de la cabecera con los nuevos desplegables y mantiene la navegación completa en una sola fila desde 1280 px, también en catalán. En anchos inferiores usa el menú plegable, con botones de 44 px y desplazamiento interior.
- Renueva la versión de los assets después del ajuste responsive y conserva el cierre accesible con Escape.

## 3.3.87 — 2026-12-07

- Añade desplegables de Tratamientos (seis categorías) y Objetivos (doce secciones actuales) en la cabecera, en castellano y catalán. Los rótulos y enlaces se obtienen de las páginas publicadas; conserva los submenús que se hayan configurado manualmente en WordPress.
- Abre las opciones al pasar el ratón o navegar con teclado, mantiene los enlaces principales y añade botones independientes para desplegar en móvil. Incluye estado accesible, cierre con Escape o clic exterior y desplazamiento del panel en pantallas pequeñas.
- Mantiene las imágenes comprimidas y el resto del diseño de la cabecera.

## 3.3.86 — 2026-12-07

- Comprime sin pérdida las 148 imágenes PNG del tema como WebP: conserva dimensiones, píxeles RGBA y transparencias, y reduce su peso en unos 26 MiB. Los PNG originales se conservan fuera de WordPress, incluidos los ZIP fuente de docs.
- Actualiza las referencias del tema y de los bloques guardados en castellano y catalán, incluidas las variantes móviles, fondos y Tarjeta de regalo. La migración conserva revisiones y también corrige referencias antiguas restauradas después.
- Retira del tema las copias PNG sustituidas para que no se dupliquen en la próxima exportación de All-in-One WP Migration. No elimina temas, plugins, contenido ni medios de WordPress.

## 3.3.85 — 2026-12-06

- Restaura el mapa de Google Maps en Contacto aunque el bloque guardado haya perdido el iframe. Usa la ficha confirmada de ETERNA y muestra la dirección enlazada bajo el mapa, en ES/CA y móvil.
- Conserva el bloqueo del mapa hasta aceptar cookies funcionales y el enlace alternativo para abrir Google Maps.
- La migración de imágenes conserva el HTML ya guardado al ejecutarse sin sesión administrativa, para evitar que desaparezcan iframes existentes durante la actualización de referencias.

## 3.3.84 — 2026-12-06

- Elimina por indicación expresa las sombras de las letras sobre fotografías, incluida la del título de Blog. Mantiene las imágenes originales y todos los fondos y recuadros oscuros retirados, en ES/CA y móvil.

## 3.3.83 — 2026-12-06

- Retira por nueva indicación todos los recuadros oscuros añadidos detrás de textos, navegación y logo, manteniendo las imágenes originales y eliminadas las capas que oscurecían las fotos completas.
- Limpia los envoltorios de los rótulos en los bloques editables, en castellano y catalán. Proceso queda sin fondo oscuro también en móvil.
- Mantiene únicamente una sombra fina en las letras superpuestas para ayudar a leerlas sobre zonas claras, sin recuadros ni capas sobre la fotografía.

## 3.3.82 — 2026-12-06

- Usa los PNG originales de los ZIP de `docs` en Inicio, About, Contacto, Objetivos, Tratamientos y sus categorías, en castellano y catalán. Conserva los archivos sin recompresión y sus variantes de escritorio/móvil; el Blog reutiliza los originales disponibles.
- Retira las capas que oscurecían fotografías completas y añade fondos oscuros solo detrás de textos, cabeceras, tarjetas y navegación sobre foto. Proceso mantiene la foto original visible y un recuadro semitransparente detrás del título y descripción.
- Guarda las nuevas referencias y los rótulos de las tarjetas en bloques editables mediante una migración única con copia previa y revisión. Conserva textos, horarios, enlaces y controles.
- Seis recursos del Blog no tienen original independiente en los ZIP suministrados y conservan sus WebP actuales.

## 3.3.81 — 2026-12-06

- Actualiza About según las exportaciones v6: biografía, historia de ETERNA, Proceso, valoraciones y cierre de Skin Lab en castellano y catalán, conservando las imágenes, enlaces y horarios actuales.
- Guarda la actualización en bloques editables con copia previa y migración única por página; adapta los textos a móvil y añade navegación de valoraciones cuando hay desbordamiento.
- Refuerza el contraste de Proceso con una capa oscura uniforme, manteniendo el texto blanco y su tamaño de párrafo.

## 3.3.80 — 2026-12-06

- Sustituye el logo negro de la cabecera clara por el SVG azul proporcionado y elimina el filtro que lo convertía en negro. Ajusta el encuadre del SVG para conservar el tamaño del logo en la cabecera. Compartido en ES/CA.

## 3.3.79 — 2026-12-06

- Acerca las flechas de los sliders de Inicio al Figma v4: círculos blancos sin borde, chevrón oscuro y círculo visual de 28 px en móvil, manteniendo el área táctil de 44 px.

## 3.3.78 — 2026-12-06

- Corrige los controles de los carruseles de Inicio: unifica las flechas en círculos blancos con chevrón gris y elimina la regla azul posterior que prevalecía en Objetivos y Tecnologías.

## 3.3.74 — 2026-12-01

- Ajusta el botón de tarjeta regalo al tamaño tipográfico y las dimensiones compartidas de los botones del tema, conservando el estilo de contorno.

## 3.3.73 — 2026-12-01

- Fuerza el título del bloque de tarjeta regalo del home a blanco.

## 3.3.72 — 2026-12-01

- Añade al home una sección de tarjeta regalo entre Tecnologías y la presentación de la Dra. Patricia Correa, con fondos responsive facilitados y enlace a la URL configurada.
- Traduce el título, la descripción y el botón al catalán.

## 3.3.71 — 2026-12-01

- Deja únicamente Instagram y TikTok en “Síguenos” del footer; quita Facebook y YouTube.

## 3.3.70 — 2026-12-01

- Actualiza los enlaces de Instagram y TikTok del footer a los perfiles de @drapatriciacorrea y añade el icono SVG de TikTok.

## 3.3.69 — 2026-12-01

- Oculta en escritorio los botones exclusivos del menú móvil para evitar duplicados; siguen apareciendo al desplegar el menú en móvil.

## 3.3.68 — 2026-12-01

- Primera corrección de los CTA duplicados; reemplazada en 3.3.69 al localizar que el bloque móvil se mostraba también en escritorio.

## 3.3.67 — 2026-12-01

- Cambia el panel del menú móvil a fondo blanco y texto negro, incluidos los enlaces y los botones.

## 3.3.66 — 2026-12-01

- Lleva el borde derecho del panel móvil hasta el borde de la pantalla.

## 3.3.65 — 2026-12-01

- Amplía ligeramente el panel del menú móvil, lo alinea a la derecha y redondea la esquina inferior izquierda. Aumenta el tamaño del texto de las opciones y los botones.

## 3.3.64 — 2026-12-01

- Añade Reserva cita y Tarjeta de regalo al menú móvil en castellano y catalán; la tarjeta conserva el estado desactivado hasta configurar su URL.

## 3.3.63 — 2026-12-01

- Iguala color, contorno, tipografía y altura de Tarjeta de regalo con Reserva cita en las cabeceras oscura y clara. Mantiene el botón desactivado hasta configurar la URL.
- Comprueba en localhost que los botones del tema siguen usando únicamente azul sólido o fondo transparente con contorno en las rutas revisadas de castellano y catalán, también en móvil.

## 3.3.62 — 2026-12-01

- Añade Tarjeta de regalo junto a Reserva cita en la cabecera de escritorio, con etiqueta catalana. La URL HTTPS se configura en Ajustes → Integraciones ETERNA; sin ella, el botón queda desactivado.
- Ajusta el espaciado de la navegación para mantenerla en una sola fila a 1280 px en castellano y catalán.

## 3.3.61 — 2026-12-01

- Unifica las acciones del tema en botones azules sólidos y botones de contorno transparente, con el mismo desplazamiento sutil al pasar el cursor o recibir foco y altura táctil mínima de 44 px.
- Elimina los CTA blancos rellenos de la cabecera, los banners y las páginas de catálogo; las flechas de carrusel, la paginación y el acceso a WhatsApp usan el azul del tema. Mantiene el contraste de la cabecera clara y los estilos compartidos con castellano, catalán y Gutenberg.

## 3.3.60 — 2026-11-27

- Mantiene en una misma fila móvil el título y el botón de las secciones Objetivos, Tratamientos y Tecnologías, en castellano y catalán. Aplica el ajuste directamente al tema servido por localhost.

## 3.3.57 — 2026-11-27

- Restaura la disposición anterior del título Qué quieres mejorar y el botón Ver objetivos en la portada móvil, retirando la alineación a la derecha y en columna añadida en 3.3.56. Se aplica a ES/CA.

## 3.3.56 — 2026-11-27

- Alinea a la derecha el título Qué quieres mejorar y el botón Ver objetivos en la portada móvil, con el botón debajo del título. Aplica también a la versión catalana y conserva la distribución de escritorio.

## 3.3.55 — 2026-11-27

- Actualiza el correo público a info@eternamedicinaestetica.com y el horario de los jueves a 10:00–19:30, en castellano y catalán.
- Incluye una actualización única del contenido, metadatos y widgets al cargar el tema, conservando revisiones de páginas y copia de las opciones modificadas. Sustituye el destinatario de contacto solo si ya estaba configurado con el correo anterior.
- Actualiza las fuentes editoriales y los datos del generador para mantener los nuevos datos en futuras importaciones.

## 3.3.54 — 2026-11-27

- Los desplegables Saber más de las tarjetas de Tratamientos y Objetivos se sirven cerrados en todos los tamaños e idiomas, incluso si el contenido guardado tenía el atributo open.
- Elimina la apertura automática en escritorio y por enlaces con ancla; conserva la apertura manual. Alinea la vista previa del editor y las nuevas tarjetas de la importación v5 con el estado cerrado.

## 3.3.53 — 2026-11-27

- Coloca el enlace Leer más inmediatamente debajo de la descripción en las tarjetas del Blog, eliminando el margen automático que lo empujaba al fondo. Se aplica también a la versión catalana.

## 3.3.52 — 2026-11-27

- Extiende los sliders de Objetivos y Tecnologías hasta ambos bordes de pantalla durante el desplazamiento.
- Añade un margen de 16–24 px al principio y al final del recorrido, con ajuste de scroll snap, compartido entre ES/CA y móvil/escritorio.

## 3.3.51 — 2026-11-27

- Extiende los sliders de Objetivos y Tecnologías hasta el borde derecho de la pantalla en escritorio y tablet, manteniendo la alineación izquierda y el ancho completo móvil.
- Calcula el ancho desde la sección para evitar desbordamientos por la barra de desplazamiento del navegador.

## 3.3.50 — 2026-11-27

- Reduce el ancho, alto y espaciado de los botones principales y la reserva de cabecera; centraliza sus medidas en los tokens del tema.
- Ajusta los botones móviles con una altura mínima de 44 px y compacta el acceso flotante de WhatsApp. Los estilos se comparten entre ES/CA y el editor.

## 3.3.49 — 2026-11-27

- Iguala los títulos y párrafos de las cuatro tarjetas de Valores y los tres pasos del Proceso de About al tamaño de cuerpo de la web, compartido por las versiones castellana y catalana y el lienzo del editor.

## 3.3.48 — 2026-11-27

- Elimina el fondo azul base de las tarjetas ce-image-card en ambas versiones de idioma.

## 3.3.47 — 2026-11-26

- Recupera la cabecera transparente sobre las portadas cuando WordPress introduce párrafos vacíos con comentarios técnicos delante del hero tras la migración.
- Mantiene el fondo de las cabeceras sin portada y oculta únicamente los párrafos vacíos que preceden a un bloque de portada conocido.

## 3.3.46 — 2026-11-26

- Completa las descripciones y duraciones nativas del inventario de FAZ en ES/CA, conservando los valores previos para restauración.
- Corrige las etiquetas de los interruptores para lectores de pantalla y publica los accesos reales para retirar el consentimiento en ambas políticas.

## 3.3.45 — 2026-11-26

- Ajusta las etiquetas secundarias y accesibles de FAZ, el mapa en catalán y la convivencia con el botón de WhatsApp.
- Verifica rechazo, aceptación por categorías y retirada del permiso del mapa; incorpora el bloqueo de cookies opcionales emitidas desde PHP.

## 3.3.44 — 2026-11-26

- Sustituye el panel de consentimiento del tema por FAZ Cookie Manager 1.40.0, instalado y configurado en WordPress en castellano y catalán.
- Google Maps utiliza un iframe sin src y los atributos de bloqueo de FAZ. GTM requiere consentimiento analítico explícito; retirar permisos detiene el contenido mediante recarga.
- Conecta el enlace permanente del pie al panel de FAZ, elimina el almacenamiento de preferencias anterior y completa las etiquetas accesibles en ambos idiomas.
- Publica el inventario de FAZ en lugar de la tabla de cookies de ejemplo y explica el servicio externo de Google Maps.

## 3.3.43 — 2026-11-26

- Integra WhatsApp con acceso flotante en todas las páginas y enlace en el pie. Comparte el número configurable con Contacto y un mensaje inicial en castellano o catalán.
- Los enlaces usan el formato oficial de WhatsApp, sin scripts externos ni envío automático de mensajes. El acceso flotante respeta las áreas seguras del móvil y se oculta mientras el panel de cookies está abierto.

## 3.3.42 — 2026-11-26

- Completa las traducciones de IPL, bruxismo, skinboosters y el objetivo de manos y escote; actualiza los títulos de Protocolos Phytocosm en ambos idiomas.
- Sincroniza los metadatos SEO catalanes de las siete categorías y de las dos entradas. Separa las notas SEO y del banner de cookies del cuerpo editorial.
- Corrige enlaces Markdown, apartados y listas legales, y recupera el párrafo catalán de transferencias internacionales conservando los bloques editables y las revisiones de WordPress.
- Aplica los textos del banner de cookies del documento en castellano y catalán, y unifica el nombre SmartXide Punto en las galerías de Inicio.

## 3.3.41 — 2026-11-25

- Añade Dermalux Flex MD a la galería de tecnologías de Inicio en castellano y catalán mediante bloques editables. La actualización conserva las tarjetas existentes y evita duplicados.

## 3.3.40 — 2026-11-25

- Ajusta el ancho del titular de Regeneración en escritorio manteniendo la composición móvil.

## 3.3.39 — 2026-11-25

- Implementa la sección Regeneración y calidad de la piel con sus once recursos originales y añade Dermalux Flex MD en castellano y catalán.
- Completa las descripciones de tratamientos y objetivos, las FAQs y los contenidos editoriales del documento. Los enlaces de Objetivos apuntan a cada tratamiento y abren su desplegable al llegar.
- Conserva pendientes las CTA de PRP y exosomas, según las indicaciones de revisión del documento.

## 3.3.38 — 2026-11-25

- Revisa la exportación v5 y añade la importación editorial desde el documento proporcionado, con revisiones de WordPress, títulos SEO y metadescripciones.

## 3.3.37 — 2026-11-25

- Muestra el selector de idiomas en la cabecera móvil y adapta los botones de Inicio a los textos más largos.

## 3.3.36 — 2026-11-25

- Conserva las plantillas y el diseño de Gutenberg de las páginas vinculadas con Polylang. Integra las llamadas a reservar en catalán con el canal existente y conserva el idioma al volver del formulario.
- Reutiliza la imagen de la entrada original en las tarjetas del blog cuando su traducción no incluye imagen propia.

## 3.3.35 — 2026-11-24

- Incorpora la traducción al catalán de las cadenas del tema, incluidas la navegación, las opciones de cookies y la interfaz de contacto. Las traducciones de páginas, entradas, menús y widgets se gestionan en WordPress.

## 3.3.34 — 2026-11-13

- Añade ajustes de integraciones, el flujo de reserva por Doctoralia y el formulario de contacto y valoración.
- Prepara Search Console, datos estructurados de la clínica, medición con consentimiento y enlace de newsletter. El mapa se carga al solicitarlo.

## 3.3.33 — 2026-11-13

- Incorpora los diseños aprobados de la última exportación de Figma para cuatro fichas de tratamiento, preguntas frecuentes, Blog y las páginas legales.
- Sustituye las imágenes provisionales de Tecnología médica por los recursos suministrados y añade la variante clara de la cabecera compartida.

## 3.3.32 — 2026-11-13

- Corrige la orientación del chevrón para retroceder en las galerías de Inicio.

## 3.3.31 — 2026-11-13

- Usa los iconos de Figma en las galerías de Objetivos y Tecnologías de Inicio y oculta el control de cada lado al alcanzar su extremo.

## 3.3.30 — 2026-11-13

- Reduce el espacio vertical del cierre de Sobre nosotros y de los datos y mapa de Contacto en móvil. Ajusta los banners de cita de las páginas de Figma v3 a su contenido, con los mismos estilos en la web y Gutenberg.

- Aplica Lora a «Medicina estética avanzada en Manresa» en el hero de Inicio y en Gutenberg.

## 3.3.29 — 2026-11-13

- Implementa los seis diseños aprobados de Figma v3. Actualiza las fotos de Sobre nosotros y Contacto y añade bloques editables a Tratamientos, Objetivos y Tecnología médica.
- Comparte los estilos adaptables entre la web y Gutenberg. Usa el logotipo médico en la cabecera común de móvil e incorpora los desplegables de Objetivos y Tecnología médica.
- Añade la opción `--v3` al importador editorial de WordPress.

## 3.3.28 — 2026-11-13

- Unifica la cabecera de todo el sitio con el diseño de Figma. La misma plantilla y los mismos estilos se usan junto al pie común. La cabecera se superpone a las portadas con imagen y usa un fondo azul en las demás vistas.

## 3.3.27 — 2026-11-13

- Añade los iconos de teléfono, WhatsApp, correo, ubicación y horario al bloque de información de Contacto en la web y Gutenberg.

## 3.3.26 — 2026-11-13

- Ajusta el pie de página a Figma v2 con cinco columnas en escritorio, el orden móvil, los iconos sociales y el separador a todo el ancho.

## 3.3.25 — 2026-11-13

- Ajusta la cabecera superpuesta de Inicio, Sobre nosotros y Contacto a Figma v2. Amplía el logotipo, acerca la navegación a la marca, recupera el botón blanco de reserva y muestra la variante Skin Lab con el icono de menú en móvil.

## 3.3.24 — 2026-11-13

- Centra el bloque de texto de Contacto junto al mapa y alinea el título, la introducción, la dirección y los horarios al mismo margen en la web y en Gutenberg.

## 3.3.23 — 2026-11-13

- Aplica el diseño de Sobre nosotros y Contacto en las vistas de escritorio y móvil de Gutenberg, con las hojas de estilo compartidas por la web.
- Genera las capas de las tarjetas de Proceso como bloques HTML válidos en el importador de Figma.

## 3.3.22 — 2026-11-12

- Reutiliza los estilos de Inicio en su lienzo de Gutenberg. Los banners de Recomendación médica y Eterna Skin Lab muestran el fondo, el texto y el botón en la misma composición que la portada.

## 3.3.21 — 2026-11-12

- Aplica Lora a los titulares y Mulish a los destacados y textos en el lienzo de Gutenberg. El editor y la web comparten las fuentes locales.

## 3.3.20 — 2026-11-12

- Centra el texto y el botón de Recomendación médica y Eterna Skin Lab como un conjunto. Ajusta el ancho, el interlineado y la separación de ambos banners a los frames de escritorio y móvil de Figma v2.
- Aplica Lora a los titulares y Mulish a los destacados y textos largos. El tema sirve las fuentes variables localmente e incluye las licencias OFL.

## 3.3.19 — 2026-11-12

- Corrige la estructura Gutenberg de Inicio con grupos nativos de botones y citas editables. Los carruseles conservan controles de navegación y las valoraciones pueden recorrerse en móvil.
- Ajusta los encuadres, las tarjetas, los banners y los botones de la portada a los frames de escritorio y móvil de Figma v2.
- Añade `--home-only` al importador de Figma para actualizar exclusivamente Inicio.

## Herramientas — 2026-11-12

- Añade una captura de página local y un informe HTML con deslizador para comparar con imágenes de Figma. Documenta instalación y uso en el flujo de trabajo.
- Archivos: `scripts/compare-figma.py`, `docs/FLUJO_FIGMA.md`, `README.md`, `docs/ESTADO_TAREAS.md`.

## 3.3.18 — 2026-11-12

- Ajusta el carrusel desktop de objetivos al encuadre de Figma: tarjetas altas con una cuarta tarjeta parcial, botón ancho y navegación superpuesta.

## 3.3.17 — 2026-11-12

- Ajusta el hero desktop de HOME a Figma v2: titular en una línea, subtítulo serif y botones outline con las dimensiones de la referencia.

## 3.3.16 — 2026-11-12

- Corrige la composición desktop de HOME v2: centra el contenido de los banners y limita la altura de la sección de presentación.

## 3.3.15 — 2026-11-12

- Evita que la etiqueta del botón de sección se parta en dos líneas en móviles estrechos.

## 3.3.14 — 2026-11-12

- Mantiene juntos el título de sección y su botón en el contenedor interno Gutenberg en móvil.

## 3.3.13 — 2026-11-12

- Recupera los botones píldora de Figma y alinea los títulos de sección con sus acciones en la misma fila en móvil.
- Ajusta la escala del titular de HOME para mantener saltos de línea equilibrados en escritorio.

## 3.3.12 — 2026-11-12

- Añade tratamiento responsive específico para tablet: evita el recorte del titular de HOME y reorganiza las tarjetas de tratamientos.
- Cambia la navegación al menú compacto hasta 960 px para evitar que el header se desborde en tablets.

## 3.3.11 — 2026-11-12

- Sincroniza la altura del contenedor interno de Gutenberg con el hero de CONTACTO en escritorio.

## 3.3.10 — 2026-11-12

- Quita el borde y fondo Gutenberg duplicados de los botones de ABOUT y CONTACTO y aplica el estilo outline/solid al enlace visible.
- Ajusta el alto desktop del hero de CONTACTO y la escala del título de ABOUT en móvil.

## 3.3.9 — 2026-11-12

- Alinea las alturas de los heroes ABOUT y CONTACTO y las escalas tipográficas de sus frames v2.
- Elimina el CTA de fallback de ABOUT cuando la página ya tiene la composición Figma en bloques.

## 3.3.8 — 2026-11-12

- Corrige el salto literal `\n` al inicio del contenido de páginas Figma y en el script que las genera.
- Reduce el hero de ABOUT y CONTACTO en móvil para ajustarlo a la altura de los frames v2 y ajusta la escala del titular de ABOUT.
- Usa una fotografía de consulta disponible en los recursos del tema para el hero de CONTACTO.

## 3.3.7 — 2026-11-12

- Corrige el alto de las imágenes de presentación y banners al atravesar los contenedores internos de bloques Group de WordPress.
- Ajusta el carrusel de tecnologías a tres tarjetas visibles en escritorio, con continuidad horizontal según Figma v2.

## 3.3.6 — 2026-11-12

- Elimina el estilo de botón duplicado del wrapper Gutenberg de las acciones de sección para que el radio reducido se aplique al botón visible.

## 3.3.5 — 2026-11-12

- Ajusta la altura del hero de escritorio al alto del viewport para que portátiles con pantallas más bajas muestren más contenido inicial sin alterar la composición a 1080 px.

## 3.3.4 — 2026-11-12

- Ajusta la imagen del hero al ancho completo para evitar franjas vacías en pantallas grandes y recortes incorrectos en anchos intermedios.
- Elimina el doble borde de los botones Gutenberg de HOME, aplica estados outline/solid sobre el enlace visible y reduce el radio a 8 px.
- Reduce el radio de los botones de acción de sección para ajustarlo mejor a HOME v2.

## 3.3.3 — 2026-11-12

- Fuerza el grid de tratamientos de HOME sobre el layout flex predeterminado de WordPress: tres columnas en escritorio y dos en móvil.
- Aplica el layout de dos columnas de la presentación About al contenedor interno real de Gutenberg y lo apila en móvil.

## 3.3.2 — 2026-11-11

- Hace que la portada renderice únicamente el contenido de Inicio guardado en bloques nativos de WordPress y elimina el fallback duplicado.

## 3.3.1 — 2026-11-11

- Corrige la aplicación de layouts dentro de los contenedores internos que WordPress genera para los bloques Group.
- Ajusta el ancho de composición a los frames Figma, las proporciones de tarjetas, el centrado del hero y los grids responsive de HOME, ABOUT y CONTACTO.

## 3.3.0 — 2026-11-11

- Carga copy provisional editable en bloques para HOME y prepara la portada para secciones full-bleed sin el contenedor editorial limitante.
- Implementa en bloques nativos las composiciones definitivas marcadas con ✅ en Figma v2: HOME, ABOUT y CONTACTO, con textos, CTAs, contacto y horarios revisables desde WordPress.
- Ajusta los templates editoriales de About y Contacto para renderizar el contenido de bloques a ancho completo y conserva los fallbacks cuando una página está vacía.
- Extiende el header superpuesto con logo claro a las páginas About y Contacto para mantener la composición hero de los frames ✅.
- Añade estilos responsive para los bloques de Figma v2, reutilizando los recursos gráficos disponibles y manteniendo el footer editable por widgets.

## 3.2.1 — 2026-11-06

- Refuerza la accesibilidad de los carruseles de HOME v2 con regiones
  etiquetadas y navegación por flechas de teclado, manteniendo soporte táctil
  y `prefers-reduced-motion`.

## 3.2.0 — 2026-11-06

- Adapta la portada fallback a la composición visual de Figma v2: hero overlay,
  carruseles de objetivos y tecnologías, grid de tratamientos, banners,
  presentación, Skin Lab, valoración y testimonios editoriales pendientes.
- Añade tokens visuales de referencia v2, botones tipo píldora, estados de foco,
  scroll táctil con controles accesibles y soporte de movimiento reducido.
- Añade header superpuesto al hero en HOME y footer navy con cinco columnas
  editables; mantiene pendientes los datos editoriales no confirmados.
- Documenta el inventario de componentes y deja trazabilidad del backlog
  `HOME-V2`.

## 3.1.1 — 2026-11-06

- Reserva `fetchpriority="high"` para el hero principal y evita que el logo compita por la misma prioridad de descarga.
- Mantiene el logo eager y añade una prioridad de descarga opcional al helper de imágenes del tema.

## 3.1.0 — 2026-11-06

- Incorpora los recursos aportados en `Home.zip` y `Logos.zip`, optimizados a WebP y SVG dentro del tema.
- Usa el hero responsive, imágenes de tratamientos, tecnologías, presentación y Skin Lab en la portada de fallback.
- Añade el logo negro como fallback de la cabecera cuando todavía no existe un logo configurado en WordPress.
- Mantiene los textos clínicos y editoriales pendientes de aprobación; las imágenes no se convierten en afirmaciones de eficacia.

## 3.0.1 — 2026-11-05

- Corrige el enlace de Tecnología médica en la portada: apuntaba al slug inexistente `tecnologia` en lugar de `tecnologia-medica`.
- Añade `scripts/create-pages.php` para crear de forma idempotente las páginas mínimas, asignar sus plantillas y configurar portada, página de entradas, privacidad y enlaces permanentes en el entorno local (CONT-010).
- Añade `scripts/configure-navigation.php` para preparar de forma idempotente los menús principal, CTA, legal y pie en el entorno local (avance de CONT-021), sin inventar datos de contacto ni contenido editorial.

## 3.0.0 — 2026-11-03

- Añade plantillas editables y fallbacks seguros para About, Contacto, FAQs y páginas legales, sin publicar datos no confirmados.
- Implementa el archivo visual del Blog, la entrada individual con artículos relacionados y navegación anterior/siguiente.
- Refuerza la compatibilidad opcional con Polylang mostrando códigos de idioma y documenta su configuración.
- Fija Docker en `http://localhost:8080`, añade validación reproducible y documenta migración a Arsys, flujo desde Figma, accesibilidad y rendimiento.

## 2.9.0 — 2026-11-03

- Añade la página de `Tricología y medicina capilar` con plantilla asignable y fallback automático por slug.
- Reutiliza la estructura de categorías de tratamiento con contenido editable mediante bloques y CTA a Contacto.
- Mantiene los textos pendientes sin promesas clínicas ni resultados garantizados y conserva la compatibilidad de traducción del tema.

## 2.8.0 — 2026-11-03

- Añade la página de `Tecnología médica` con plantilla asignable y fallback automático por slug.
- Incluye un grid responsive con imagen placeholder y descripción editable por tecnología, además de CTA a Contacto.
- Mantiene pendientes los nombres, marcas y equipos hasta su confirmación.

## 2.7.0 — 2026-11-03

- Añade la página de `Regeneración y calidad de la piel` con plantilla asignable y fallback automático por slug.
- Reutiliza la estructura editable de categorías de tratamiento, con catálogo pendiente y CTA a Contacto.
- Mantiene placeholders y textos pendientes sin inventar tratamientos, resultados ni afirmaciones clínicas.

## 2.6.0 — 2026-11-03

- Añade la página de `Objetivos` con plantilla asignable y fallback automático por slug.
- Prioriza el contenido de bloques para que cada objetivo pueda editar su imagen y enlace, y muestra placeholders accesibles cuando todavía no hay contenido aprobado.
- Mantiene el CTA a Contacto sin inventar objetivos, tratamientos, resultados ni afirmaciones clínicas.

## 2.5.0 — 2026-11-03

- Añade la plantilla asignable y el fallback automático de `Medicina estética corporal`.
- Incluye hero, composiciones alternas y tarjetas visuales editables mediante el contenido de bloques, con placeholders cuando faltan decisiones, imágenes o tratamientos.
- Mantiene el CTA funcional a Contacto y no inventa tratamientos, resultados ni afirmaciones clínicas.

## 2.4.0 — 2026-11-03

- Añade la plantilla asignable y el fallback automático de `Medicina estética facial`.
- Generaliza el template part de categorías de tratamiento para reutilizarlo con distintas áreas.
- Usa la imagen destacada de la Biblioteca de medios en el hero, con placeholder accesible cuando falta.
- Mantiene el contenido de bloques editable, el CTA a Contacto y los placeholders pendientes sin inventar mensajes de eficacia médica.

## 2.3.0 — 2026-11-03

- Añade la plantilla asignable y el fallback automático de `Estética avanzada`.
- Incluye hero editable, placeholder de catálogo vacío y CTA a Contacto sin inventar tratamientos concretos.

## 2.2.0 — 2026-11-03

- Añade la plantilla `page-tratamientos.php` para las categorías de tratamientos con hero, seis áreas alternas y CTA final.
- Mantiene el contenido editable desde bloques, enlaces internos por slug y placeholders sin tratamientos concretos ni datos clínicos inventados.

## 2.1.0 — 2026-11-03

- Implementa la portada editable: el contenido de la página tiene prioridad y, si está vacío, se muestra un scaffold responsive con hero, objetivos, tratamientos, recomendación, tecnologías, presentación, CTAs y testimonios pendientes.
- Añade el diseño responsive de las nuevas secciones para escritorio y móvil sin introducir productos, WooCommerce ni datos clínicos inventados.

## 2.0.0 — 2026-11-03

- Centraliza la resolución de páginas, traducciones opcionales con Polylang, URLs de Contacto, clases CSS e imágenes responsive en `inc/helpers.php`.
- Añade `srcset`, `alt`, dimensiones de WordPress y placeholders accesibles para imágenes sin adjunto, y aplica los helpers a listados, entradas y portada.

## 1.9.0 — 2026-11-03

- Registra diez patrones de bloques nativos para hero, CTAs, tarjetas, composición imagen/texto, tecnología, testimonios placeholder, artículos, contacto y FAQ con Details.
- Documenta los patrones y mantiene como pendientes de confirmar los contenidos de negocio y los frames de Figma v1.

## 1.8.0 — 2026-11-03

- Extrae el footer a `template-parts/footer/site-footer.php` y añade seis áreas de widgets editables para contenido del administrador.
- Añade el menú legal independiente con compatibilidad hacia el menú de pie existente y estados vacíos neutros sin datos inventados.
- Adapta las columnas del footer a escritorio y móvil.

## 1.7.0 — 2026-11-03

- Extrae el header reutilizable a `template-parts/header/site-header.php`.
- Añade el CTA configurable de reserva, fallback a Contacto y selector de idioma compatible con Polylang.
- Mantiene el logo configurable, el menú principal editable y la navegación móvil accesible.

## 1.6.0 — 2026-11-03

- Añade navegación móvil accesible con botón, `aria-expanded`, `aria-controls`, cierre con Escape y gestión de foco.
- Carga el JavaScript vanilla en el footer con la versión del tema como cache-buster y mantiene el menú cerrado por defecto en móvil.

## 1.5.0 — 2026-11-03

- Consolida la carga de estilos propios mediante `get_theme_file_uri()` y dependencias explícitas en el orden `style.css`, `tokens.css`, `header.css`, `home.css` y `tienda.css`.
- Usa la versión del tema como cache-buster para toda la cadena y completa los estilos base compartidos sin añadir hojas externas.

## 1.4.0 — 2026-11-03

- Completa el sistema de design tokens con tipografía, escalas de tamaño y espaciado, radios, sombras, anchos, breakpoints y estados de foco; aplica los tokens a los estilos existentes.
- Documenta en `tokens.css` que la paleta de colores de Figma v1 continúa siendo provisional y no aprobada.

## 1.3.0 — 2026-11-03

- Completa las capacidades base del tema: soportes estándar de WordPress, menús y tamaños de imagen para portada, tarjetas y composiciones cuadradas.

## 1.2.0 — 2026-11-03

- Reorganiza la configuración del tema en módulos independientes dentro de `inc/`.
- Separa la carga de assets, la configuración general, los menús y las funciones auxiliares.
- Deja preparados los módulos de widgets, Polylang y patrones sin activar funcionalidades no confirmadas.

## 1.1.0 — 2026-11-03

- Convierte `clinica-eterna` en un tema clásico independiente, sin tema padre ni dependencias de tienda.
- Añade las plantillas base `index.php`, `header.php`, `footer.php`, `page.php` y `single.php`.
- Reemplaza la portada dependiente del catálogo por una portada autónoma y mantiene la carga ordenada de estilos.

## 1.0.0 — 2026-10-08

- Crea la estructura inicial del tema hijo Storefront.
- Añade carga ordenada de estilos, tokens visuales provisionales y estilos adaptables para cabecera, portada y WooCommerce.
- Añade una portada dinámica que no presupone productos ni entradas.
- Prepara el entorno local Docker Compose y el empaquetado del tema para wp-admin.
- Documenta las decisiones confirmadas y las cuestiones pendientes.
