# Estado del proyecto

- **Fase:** segunda vuelta de BUILD del Sprint 1 cerrada el 2026-12-26.
- **Hecho:** tickets 01, 02 y 03 y los cuatro pendientes tras el primer VERIFY. `docs/verify/sprint-1.md` es anterior a estos cambios.
- **Siguiente paso:** VERIFY del Sprint 1 otra vez. Después, BUILD del Sprint 2.

## Qué mirar en VERIFY

- `config/` recortado: sesión, cookie y remitente del correo.
- Registro y reenvío con el correo caído, probados con Apache.
- El p95 de la entrada no se ha vuelto a medir, ni se ha probado en el móvil.

## Anotado para más adelante

- Ticket 21: decidir un único sitio para «no se pudo enviar el correo», sin revelar qué direcciones tienen cuenta.
- Menores sin corregir, en `.workflow/review/sprint-1.md`.

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`.
- PHP, Composer y Node se ejecutan siempre en el contenedor `app`.
- `config/` solo guarda lo que cambia respecto a Laravel.
- Un hábito archivado es de solo lectura, no se marcan días anteriores a su creación y archivar pone a cero la racha actual.
- Cualquier herramienta no aprobada en `docs/PROJECT.md` necesita el visto bueno de Diego.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario; hay una copia en `~/habit-tracker-backups/`.
- Tests como `root`, Apache como `www-data`: un fallo solo web puede ser de permisos.
- Fortify solo tiene activos el registro y la verificación. Para el ticket 23, Diego crea antes las credenciales de Google.
- La aplicación ve todos los dispositivos como `172.18.0.1`. Si la entrada supera un p95 de 800 ms, Diego decide si se mueve el repositorio.

## Bloqueos

Ninguno.
