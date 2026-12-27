# 12: Borrar un hábito con confirmación

**What to build:** Diego elimina un hábito y todo su historial después de confirmarlo.

**Blocked by:** 09 (Ver el historial en un calendario mensual)

**Status:** resolved

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 56

- [x] La confirmación nombra el hábito y avisa de que el historial se pierde.
- [x] Al confirmar desaparecen el hábito, sus frecuencias y sus marcas. Al cancelar no cambia nada.
- [x] Borrar un hábito de otro usuario responde 404 y no borra nada.
- [x] El botón de borrar está en la pantalla del hábito y la confirmación usa un `<dialog>`, como el de crear. Se cancela con Escape y el foco vuelve al botón.
- [x] Después de borrar se vuelve a Today.

## Comments

**2026-12-27.** El botón está al final de la pantalla del hábito. En la confirmación el foco empieza en «Cancel». La apertura de diálogos pasa a `public/js/dialogs.js`, que usan Today y la pantalla del hábito.
