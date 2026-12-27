# 29: Lista mínima de Habits

**What to build:** Diego llega a cualquiera de sus hábitos desde una pantalla Habits, también a los que hoy no tocan.

**Blocked by:** 09 (Ver el historial en un calendario mensual)

**Status:** resolved

**Sprint:** 3

**Origen:** hueco detectado al planificar el Sprint 3. Con el ticket 11, un hábito que hoy no toca desaparece de Today, y la pantalla Habits completa no llega hasta el ticket 16. Historia 48 de `docs/SPEC.md`.

- [x] `/habits` muestra todos los hábitos del usuario por orden de creación, cada uno con un enlace a su pantalla.
- [x] Se llega desde la barra de Today y se puede volver. La barra sigue cabiendo a 320 px, también con la letra grande.
- [x] Sin hábitos aparece un mensaje propio.
- [x] No aparecen los hábitos de otro usuario. La pantalla hace 8 consultas o menos, y las mismas con 1 hábito que con 20.
- [x] No incluye filtros, edición ni archivo: los añade el ticket 16 sobre esta misma pantalla.
- [x] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.

## Comments

**2026-12-27.** Para que los tres botones quepan en la barra a 320 px, «Log out» lleva menos relleno ahí y la separación de la barra baja a 0,75rem. Con la letra grande, los botones bajan de fila.
