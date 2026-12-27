# 12: Borrar un hábito con confirmación

**What to build:** Diego elimina un hábito y todo su historial después de confirmarlo.

**Blocked by:** 09 (Ver el historial en un calendario mensual)

**Status:** ready-for-agent

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 56

- [ ] La confirmación nombra el hábito y avisa de que el historial se pierde.
- [ ] Al confirmar desaparecen el hábito, sus frecuencias y sus marcas. Al cancelar no cambia nada.
- [ ] Borrar un hábito de otro usuario responde 404 y no borra nada.
- [ ] El botón de borrar está en la pantalla del hábito y la confirmación usa un `<dialog>`, como el de crear. Se cancela con Escape y el foco vuelve al botón.
- [ ] Después de borrar se vuelve a Today.
