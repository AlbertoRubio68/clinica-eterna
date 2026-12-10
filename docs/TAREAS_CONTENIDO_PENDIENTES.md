> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Tareas de contenido pendientes

Este documento recoge el trabajo pendiente para completar el contenido de
`clinica eterna` después de cerrar las tareas técnicas T-001 a T-033.

Las plantillas, patrones y estructuras del tema ya están preparadas, pero el
contenido editorial, los productos, los ajustes de WordPress y algunas
decisiones de negocio se guardan en la base de datos y deben completarse desde
wp-admin. Ningún texto, tratamiento, precio, testimonio, resultado clínico o
dato de contacto debe publicarse como real hasta que lo confirme el negocio.

El 2026-11-11 se confirmó que los frames de Figma marcados con ✅ (`HOME`,
`ABOUT` y `CONTACTO`) son el alcance visual definitivo. Su copy, datos de
contacto, horarios y estructura se han cargado en local como contenido
revisable desde bloques; la publicación final sigue requiriendo la revisión del
negocio.

## Estados y prioridades

- **Pendiente de decisión:** falta una definición del negocio.
- **Pendiente de carga:** la decisión está disponible, pero falta introducirla
  en WordPress.
- **Pendiente de revisión:** el contenido existe, pero debe aprobarse antes de
  publicarlo.
- **Pendiente de desarrollo:** falta implementar una función cuyos requisitos
  todavía deben aprobarse.
- **P0:** imprescindible para publicar.
- **P1:** necesario para una web completa.
- **P2:** mejora posterior a la primera publicación.

## Fase 1 — Confirmar la definición del negocio

### CONT-001 — Aprobar identidad de marca

- **Prioridad:** P0
- **Estado:** Pendiente de decisión
- Confirmar logotipo y versiones necesarias.
- Aprobar tono verbal, referencias visuales y diseño Figma.
- Aprobar la paleta de colores definitiva.
- Entregar fotografías, iconos y demás recursos gráficos.
- **Cierre:** identidad aprobada y recursos disponibles para WordPress.

### CONT-002 — Definir catálogo de servicios, tratamientos y productos

- **Prioridad:** P0
- **Estado:** Pendiente de decisión
- Crear el listado definitivo y su clasificación.
- Definir nombre, descripción, precio y disponibilidad.
- Definir duración, modalidad y necesidad de valoración previa.
- Revisar indicaciones, contraindicaciones y advertencias.
- Separar los servicios informativos de los productos de WooCommerce.
- **Cierre:** catálogo aprobado, sin campos críticos vacíos.

### CONT-003 — Definir el flujo de reservas

- **Prioridad:** P0
- **Estado:** Pendiente de decisión
- Decidir entre formulario, agenda externa o herramienta de reservas.
- Definir servicios, horarios, duración y disponibilidad.
- Definir cancelaciones, confirmaciones y datos solicitados.
- Aprobar avisos de privacidad y consentimiento.
- **Cierre:** flujo elegido y recorrido completo documentado.

### CONT-004 — Definir test, resultados y wishlist

- **Prioridad:** P1
- **Estado:** Pendiente de decisión
- Definir objetivo, preguntas, respuestas y reglas del test.
- Definir resultados y recomendaciones permitidas.
- Definir el tratamiento de los datos recogidos.
- Decidir si la wishlist funcionará para visitantes, usuarios registrados o
  ambos.
- Confirmar si se permite un plugin y cuál.
- **Cierre:** requisitos funcionales y legales aprobados.

### CONT-005 — Confirmar dominio y publicación

- **Prioridad:** P0
- **Estado:** Pendiente de decisión
- Confirmar dominio de producción, idioma principal y posibles idiomas
  adicionales.
- Confirmar correo remitente, cuentas de contacto y alojamiento.
- Confirmar responsables y procedimiento de publicación en Arsys.
- **Cierre:** dominio, alojamiento, cuentas y responsables confirmados.

## Fase 2 — Crear y completar páginas editoriales

### CONT-010 — Crear páginas y asignar plantillas

- **Prioridad:** P0
- **Estado:** Completada en local (2026-11-05). Ver `ESTADO_TAREAS.md`.
  Las páginas viven en la base de datos local; se trasladan a producción con
  la copia de base de datos descrita en `MIGRACION_ARSYS.md` o se recrean con
  `scripts/create-pages.php`. Se crean vacías: su contenido corresponde a
  CONT-011 y siguientes.
- Crear las páginas con sus slugs definitivos.
- Asignar las plantillas disponibles.
- Establecer la página de inicio y la página de entradas.
- Configurar enlaces permanentes.
- Revisar que no existan páginas duplicadas.

