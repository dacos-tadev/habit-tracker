# 31: Una pantalla antigua no escribe lo que Diego no ha pedido

**What to build:** Si Today sigue abierta al cambiar el día, un toque la recarga en lugar de marcar el día anterior. Guardar desde una pantalla antigua sin tocar los días no deshace un cambio hecho en otro dispositivo.

**Blocked by:** None

**Status:** resolved

**Sprint:** 4

**Origen:** P2 1 y 2 de `docs/REVIEW.md`.

- [x] Un toque en Today después de medianoche, con la página abierta desde antes, recarga la página y no envía la marca.
- [x] Con el reloj del móvil adelantado, marcar sigue funcionando y no hay recargas en bucle.
- [x] Guardar solo el nombre desde una pantalla cargada antes de un cambio de días conserva los días nuevos.
- [x] Cambiar los días desde esa pantalla antigua sí los guarda.
- [x] Tras un guardado rechazado, el formulario sigue recordando los días con los que se cargó.
