# Estado del proyecto

- **Fase:** VERIFY del Sprint 1 cerrado el 2026-12-26. Resultado: PASA (`docs/verify/sprint-1.md`).
- **Hecho:** tickets 01, 02 y 03: registro, verificación del email, entrada y salida. Diego confirmó la prueba en su móvil.
- **Siguiente paso:** antes del Sprint 2, Diego quiere una vuelta a BUILD del Sprint 1: `fase.ps1 build -Sprint 1`. Sin `build` se propondría REVIEW. Después, VERIFY otra vez.

## Pendiente para esa vuelta a BUILD

Los tickets 01 a 03 están resueltos; solo queda esto:

1. Recortar `config/`, en gran parte copia de la plantilla de Laravel, sin perder `serializable_classes` de `cache.php`.
2. Si Mailpit no responde, el registro da un 500 y la cuenta queda creada.
3. Explicar en `docs/PROJECT.md` cómo generar `APP_KEY` y que hay que reconstruir la imagen (`docker compose build app`).
4. Añadir tests de la negativa de `migrate:fresh` y de que `forms.js` rellena la zona horaria.

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`. Los ADR explican cada decisión.
- PHP, Composer y Node se ejecutan siempre en el contenedor `app`.
- Un hábito archivado es de solo lectura, no se marcan días anteriores a su creación y archivar pone a cero la racha actual.
- Cualquier herramienta no aprobada en `docs/PROJECT.md` necesita el visto bueno de Diego.
- El repositorio es público y los commits usan el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario; hay una copia en `~/habit-tracker-backups/`.
- Fortify solo tiene activos el registro y la verificación. Socialite llega en el ticket 23; antes Diego crea las credenciales de Google.
- La aplicación ve todos los dispositivos como `172.18.0.1`. La pantalla de entrada tiene un p95 de 633 ms; si una supera 800 ms, Diego decide si se mueve el repositorio.

## Bloqueos

Ninguno.
