# 06: Usuario de demostración

**What to build:** Un comando crea una cuenta con varios meses de historial creíble para enseñar la aplicación, y otra cuenta con datos abundantes para medir el rendimiento.

**Blocked by:** 05 (Ver la racha en la tarjeta)

**Status:** resolved

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 68

- [x] El comando solo funciona en el entorno local y no toca los hábitos de otras cuentas.
- [x] Ejecutarlo dos veces no duplica datos.
- [x] Las contraseñas de las dos cuentas salen de `.env`, no del código.
- [x] La cuenta de medida tiene 20 hábitos con 3 años de historial.
- [x] El comando de rendimiento entra con la cuenta de medida y mide Today y la acción de marcar.

## Comments

**2026-12-27.** Resultados:

- `php artisan db:seed` crea `demo@example.com` (5 hábitos, 6 meses) y `perf@example.com` (20 hábitos diarios, 3 años). Las contraseñas son `DEMO_PASSWORD` y `PERF_PASSWORD`.
- Probado contra la base de tests con las variables pasadas por línea de comandos. En la base real no se ha ejecutado: faltan las dos variables en `.env` y en `.env.example`, que la IA no puede tocar.
- `npm run perf` sin ruta entra con la cuenta de medida. Medido el 2026-12-27 contra la base de tests: Today, p95 de 857 ms antes de agrupar las marcas con un bucle y de 790 y 809 ms después; marcar, 367 a 442 ms.
- La máquina iba lenta ese día: la pantalla de entrada dio un p95 de 489 y 533 ms, frente a 119 ms en la verificación del sprint 1. Pintar las vistas cuesta unos 150 ms aunque no haya tarjetas, porque cada consulta de un fichero en `/mnt/c` tarda unos 4 ms. Las rachas de 20 hábitos con 3 años cuestan de 55 a 90 ms.
- VERIFY tiene que medir Today de nuevo. Si no llega, el ADR 0010 dice que Diego decide si se mueve el repositorio.
