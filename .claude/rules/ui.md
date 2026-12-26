---
paths:
  - "**/*.{tsx,jsx,vue,svelte,css,html,blade.php}"
---

# Interfaz

**Skills, en este orden:** `impeccable` (diseño general), `better-interface` (detalles de la interfaz) y `emil-design-eng` (animación y acabado). En BUILD se activan solas al leer un fichero de interfaz. Si no aparecen, díselo a Diego: la sesión no se abrió con `fase.ps1 build`.

**Mínimos de accesibilidad:**
- Todo se puede usar con el teclado, en un orden lógico y con el foco siempre visible.
- Contraste de 4,5:1 en el texto normal y de 3:1 en el texto grande, los iconos y los bordes de los controles.
- HTML semántico: `button` para acciones, `a` para navegar y encabezados sin saltos de nivel.
- Cada campo tiene su `label`, y los errores se explican con texto, no solo con color.
- Las imágenes con contenido llevan `alt` descriptivo; las decorativas, `alt=""`.
- Las animaciones respetan `prefers-reduced-motion`.

**Estados:** cada vista contempla carga, vacío y error, además del caso normal.