Páginas mínimas: Inicio, Tratamientos, Estética avanzada, Medicina estética
facial, Medicina estética corporal, Regeneración y calidad de la piel,
Tecnología médica, Tricología y medicina capilar, Objetivos, Sobre nosotros,
Contacto, Blog, FAQs, Aviso legal, Privacidad y Cookies.

- **Cierre:** todas las páginas existen, tienen slug y plantilla correctos.

### CONT-011 — Completar la portada

- **Prioridad:** P0
- **Estado:** Pendiente de carga (avance visual en local, 2026-11-06)
- Se han incorporado los recursos aportados para hero responsive, tratamientos,
  tecnologías, presentación y Skin Lab. Los textos, CTAs definitivos,
  testimonios y contenido clínico siguen pendientes de aprobación.
- La página Inicio contiene ahora una estructura completa de bloques nativos
  editable desde wp-admin. Los placeholders deben revisarse y sustituirse por
  contenido aprobado antes de publicar; la carga local se puede repetir con
  `scripts/populate-home-blocks.php`, que protege el contenido no vacío.
- Propuesta de valor, introducción y objetivos de los pacientes.
- Categorías y tratamientos o productos destacados.
- Tecnología médica, historia y equipo.
- Testimonios aprobados, si se utilizarán.
- Llamadas a la acción y destinos definitivos.
- Imágenes y textos alternativos.
- **Cierre:** no quedan placeholders ni enlaces provisionales en la portada.

### CONT-012 — Completar tratamientos y objetivos

- **Prioridad:** P0
- **Estado:** Pendiente de carga
- Completar las seis categorías de tratamientos y la página de Objetivos.
- Añadir introducción, tratamientos relacionados y descripciones informativas.
- Añadir imágenes, preguntas frecuentes específicas y CTA.
- Revisar advertencias y necesidad de valoración profesional.
- **Cierre:** cada página tiene contenido propio aprobado y enlaces válidos.

### CONT-013 — Completar Sobre nosotros

- **Prioridad:** P1
- **Estado:** Pendiente de carga
- Añadir historia, filosofía, equipo, credenciales e instalaciones.
- Cargar fotografías autorizadas y CTA de contacto o reserva.
- **Cierre:** todas las afirmaciones sobre equipo y certificaciones están
  verificadas.

### CONT-014 — Completar Contacto

- **Prioridad:** P0
- **Estado:** Pendiente de carga
- Añadir teléfono, correo, dirección, horarios y mapa.
- Configurar formulario o herramienta de reservas.
- Añadir redes sociales, privacidad y consentimiento.
- **Cierre:** datos, enlaces, formulario y CTAs probados.

### CONT-015 — Redactar FAQs reales

- **Prioridad:** P1
- **Estado:** Pendiente de revisión
- Cubrir primera consulta, reservas, cancelaciones, cuidados, tratamientos,
  productos, precios, devoluciones y privacidad.
- **Cierre:** respuestas aprobadas y sin resultados clínicos garantizados.

### CONT-016 — Publicar el blog inicial

- **Prioridad:** P1
- **Estado:** Pendiente de carga
- Definir categorías y autores.
- Preparar artículos, imágenes destacadas, extractos y enlaces internos.
- **Cierre:** conjunto inicial de artículos revisados, sin contenido de relleno.

## Fase 3 — Configurar comercio y navegación

### CONT-020 — Configurar WooCommerce y el catálogo

- **Prioridad:** P0 si se venderán productos
- **Estado:** Pendiente de carga
- Configurar tienda, carrito, finalizar compra y cuenta.
- Crear categorías y productos aprobados.
- Añadir precios, imágenes, descripciones y stock, si corresponde.
- Configurar impuestos, pagos, envíos y correos transaccionales.
- Añadir condiciones de compra y devoluciones.
- **Cierre:** compra de prueba completada y textos revisados.

### CONT-021 — Configurar menús y footer

- **Prioridad:** P0
- **Estado:** Pendiente de carga (avance técnico en local, 2026-11-06)
- Se ha preparado `scripts/configure-navigation.php` para crear de forma
  idempotente los menús principal, CTA de reserva, legal y pie, asignarlos a
  las ubicaciones del tema y enlazar únicamente páginas ya existentes.
- El footer sigue pendiente de carga editorial: faltan datos confirmados de
  contacto, horario, servicios, redes y copyright. El script no los inventa.
- Crear menú principal, menú de tratamientos, CTA de reserva y menú legal.
- Completar widgets de contacto, horario, servicios y redes.
- Configurar copyright.
- **Cierre:** todos los enlaces llevan a páginas existentes y se prueban en
  escritorio y móvil.

### CONT-022 — Configurar Polylang y traducciones

