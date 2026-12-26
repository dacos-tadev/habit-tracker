# Estado del proyecto

- **Fase:** BUILD del Sprint 1 cerrado el 2026-12-26. Sin verificar.
- **Hecho:** tickets 01, 02 y 03: registro, verificación del email, entrada y salida. Cuatro comprobaciones en 0, 35 tests y 100 % de cobertura de PHP. Diego confirmó que todo funciona, también desde su móvil. Revisión en `.workflow/review/sprint-1.md`.
- **Siguiente paso:** VERIFY del Sprint 1.

## Pendiente para una vuelta a BUILD del Sprint 1

Diego lo quiere en otra vuelta:

- Recortar `config/`, que en gran parte es copia de la plantilla de Laravel, sin perder `serializable_classes` de `cache.php`.
- Si Mailpit no responde, el registro da un 500 y la cuenta queda creada.
- Explicar en `docs/PROJECT.md` cómo generar `APP_KEY` y que hay que reconstruir la imagen (`docker compose build app`).

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`. Los ADR explican cada decisión.
- PHP, Composer y Node se ejecutan siempre en el contenedor `app`.
- Un hábito archivado es de solo lectura, no se marcan días anteriores a su creación y archivar pone a cero la racha actual.
- Cualquier herramienta no aprobada en `docs/PROJECT.md` necesita el visto bueno de Diego.
- El repositorio es público y los commits usan el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario; hay una copia en `~/habit-tracker-backups/`.
- Fortify solo tiene activos el registro y la verificación. Socialite llega en el ticket 23, y antes Diego crea las credenciales de Google.
- La aplicación ve todos los dispositivos como `172.18.0.1`. La pantalla de entrada tiene un p95 de 491 ms; si una supera 800 ms, Diego decide si se mueve el repositorio.

## Bloqueos

Ninguno.
