> Documento de referencia histórica. Para el estado y las decisiones vigentes consultar [ESTADO_ACTUAL.md](ESTADO_ACTUAL.md) y el registro operativo. No repetir tareas completadas ni usar sus instrucciones antiguas de ZIP, overlays o dependencias como una orden actual.

# Backlog visual — Figma v2

Este backlog convierte la referencia vigente de Figma v2 en tareas de
desarrollo. Los frames marcados con `✅`, especialmente `✅ HOME - Desktop.png`
y `✅ HOME - Mobile.png`, son la fuente visual principal para tokens, tipografía,
composición, responsive y componentes.

La v2 define la dirección visual, pero no confirma por sí sola textos clínicos,
testimonios, datos de contacto, precios, flujo de reservas ni derechos de uso
de imágenes. Esos datos siguen dependiendo de WordPress y de las decisiones
registradas en `docs/TAREAS_CONTENIDO_PENDIENTES.md`.

## Orden de ejecución

1. `HOME-V2-001` a `HOME-V2-004`: cerrar tokens, fuente y recursos.
2. `HOME-V2-010` a `HOME-V2-012`: preparar estructura compartida y header/footer.
3. `HOME-V2-020` a `HOME-V2-029`: implementar las secciones del HOME.
4. `HOME-V2-030` a `HOME-V2-034`: contenido, responsive, accesibilidad y rendimiento.
5. `HOME-V2-040`: revisión visual final, regresión y empaquetado.

## Fase 0 — Sistema visual y recursos

### HOME-V2-001 — Extraer y documentar tokens de Figma v2

- **Prioridad:** P0
- **Estado:** Completada técnicamente; paleta pendiente de aprobación
- Definir en `assets/css/tokens.css` colores, tipografías, tamaños, pesos,
  espaciados, anchos, radios, sombras, breakpoints y estados de interacción.
- Tomar como referencia la relación visual de v2: azul marino, blanco, fondos
  cálidos, rosa claro de testimonios y botones redondeados.
- No copiar colores aproximados sin validarlos con la fuente de diseño.
- Revisar el uso de los tokens en todas las páginas, no solo en HOME.
- **Cierre:** todos los valores visuales relevantes están centralizados y no
  quedan colores de marca hardcodeados fuera de `tokens.css`.

### HOME-V2-002 — Confirmar e integrar la tipografía de v2

- **Prioridad:** P0
- **Estado:** Completada
- Lora para titulares y Mulish para destacados, interfaz y texto largo.
- Fuentes variables WOFF2 servidas desde el tema, con las licencias OFL en `assets/fonts/`.
- Carga y ajuste de la portada comprobados a 1440 px y 375 px.

### HOME-V2-003 — Mapear recursos gráficos de v2

- **Prioridad:** P0
- **Estado:** En curso parcial; derechos, alt finales y Biblioteca de medios pendientes
- Relacionar cada frame con su asset de hero, objetivos, tratamientos,
  tecnologías, presentación y Skin Lab.
- Confirmar derechos, textos alternativos, recortes y versiones desktop/mobile.
- Mantener `srcset`, dimensiones y prioridad de carga solo para el hero.
- Preparar la carga en Biblioteca de medios para producción cuando se confirme.
- **Cierre:** no hay imagen provisional en el HOME y cada recurso tiene uso,
  alt y recorte definidos.

### HOME-V2-004 — Definir inventario de componentes visuales

- **Prioridad:** P1
- **Estado:** Completada técnicamente
- Documentar variantes de botones, tarjetas, carruseles, etiquetas, flechas,
  overlays, separadores y estados hover/focus.
- Reutilizar clases `ce-*` y evitar estilos específicos sin token.
- **Cierre:** cada componente de v2 tiene una clase, una variante y un estado
  responsive identificable.

## Fase 1 — Estructura compartida

### HOME-V2-010 — Replantear la estructura de la portada

