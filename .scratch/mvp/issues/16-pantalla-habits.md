# 16: Pantalla Habits con filtro por categoría

**What to build:** Diego ve todos sus hábitos en una pantalla, crea y edita cualquiera, los borra y filtra por categoría.

**Blocked by:** 12 (Borrar un hábito con confirmación), 15 (Descripción, categoría, icono y color), 29 (Lista mínima de Habits)

**Status:** ready-for-agent

**Sprint:** 5

**Historias de `docs/SPEC.md`:** 48, 49, 53

- [ ] La lista incluye los hábitos que no tocan hoy, por orden de creación.
- [ ] Desde cada hábito se llega a la edición completa y al borrado con confirmación.
- [ ] El filtro se refleja en la dirección, y una categoría inexistente no produce un error del servidor.
- [ ] La pantalla distingue entre no tener hábitos y no tener ninguno en la categoría elegida.
- [ ] Hace como máximo 8 consultas con 50 hábitos.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
