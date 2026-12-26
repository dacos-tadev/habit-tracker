# 17: Archivar y recuperar un hábito

**What to build:** Diego retira un hábito de Today sin perder su historial y lo recupera cuando quiere, con su mejor racha.

**Blocked by:** 16 (Pantalla Habits con filtro por categoría)

**Status:** ready-for-agent

**Sprint:** 5

**Historias de `docs/SPEC.md`:** 54, 55

- [ ] Antes de archivar, la confirmación avisa de que la racha actual vuelve a cero, incluso si se recupera el mismo día.
- [ ] El hábito desaparece de Today al momento y aparece aparte en Habits.
- [ ] Con una racha de 10 y hoy marcado, al archivar la actual es 0 y la mejor 10.
- [ ] Archivar, recuperar y volver a archivar el mismo día no falla ni duplica periodos.
- [ ] Los días archivados no rompen la racha y no se pueden marcar.
- [ ] Un hábito archivado es de solo lectura: el servidor rechaza editarlo, marcarlo y corregirlo.
- [ ] Un hábito mensual hecho, archivado y recuperado en el mismo mes sigue apareciendo como hecho.
- [ ] Una cuenta de medida tiene 50 hábitos, 20 de ellos archivados.
