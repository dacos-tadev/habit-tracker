# 25: Today con la letra grande en una pantalla estrecha

**What to build:** Con la letra al doble de tamaño en una pantalla de 320 px, Today no se desplaza en horizontal y el texto de las tarjetas se sigue leyendo. La barra superior y la tarjeta pasan a dos filas cuando no caben en una.

**Blocked by:** 24 (Un nombre largo sin espacios no saca el botón de la pantalla)

**Status:** resolved

**Sprint:** 2

**Origen:** hallazgo de la revisión de calidad del ticket 24.

- [x] A 320 px con la letra de 32 px no hay desplazamiento horizontal, y "Log out" queda dentro de la pantalla.
- [x] Con la letra de 24 y de 32 px, un nombre corto como "Read" cabe en una línea.
- [x] El botón "+" sigue redondo.
- [x] La comprobación se puede repetir: `sh tests/browser/long-name.sh`.

## Comments

**2026-12-27.** La barra superior no se podía repartir en varias filas, así que "Log out" salía de la pantalla (página de 463 px). En la tarjeta, el arreglo del ticket 24 permitía estrechar el texto hasta 40 px, y antes de él quedaban 84 px. Ahora la barra y la tarjeta se reparten en filas, el texto de la tarjeta pide al menos 8rem y el botón "+" ya no se encoge. A tamaño normal la tarjeta y la barra siguen en una fila.
