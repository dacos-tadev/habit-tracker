# 06: Usuario de demostración

**What to build:** Un comando crea una cuenta con varios meses de historial creíble para enseñar la aplicación, y otra cuenta con datos abundantes para medir el rendimiento.

**Blocked by:** 05 (Ver la racha en la tarjeta)

**Status:** ready-for-agent

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 68

- [ ] El comando solo funciona en el entorno local y no toca los hábitos de otras cuentas.
- [ ] Ejecutarlo dos veces no duplica datos.
- [ ] Las contraseñas de las dos cuentas salen de `.env`, no del código.
- [ ] La cuenta de medida tiene 20 hábitos con 3 años de historial.
- [ ] El comando de rendimiento entra con la cuenta de medida y mide Today y la acción de marcar.
