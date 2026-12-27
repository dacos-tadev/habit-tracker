# 10: Corregir los últimos 7 días

**What to build:** Desde el calendario, Diego marca o desmarca un día olvidado de la última semana y las rachas se recalculan.

**Blocked by:** 09 (Ver el historial en un calendario mensual)

**Status:** resolved

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 33, 34, 35

- [x] Se aceptan hoy y los 7 días anteriores. Se rechazan mañana, hace 8 días y los días no programados, también si la petición se envía a mano.
- [x] Con 9 días y un único hueco hace 3 días, corregirlo lleva la racha actual a 9 y actualiza la mejor.
- [x] Los días que se pueden corregir se distinguen de los que no, y se manejan con el teclado.
- [x] Si falla el guardado, el día vuelve a su estado y aparece un mensaje.
- [x] La regla de qué día se puede marcar está en un solo sitio, y la usan el calendario y la escritura (`Habit::writeIfMarkable`).
- [x] Una fecha imposible, como `2026-02-30` o `2026-12-32`, responde 422 y no guarda nada.
- [x] Al volver a Today con «atrás» después de corregir un día, la racha es la nueva.
- [x] Los tests de `CompletionTest` que rechazan el día anterior pasan a comprobar el límite de 7 días.

## Comments

**2026-12-27.** La regla está en `Timeline::markableDates()`. Cada día corregible tiene su propio aviso bajo el calendario, con la fecha, por la misma razón que las tarjetas de Today. Probado en navegador: teclado, fallo sin red y «atrás» hasta Today con la racha nueva.
