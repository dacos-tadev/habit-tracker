# 05: Ver la racha en la tarjeta

**What to build:** Cada tarjeta muestra la racha actual y la mejor, y las dos se actualizan al marcar y desmarcar.

**Blocked by:** 04 (Crear un hábito y marcarlo hoy)

**Status:** resolved

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 26, 36

- [x] La racha se calcula con clases que no usan la base de datos ni el reloj: reciben el historial, las fechas hechas y el día de hoy.
- [x] Con 5 días hechos y hoy pendiente, la actual es 5. Al día siguiente sin haber marcado, es 0 y la mejor sigue en 5.
- [x] Los tests cubren el cambio de mes y de año, el 29 de febrero, y los días de 23 y 25 horas en `Europe/Madrid`.
- [x] La respuesta al marcar trae las rachas nuevas y la tarjeta las muestra sin recargar.
- [x] Today sigue haciendo como máximo 8 consultas.

## Comments

**2026-12-27.** Resultados:

- `Streaks` es una clase pura en `app/Domain`. Recorre los días en UTC, así que el cambio de hora no le afecta; los tests de los días de 23 y 25 horas comprueban además que "hoy" cambia a la medianoche de Madrid.
- Today lee todas las marcas en una sola consulta y sin crear un modelo por marca. El máximo de 8 consultas se sigue comprobando con un test.
- En el navegador, a 390 px: de `Streak 5 · Best 5` a `6 · 6` al marcar y de vuelta al desmarcar, sin recargar. A 320 px no hay desplazamiento horizontal con un nombre largo.
