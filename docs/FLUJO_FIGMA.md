# Flujo de actualización desde Figma

El diseño de Figma v1 es una referencia provisional. Los textos, imágenes, colores de marca y datos de negocio se mantienen en WordPress o requieren confirmación antes de publicarse.

1. Identificar el frame modificado y registrar si afecta a escritorio, móvil o ambos.
2. Localizar el template, template part o patrón nativo relacionado.
3. Mover a `assets/css/tokens.css` cualquier cambio global de color, tipografía, espaciado, radio o breakpoint.
4. Aplicar cambios específicos en `header.css`, `home.css` o `tienda.css` según el componente; no poner CSS de marca en el Customizer.
5. Mantener textos, imágenes, menús y productos en WordPress para que una actualización del tema no los sobrescriba.
6. Revisar teclado, foco, contraste, 1440 px y 375 px en `http://localhost:8080`.
7. Incrementar `Version` en `style.css` por cada cambio PHP o CSS desplegable.
8. Añadir una entrada en `CHANGELOG.md` con fecha, alcance y archivos afectados.
9. Ejecutar `./scripts/validate-theme.sh` y `./pack.sh`.
10. Subir el ZIP desde **Apariencia → Temas → Añadir tema → Subir tema**.

Los estilos de página se mantienen encapsulados en clases `ce-*`, de modo que un cambio de Home no tiene que modificar Blog. Los cambios de tokens sí son globales y deben revisarse en todas las vistas.
