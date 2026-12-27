# 08: Actualizar la pestaña de ayer

**What to build:** Si Diego vuelve a una pestaña abierta el día anterior, Today se actualiza sola antes de que pueda marcar el día equivocado.

**Blocked by:** 04 (Crear un hábito y marcarlo hoy)

**Status:** resolved

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 28

- [x] Al volver a la pestaña con otra fecha en la zona de la cuenta, la página se recarga una sola vez.
- [x] Si tras recargar la fecha sigue sin coincidir, no entra en un bucle de recargas.
- [x] Una petición de marcar lleva siempre la fecha que muestra la pantalla. Si esa fecha ya no se admite, aparece un mensaje.
- [x] La comparación de fechas tiene test propio, con zonas distintas de la del dispositivo.

## Comments

**2026-12-27.** Resultados:

- `public/js/day.js` compara la fecha de la pantalla con la de la zona de la cuenta al volver a la pestaña, al restaurarla con «atrás» y al cargar, nunca tras una recarga. Por eso no hace falta guardar nada para evitar el bucle.
- Con el reloj del móvil adelantado, cada vez que se vuelve a la pestaña hay una sola recarga. Marcar sigue usando la fecha del servidor.
- En el navegador, adelantando el reloj de la página un día: al volver se recarga una vez y no repite.
