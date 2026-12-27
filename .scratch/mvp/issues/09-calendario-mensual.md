# 09: Ver el historial en un calendario mensual

**What to build:** Al abrir un hábito, Diego ve sus rachas y un calendario del mes, y puede moverse a los meses anteriores.

**Blocked by:** 05 (Ver la racha en la tarjeta), 27 (Today no engaña cuando algo falla), 28 (Una sola búsqueda de los días que tocan)

**Status:** resolved

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 30, 31, 32

- [x] El calendario empieza en lunes y distingue días hechos, no hechos, no programados y futuros, con texto o forma además de color.
- [x] Los días anteriores a la creación del hábito aparecen como no programados.
- [x] Se puede llegar desde la tarjeta de Today y volver.
- [x] El mes pedido se valida, y un valor incorrecto no produce un error del servidor.
- [x] El hábito de otro usuario responde 404. La pantalla hace como máximo 8 consultas en cualquier mes.
- [x] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
- [x] La dirección es `/habits/{habit}?month=YYYY-MM`. Un mes no válido, futuro o anterior al primero del hábito muestra el mes actual.
- [x] El estado de cada día lo decide una clase pura que recibe la Timeline, las fechas hechas, el día de hoy y el mes. Hoy sin marcar aparece como pendiente, no como no hecho.
- [x] `npm run perf` mide también esta pantalla con la cuenta de medida. Si el p95 pasa de 800 ms, el trabajo se detiene y decide Diego (ADR 0010).

## Comments

**2026-12-27.** Medido con `npm run perf` sobre la cuenta de medida (3 años): p95 de la pantalla del hábito 153 ms, Today 252 ms y marcar 153 ms. A 320 px con la letra de 32 px, las flechas de mes bajan a otra fila y el margen lateral de todas las pantallas se reduce al 5 % del ancho. Desde Today se llega tocando el nombre; el ticket 11 lo cambia por la tarjeta desplegable.
