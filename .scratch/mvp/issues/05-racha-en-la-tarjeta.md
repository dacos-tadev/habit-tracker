# 05: Ver la racha en la tarjeta

**What to build:** Cada tarjeta muestra la racha actual y la mejor, y las dos se actualizan al marcar y desmarcar.

**Blocked by:** 04 (Crear un hábito y marcarlo hoy)

**Status:** ready-for-agent

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 26, 36

- [ ] La racha se calcula con clases que no usan la base de datos ni el reloj: reciben el historial, las fechas hechas y el día de hoy.
- [ ] Con 5 días hechos y hoy pendiente, la actual es 5. Al día siguiente sin haber marcado, es 0 y la mejor sigue en 5.
- [ ] Los tests cubren el cambio de mes y de año, el 29 de febrero, y los días de 23 y 25 horas en `Europe/Madrid`.
- [ ] La respuesta al marcar trae las rachas nuevas y la tarjeta las muestra sin recargar.
- [ ] Today sigue haciendo como máximo 8 consultas.
