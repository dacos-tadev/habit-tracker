# Estado del proyecto

- **Fase:** BUILD, Sprint 1. Ticket 01 terminado el 2026-12-26; faltan el 02 y el 03.
- **Hecho:** plan completo (`docs/SPEC.md`, `docs/SPRINTS.md`, 23 tickets y ADR 0001 a 0013). Laravel 13 funciona en Docker con las cuatro comprobaciones en 0, los tests aislados en su base y el comando de rendimiento. La página de inicio carga en el móvil de Diego.
- **Siguiente paso:** ticket 02, en una sesión abierta con `fase.ps1 build`. En la anterior no aparecieron las skills `impeccable`, `better-interface` y `emil-design-eng`, que exige `.claude/rules/ui.md`.

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`. Los ADR explican cada decisión; `docs/plan/` es solo el debate previo.
- PHP, Composer y Node se ejecutan siempre en el contenedor `app`.
- Un hábito archivado es de solo lectura, no se marcan días anteriores a su creación y archivar pone a cero la racha actual.
- Cualquier herramienta que no esté en `docs/PROJECT.md` necesita la aprobación de Diego antes de instalarse.
- El repositorio de GitHub es público. Los commits usan el email noreply, configurado solo en este proyecto.

## Avisos para BUILD

- La IA no puede leer ni escribir `.env` ni `.env.example`: cualquier variable nueva la añade Diego.
- La base real ya tiene las tablas de sesiones y caché. La tabla de usuarios llega con una migración nueva en el ticket 02, sin `name`.
- Fortify se instala en el ticket 02 y Socialite en el 23.
- MySQL crea la base y el usuario de los tests solo la primera vez, con la contraseña que tenga `.env` en ese momento.
- Si Docker responde `permission denied`, queda abierta una sesión antigua de tmux: hay que cerrarla y abrir otra.
- La aplicación ve todos los dispositivos como `172.18.0.1`. La velocidad en `/mnt/c` cumple: p95 de 347 ms en la página de inicio. Si una pantalla pasa de 800 ms, Diego decide si se mueve el repositorio.
- Diego tiene que crear las credenciales de Google antes del ticket 23.

## Bloqueos

Ninguno.
