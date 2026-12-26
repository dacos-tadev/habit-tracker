# 14: Cambiar entre semanal y mensual con aviso

**What to build:** Al pasar un hábito de semanal a mensual, o al revés, la aplicación explica qué se pierde antes de guardar.

**Blocked by:** 13 (Hábitos mensuales y sección This month)

**Status:** ready-for-agent

**Sprint:** 4

**Historias de `docs/SPEC.md`:** 47

- [ ] El aviso dice que la racha actual y la mejor vuelven a cero y que el historial se conserva. Cancelar no cambia nada.
- [ ] El cambio vale desde hoy, o desde mañana si hoy está marcado. En ese caso la racha se mantiene hasta mañana.
- [ ] Las marcas anteriores siguen en el calendario, pero no cumplen el mes ni cuentan para la racha nueva.
- [ ] Cambiar y deshacerlo el mismo día, sin marcar, conserva la racha.
- [ ] El servidor exige la confirmación, aunque la petición se envíe a mano.
