# 24: Un nombre largo sin espacios no saca el botón de la pantalla

**What to build:** Con un nombre válido y largo sin espacios, la tarjeta de Today conserva su ancho y el nombre pasa a varias líneas. El botón de marcar y las rachas se ven sin desplazar la página.

**Blocked by:** 04 (Crear un hábito y marcarlo hoy)

**Status:** resolved

**Sprint:** 2

**Origen:** criterio 1 de `docs/verify/sprint-2.md`.

- [x] Con 100 caracteres sin espacios, a 320, 390 y 1280 px, no hay desplazamiento horizontal.
- [x] A esos tres anchos, el nombre, las rachas y el botón quedan dentro de la pantalla.
- [x] La comprobación se puede repetir: `sh tests/browser/long-name.sh`.

## Comments

**2026-12-27.** La causa era que `overflow-wrap: break-word` no reduce el ancho mínimo de un texto, así que la columna de la lista crecía hasta la palabra entera. Se arregla con `overflow-wrap: anywhere` en el texto de la tarjeta.

`tests/browser/long-name.sh` pinta Today con la plantilla y el CSS reales, sin tocar la base de datos, y mide con `agent-browser`. Se ejecuta en el ordenador porque el contenedor `app` no tiene navegador, así que `npm run test` no la incluye. Antes del arreglo fallaba en los tres anchos (página de 1929 px a 320 y 390, y de 2313 px a 1280).
