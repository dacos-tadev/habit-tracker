# 32: Timeline decide los cambios de frecuencia y el hábito se busca en un solo sitio

**What to build:** Prepara los hábitos mensuales. `Timeline` decide qué cambia al editar la frecuencia y desde qué día, y no se puede construir vacía. La ruta resuelve el hábito entre los del usuario conectado. Editar un hábito que se acaba de borrar responde 404.

**Blocked by:** 31 (Una pantalla antigua no escribe lo que Diego no ha pedido)

**Status:** ready-for-agent

**Sprint:** 4

**Origen:** P2 5, 7 y 8 de `docs/REVIEW.md`.

- [ ] `Timeline` compara frecuencias y calcula la fecha efectiva; `Habit` solo guarda el resultado.
- [ ] Construir una `Timeline` sin frecuencias lanza un error.
- [ ] Todas las rutas de un hábito lo reciben ya buscado entre los del usuario: uno ajeno responde 404 sin que la acción tenga que acordarse.
- [ ] Guardar un hábito que otra petición acaba de borrar responde 404.
- [ ] Today, la pantalla del hábito y la acción de marcar no hacen más consultas que antes.
