# 26: Restaurar aunque la base esté dañada

**What to build:** Diego recupera una copia aunque la base real no exista o esté dañada. Si la restauración falla a mitad, el propio script le dice cómo volver a lo que tenía.

**Blocked by:** 07 (Copiar y restaurar la base de datos)

**Status:** ready-for-agent

**Sprint:** 3

**Origen:** P2 1 y 2 de `docs/REVIEW.md`.

- [ ] Si la copia previa falla, el script lo explica y pide una segunda confirmación, distinta de la primera, para seguir sin ella. Cualquier otra respuesta cancela sin cambiar nada.
- [ ] Con la base real inexistente, tras esa segunda confirmación la copia se restaura entera.
- [ ] Si falla la importación, el script termina con error, avisa de que la base ha quedado a medias y muestra la orden exacta para volver a la copia previa, si existe.
- [ ] Antes de confirmar, el script recuerda que hay que parar la aplicación. `docs/PROJECT.md` añade `docker compose stop app` antes de restaurar la base real y `docker compose start app` después.
- [ ] Restaurar en `habit_tracker_test` sigue sin pedir confirmación.
- [ ] Se prueba en un MySQL desechable, nunca contra la base real: base inexistente, copia defectuosa, cancelación y caso normal.