- **Prioridad:** P1 si se publicará en dos idiomas
- **Estado:** Pendiente de carga
- Configurar castellano y catalán.
- Crear traducciones de páginas, entradas, productos y categorías.
- Crear menús por idioma y revisar el selector.
- Revisar textos de interfaz y enlaces sin traducción.
- **Cierre:** recorrido completo en ambos idiomas sin enlaces rotos.

## Fase 4 — Legal, medios y funciones específicas

### CONT-030 — Completar textos legales y consentimientos

- **Prioridad:** P0
- **Estado:** Pendiente de revisión
- Redactar aviso legal, privacidad y cookies.
- Añadir condiciones de compra y devoluciones, si aplica.
- Revisar consentimientos de formularios, reservas y test.
- Configurar banner y preferencias de cookies, si corresponde.
- **Cierre:** textos revisados por el responsable legal.

### CONT-031 — Cargar y optimizar recursos gráficos

- **Prioridad:** P0
- **Estado:** Pendiente de carga (avance técnico en local, 2026-11-06)
- Se han separado los ZIP aportados, eliminado metadatos de macOS, convertido
  los PNG de la portada a WebP optimizado y conservado los logotipos SVG.
- Falta confirmar derechos, textos alternativos finales y si estos recursos se
  cargarán también en la Biblioteca de medios de producción.
- Subir logotipo, favicon y fotografías definitivas.
- Añadir textos alternativos y comprobar derechos de uso.
- Optimizar formatos, tamaños y peso.
- Sustituir todos los placeholders.
- **Cierre:** no quedan imágenes pendientes en las páginas publicadas.

### CONT-032 — Implementar test y resultados

- **Prioridad:** P1
- **Estado:** Pendiente de desarrollo
- Diseñar landing, preguntas, navegación y reglas de resultados.
- Crear resultados aprobados y CTA de reserva.
- Informar sobre el tratamiento de datos.
- Probar teclado, móvil, errores y reinicio.
- **Cierre:** test validado por negocio y clínica, con resultados reproducibles.

### CONT-033 — Implementar wishlist

- **Prioridad:** P2
- **Estado:** Pendiente de desarrollo
- Seleccionar y aprobar la solución técnica.
- Implementar añadir, eliminar y consultar productos guardados.
- Definir estados vacíos y errores.
- Probar usuarios anónimos y registrados, traducciones y WooCommerce.
- **Cierre:** funcionalidad probada sin añadir plugins no aprobados.

## Fase 5 — Revisión y publicación

### CONT-040 — Auditoría editorial y funcional

- **Prioridad:** P0
- **Estado:** Pendiente
- Comprobar que no quedan placeholders, textos de ejemplo o datos inventados.
- Revisar enlaces, páginas, productos y CTAs.
- Probar formularios, consentimientos, reservas y compra.
- Confirmar que las páginas legales son accesibles desde el footer.
- Revisar escritorio, móvil y ambos idiomas, si aplica.

### CONT-041 — Revisión clínica, legal y de accesibilidad

- **Prioridad:** P0
- **Estado:** Pendiente
- Revisar tratamientos, tecnologías, recomendaciones y testimonios.
- Revisar privacidad, cookies, compras y reservas.
- Comprobar credenciales, fotografías, textos alternativos, encabezados,
  teclado, foco, contraste y legibilidad.

### CONT-042 — Publicación y verificación en producción

- **Prioridad:** P0
- **Estado:** Pendiente
- Hacer copia de la base de datos y de la Biblioteca de medios.
- Generar y subir el ZIP del tema desde wp-admin.
- Revisar URLs y enlaces permanentes.
- Verificar páginas, productos, reservas, formularios y traducciones.
- Comprobar correos y recorridos principales en el dominio definitivo.
- **Cierre:** sitio publicado y recorrido completo validado.

## Orden recomendado

1. CONT-001 — Identidad de marca.
2. CONT-002 — Catálogo.
3. CONT-003 — Reservas.
4. CONT-005 — Dominio y publicación.
5. CONT-010 — Páginas y plantillas.
6. CONT-011 y CONT-012 — Portada y tratamientos.
7. CONT-014 — Contacto.
8. CONT-020 y CONT-021 — WooCommerce, menús y footer.
9. CONT-030 y CONT-031 — Legal y recursos gráficos.
10. CONT-013, CONT-015 y CONT-016 — Sobre nosotros, FAQs y blog.
11. CONT-022 — Traducciones.
12. CONT-040, CONT-041 y CONT-042 — Revisión y publicación.
13. CONT-032 y CONT-033 — Test y wishlist, cuando sus requisitos estén
    aprobados.

## Documentación relacionada

- [Definición de producto](DEFINICION_PRODUCTO.md)
- [Plan de mejora](PLAN_MEJORA.md)
- [Estado de tareas técnicas](ESTADO_TAREAS.md)
- [Patrones de bloques](PATRONES_BLOQUES.md)
