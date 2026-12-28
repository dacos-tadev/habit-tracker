# 37: `test` deja de fallar de forma intermitente por el límite de las rachas

**What to build:** `npm run test` termina con código 0 de forma repetible sin dejar de comprobar el criterio del sprint 3: el cálculo de las rachas de 20 hábitos con 3 años de historial tarda 100 ms o menos.

**Blocked by:** None

**Status:** resolved

**Sprint:** 4

**Origen:** criterio común de comprobaciones de `docs/verify/sprint-4.md`, segundo ciclo.

- [x] El test conserva los mismos datos y el mismo límite de 100 ms.
- [x] `npm run test` termina con código 0 en tres ejecuciones seguidas.
- [x] La cobertura sigue en el 80 % o más.
- [x] `lint` y `typecheck` siguen en 0.

## Comments

**2026-12-28.** El test medía el cálculo con PCOV recogiendo cobertura, algo que las páginas no hacen: Apache tiene `pcov.enabled=0`. Medido en el contenedor, el mismo cálculo tarda 80 a 107 ms con la cobertura activa y 23 a 29 ms sin PCOV. El test lleva ahora el grupo `timing`: la pasada con cobertura lo excluye y una segunda pasada lo ejecuta con `pcov.enabled=0`. Se probó a abaratar `Timeline::dueDates` y no dio una mejora medible, así que no se tocó.

Las tres ejecuciones tardaron entre 75 y 88 segundos, por encima de los 60 que pide el `perf:` del sprint 1. La causa probable es la del ticket 38.
