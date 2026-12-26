# 18: Fijar metas y ver su progreso

**What to build:** En la pantalla del hábito, Diego fija cuántas veces quiere cumplirlo en una semana, un mes o un año y ve cuánto lleva.

**Blocked by:** 09 (Ver el historial en un calendario mensual), 14 (Cambiar entre semanal y mensual con aviso)

**Status:** ready-for-agent

**Sprint:** 6

**Historias de `docs/SPEC.md`:** 57, 58, 59, 60, 61

- [ ] Cada meta se puede crear, cambiar y quitar. Los máximos son 7, 31 y 366.
- [ ] Los hábitos mensuales solo admiten la meta anual, de 1 a 12, también si la petición se envía a mano.
- [ ] El progreso cuenta todas las marcas del periodo natural. La semana del 28-12-2026 al 3-1-2027 cuenta entera, y el mes y el año empiezan en cero el 1 de enero.
- [ ] Corregir un día pasado actualiza el progreso de su periodo.
- [ ] Al pasar a mensual se quitan las metas semanal y mensual, y la anual si es mayor que 12. El aviso lo dice antes de confirmar.
- [ ] El progreso se entiende sin depender del color. Las metas no añaden consultas a la pantalla.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
