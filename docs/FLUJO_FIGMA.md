# Flujo de actualización desde Figma

Los frames con `✅` de la exportación en `figma/v4/Web Eterna(3)` son la
referencia vigente. Las fotos de
`docs/*.zip` se preparan como WebP en el tema. Los textos y la composición
de las páginas se editan en Gutenberg.

1. Identificar el frame aprobado y registrar si afecta a escritorio, móvil o ambos.
2. Localizar el template, template part o patrón nativo relacionado.
3. Mover a `assets/css/tokens.css` cualquier cambio global de color, tipografía, espaciado, radio o breakpoint.
4. Aplicar cambios específicos en `header.css`, `home.css` o `tienda.css` según el componente; no poner CSS de marca en el Customizer.
5. Mantener textos, imágenes, menús y productos en WordPress para que una actualización del tema no los sobrescriba.
6. Comparar la implementación con el PNG/JPG del frame usando `scripts/compare-figma.py`. Ejemplo:

   ```sh
   python3 scripts/compare-figma.py "figma/v4/Web Eterna(3)/✅ HOME - Desktop.png" --url http://localhost:8080/
   ```

   Para móvil, usa la imagen móvil y un `--url` con la ruta correspondiente. El comando toma el ancho de la referencia, captura el viewport y crea `artifacts/figma-comparison/<frame>/comparacion.html`, donde el control permite revelar la captura web sobre Figma. Añade `--full-page` para comparar una captura de página completa o `--viewport 1440x900` para fijar dimensiones. Requiere `python3 -m pip install Pillow playwright` y `python3 -m playwright install chromium` una sola vez por entorno.
7. Revisar teclado, foco, contraste, 1440 px y 375 px en `http://localhost:8080`, corrigiendo diferencias visibles antes de cerrar.
8. Incrementar `Version` en `style.css` por cada cambio PHP o CSS desplegable.
9. Añadir una entrada en `CHANGELOG.md` con fecha, alcance y archivos afectados.
10. Ejecutar `./scripts/validate-theme.sh` y `./pack.sh`.
11. Subir el ZIP desde **Apariencia → Temas → Añadir tema → Subir tema**.

Los estilos de página se mantienen encapsulados en clases `ce-*`, de modo que un cambio de Home no tiene que modificar Blog. Los cambios de tokens sí son globales y deben revisarse en todas las vistas.
