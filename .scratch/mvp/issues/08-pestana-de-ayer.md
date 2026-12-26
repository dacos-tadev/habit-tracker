# 08: Actualizar la pestaña de ayer

**What to build:** Si Diego vuelve a una pestaña abierta el día anterior, Today se actualiza sola antes de que pueda marcar el día equivocado.

**Blocked by:** 04 (Crear un hábito y marcarlo hoy)

**Status:** ready-for-agent

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 28

- [ ] Al volver a la pestaña con otra fecha en la zona de la cuenta, la página se recarga una sola vez.
- [ ] Si tras recargar la fecha sigue sin coincidir, no entra en un bucle de recargas.
- [ ] Una petición de marcar lleva siempre la fecha que muestra la pantalla. Si esa fecha ya no se admite, aparece un mensaje.
- [ ] La comparación de fechas tiene test propio, con zonas distintas de la del dispositivo.
