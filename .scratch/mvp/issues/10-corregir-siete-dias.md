# 10: Corregir los últimos 7 días

**What to build:** Desde el calendario, Diego marca o desmarca un día olvidado de la última semana y las rachas se recalculan.

**Blocked by:** 09 (Ver el historial en un calendario mensual)

**Status:** ready-for-agent

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 33, 34, 35

- [ ] Se aceptan hoy y los 7 días anteriores. Se rechazan mañana, hace 8 días y los días no programados, también si la petición se envía a mano.
- [ ] Con 9 días y un único hueco hace 3 días, corregirlo lleva la racha actual a 9 y actualiza la mejor.
- [ ] Los días que se pueden corregir se distinguen de los que no, y se manejan con el teclado.
- [ ] Si falla el guardado, el día vuelve a su estado y aparece un mensaje.
