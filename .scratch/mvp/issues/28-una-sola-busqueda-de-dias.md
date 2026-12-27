# 28: Una sola búsqueda de los días que tocan

**What to build:** Un único recorrido decide qué días tocaba un hábito, y una única consulta trae sus marcas. No cambia nada visible: prepara el calendario del ticket 09.

**Blocked by:** 05 (Ver la racha en la tarjeta)

**Status:** ready-for-agent

**Sprint:** 3

**Origen:** P2 7 y 8 de `docs/REVIEW.md`.

- [ ] `Timeline::dueDates()` admite un primer día opcional, e `isDue()` usa ese mismo recorrido con un solo día.
- [ ] Hay casos de prueba con un rango que empieza antes del primer día, justo en un cambio de frecuencia y después de él. El corte actual (`$date === $next`) no sirve cuando el rango empieza después del cambio.
- [ ] Una sola consulta devuelve las fechas hechas agrupadas por hábito, y la usan Today y la acción de marcar. No crea un modelo por marca.
- [ ] Los tests que ya existen pasan sin modificarlos, y Today hace las mismas consultas que antes.
- [ ] Un test con `hrtime` comprueba que las rachas de 20 hábitos con 3 años de historial tardan 100 ms o menos, sin contar la base de datos.
