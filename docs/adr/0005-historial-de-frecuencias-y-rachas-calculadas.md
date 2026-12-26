# Historial de frecuencias y rachas calculadas al consultarlas

La frecuencia de un hábito se puede cambiar en cualquier momento. Guardamos cada frecuencia con la fecha desde la que vale, y cada día se evalúa con la que tenía entonces. Así, añadir el viernes a un hábito de lunes y miércoles no rompe la racha por viernes pasados en los que no tocaba.

La racha actual y la mejor se calculan a partir de ese historial y de los días hechos cada vez que se consultan. No se guardan en la base de datos.

## Opciones consideradas

- **Guardar solo la frecuencia actual:** es más simple, pero cada cambio reescribe el pasado y puede romper rachas legítimas.
- **Guardar la racha en un contador:** es más rápido de leer, pero hay que corregirlo al marcar días pasados, al cambiar la frecuencia y al terminar cada día, y puede acabar siendo incorrecto.

## Consecuencias

- Los periodos en que un hábito está archivado también deben quedar registrados, porque archivar pone a cero la racha actual sin borrar la mejor.
- Las rachas de días y de meses no se mezclan: al cambiar de semanal a mensual, o al revés, la actual y la mejor se calculan solo desde ese cambio.