- **Prioridad:** P0
- **Estado:** Completada
- Organizar el HOME con una estructura semántica equivalente a v2: hero,
  objetivos, tratamientos, recomendación, tecnologías, clínica, Skin Lab,
  valoración, testimonios y footer.
- Separar template parts cuando una sección tenga lógica o responsive propio.
- Mantener el contenido editable desde WordPress y el fallback sin datos reales.
- **Cierre:** la estructura HTML permite aplicar v2 sin depender de estilos
  heredados de la maqueta anterior.

### HOME-V2-011 — Adaptar header overlay y navegación móvil

- **Prioridad:** P0
- **Estado:** Completada
- Superponer el header al hero en HOME, con variante clara sobre imagen.
- Mantener una variante legible para páginas interiores.
- Ajustar logo, navegación, CTA y selector de idioma a la composición de v2.
- En móvil, usar logo sobre hero y menú compacto sin segunda fila innecesaria.
- Mantener teclado, foco, Escape y atributos ARIA existentes.
- **Archivos previstos:** `header.css`, `site-header.php`, `navigation.js`.

### HOME-V2-012 — Adaptar footer a la composición de v2

- **Prioridad:** P1
- **Estado:** Completada técnicamente; contenido editorial pendiente
- Aplicar fondo azul oscuro, columnas claras, separador y copyright inferior.
- Mantener las cinco áreas editables y el menú legal.
- Diseñar la reorganización vertical de las columnas en 375 px.
- No rellenar datos de contacto, horarios o redes hasta su aprobación.

## Fase 2 — Secciones del HOME

### HOME-V2-020 — Implementar hero de HOME v2

- **Prioridad:** P0
- **Estado:** Completada técnicamente
- Imagen full-bleed con recorte responsive.
- Texto centrado sobre la imagen, sin panel blanco.
- Título serif, subtítulo y dos CTAs outline según v2.
- Ajustar contraste mediante overlay sin ocultar la fotografía.
- **Cierre:** coincide visualmente en escritorio y móvil sin desbordamientos.

### HOME-V2-021 — Implementar carrusel de objetivos

- **Prioridad:** P0
- **Estado:** Completada técnicamente
- Escritorio: cuatro tarjetas visibles en una fila.
- Móvil: una tarjeta visible y parte de la siguiente.
- Imagen de fondo, overlay, esquinas redondeadas y texto centrado.
- Añadir navegación accesible y soporte táctil.
- Mantener los objetivos editables y no inventar etiquetas definitivas.

### HOME-V2-022 — Implementar grid de tratamientos

- **Prioridad:** P0
- **Estado:** Completada
- Escritorio: tres columnas por dos filas.
- Móvil: dos columnas.
- Imagen full-card, overlay de texto y radios consistentes.
- Mantener enlaces a las seis categorías existentes.

### HOME-V2-023 — Implementar banner de recomendación médica

- **Prioridad:** P0
- **Estado:** Completada técnicamente; copy clínico pendiente
- Banner full-width con textura y copy centrado.
- CTA redondeado y contraste suficiente.
- El contenido clínico debe seguir siendo editable y pendiente de aprobación.

### HOME-V2-024 — Implementar carrusel de tecnologías

- **Prioridad:** P1
- **Estado:** Completada técnicamente
- Escritorio: tres tarjetas visibles y continuidad horizontal.
- Móvil: una tarjeta visible y parte de la siguiente.
- Tarjetas oscuras, redondeadas, con imagen y nombre superpuesto.
- Añadir enlace a Tecnología médica.

### HOME-V2-025 — Implementar bloque de presentación de la clínica

- **Prioridad:** P1
- **Estado:** Completada técnicamente; copy pendiente
- Escritorio: imagen a la izquierda y texto a la derecha.
- Móvil: imagen arriba y texto debajo.
- Ajustar proporciones, alineación y CTA a Figma v2.

### HOME-V2-026 — Implementar banner Skin Lab

- **Prioridad:** P1
- **Estado:** Completada técnicamente; destino pendiente
- Imagen full-width con copy y CTA superpuestos.
- Usar las versiones desktop/mobile disponibles.
- No publicar destino definitivo hasta confirmar el flujo de Skin Lab.

