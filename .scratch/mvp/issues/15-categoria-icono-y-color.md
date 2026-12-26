# 15: Descripción, categoría, icono y color

**What to build:** El formulario completo permite describir un hábito y darle una categoría, que propone un icono y un color.

**Blocked by:** 13 (Hábitos mensuales y sección This month)

**Status:** ready-for-agent

**Sprint:** 5

**Historias de `docs/SPEC.md`:** 50, 51, 52

- [ ] La descripción admite 280 caracteres y se muestra en la pantalla del hábito, sin interpretar HTML.
- [ ] Las ocho categorías, los 24 iconos y los 8 colores son listas cerradas que valida el servidor. La categoría por defecto es Other.
- [ ] Elegir una categoría propone icono y color, sin pisar los que el usuario ya haya cambiado.
- [ ] Los hábitos creados antes reciben la categoría Other con su icono y su color.
- [ ] Los iconos de Lucide van en el proyecto con su licencia ISC.
- [ ] Los 8 colores cumplen el contraste mínimo en los temas claro y oscuro, y cada opción tiene un nombre legible.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
