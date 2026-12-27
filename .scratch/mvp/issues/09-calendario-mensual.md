# 09: Ver el historial en un calendario mensual

**What to build:** Al abrir un hábito, Diego ve sus rachas y un calendario del mes, y puede moverse a los meses anteriores.

**Blocked by:** 05 (Ver la racha en la tarjeta), 27 (Today no engaña cuando algo falla), 28 (Una sola búsqueda de los días que tocan)

**Status:** ready-for-agent

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 30, 31, 32

- [ ] El calendario empieza en lunes y distingue días hechos, no hechos, no programados y futuros, con texto o forma además de color.
- [ ] Los días anteriores a la creación del hábito aparecen como no programados.
- [ ] Se puede llegar desde la tarjeta de Today y volver.
- [ ] El mes pedido se valida, y un valor incorrecto no produce un error del servidor.
- [ ] El hábito de otro usuario responde 404. La pantalla hace como máximo 8 consultas en cualquier mes.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
- [ ] La dirección es `/habits/{habit}?month=YYYY-MM`. Un mes no válido, futuro o anterior al primero del hábito muestra el mes actual.
- [ ] El estado de cada día lo decide una clase pura que recibe la Timeline, las fechas hechas, el día de hoy y el mes. Hoy sin marcar aparece como pendiente, no como no hecho.
- [ ] `npm run perf` mide también esta pantalla con la cuenta de medida. Si el p95 pasa de 800 ms, el trabajo se detiene y decide Diego (ADR 0010).