### HOME-V2-027 — Implementar CTA de valoración

- **Prioridad:** P1
- **Estado:** Completada técnicamente; flujo de reservas pendiente
- Bloque independiente centrado después de Skin Lab.
- Aplicar jerarquía, espaciado y botón azul de v2.
- Conservar Contacto como fallback mientras no exista herramienta de reservas.

### HOME-V2-028 — Implementar testimonios

- **Prioridad:** P1
- **Estado:** Completada técnicamente; testimonios bloqueados por contenido
- Fondo rosa claro.
- Dos tarjetas en escritorio y una tarjeta visible en móvil.
- Estrellas, autor y navegación visual según v2.
- Mostrar solo testimonios aprobados; mientras tanto, mantener estado editorial
  pendiente sin presentarlo como contenido real.

### HOME-V2-029 — Ajustar botones, tarjetas y microinteracciones

- **Prioridad:** P1
- **Estado:** Completada
- Normalizar radios tipo píldora, tamaños, uppercase, flechas y estados hover,
  focus y active.
- Igualar los espacios entre título, etiqueta, CTA e imagen.
- Respetar `prefers-reduced-motion`.

## Fase 3 — Contenido, responsive y calidad

### HOME-V2-030 — Sustituir placeholders por contenido aprobado

- **Prioridad:** P0
- **Estado:** Bloqueada por contenido
- Completar propuesta de valor, objetivos, textos de tratamientos, tecnologías,
  presentación, Skin Lab, valoración y testimonios.
- Revisar textos alternativos y destinos de todos los CTAs.
- Cerrar conjuntamente con `CONT-011`, `CONT-012`, `CONT-013` y `CONT-014`.

### HOME-V2-031 — Configurar contenido de footer

- **Prioridad:** P0
- **Estado:** Bloqueada por contenido
- Cargar contacto, horario, servicios, legal, redes y copyright en WordPress.
- Probar enlaces reales en escritorio y móvil.
- Depende de `CONT-014`, `CONT-021` y `CONT-030`.

### HOME-V2-032 — Revisión responsive de HOME

- **Prioridad:** P0
- **Estado:** Completada técnicamente; revisión visual final pendiente
- Validar como mínimo 1440 px y 375 px.
- Comprobar recortes, carruseles, orden de bloques, navegación, tipografía y
  ausencia de scroll horizontal accidental.
- Revisar también anchos intermedios de tablet.

### HOME-V2-033 — Auditoría de accesibilidad visual

- **Prioridad:** P0
- **Estado:** Completada técnicamente; contraste final depende del copy aprobado
- Contraste de texto sobre fotografías y fondos.
- Navegación por teclado de carruseles y CTAs.
- `alt`, jerarquía de encabezados, foco visible y estados de interacción.
- No depender solo del color para comunicar estados.

### HOME-V2-034 — Optimizar carga y rendimiento

- **Prioridad:** P1
- **Estado:** Completada técnicamente
- Mantener hero prioritario y resto de imágenes lazy.
- Verificar `srcset`, WebP, dimensiones y peso total.
- Evitar cargar scripts de carrusel donde no sean necesarios.

## Fase 4 — Validación y publicación

### HOME-V2-040 — Comparativa visual y cierre técnico

- **Prioridad:** P0
- **Estado:** En curso; cierre bloqueado por validación Docker y revisión visual final
- Comparar HOME local con los frames ✅ de Figma v2 en desktop y móvil.
- Ejecutar `docker compose config`, `docker compose ps` y petición HTTP a
  `http://localhost:8080/`.
- Ejecutar `./scripts/validate-theme.sh`, `git diff --check` y `./pack.sh`.
- Incrementar la versión del tema y actualizar `CHANGELOG.md` por los cambios
  CSS/PHP.
- Registrar en `docs/ESTADO_TAREAS.md` archivos, validaciones y fecha de cierre.
