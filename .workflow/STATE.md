# Estado del proyecto

- **Fase:** BUILD, Sprint 1. Los tickets 01, 02 y 03 quedaron terminados el 2026-12-26.
- **Hecho:** plan completo (`docs/SPEC.md`, `docs/SPRINTS.md`, 23 tickets y ADR 0001 a 0013). Registro, verificación del email, entrada y salida con Fortify. Las cuatro comprobaciones terminan en 0, con un 100 % de cobertura de PHP.
- **Siguiente paso:** verificar el Sprint 1 y cerrarlo con `/cierre`, donde se hace la revisión del código. El 2026-12-26 Diego confirmó que se registra, verifica el email y que entra y sale desde su móvil por la wifi.

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`. Los ADR explican cada decisión; `docs/plan/` es solo el debate previo.
- PHP, Composer y Node se ejecutan siempre en el contenedor `app`.
- Un hábito archivado es de solo lectura, no se marcan días anteriores a su creación y archivar pone a cero la racha actual.
- Cualquier herramienta que no esté en `docs/PROJECT.md` necesita la aprobación de Diego antes de instalarse.
- El repositorio de GitHub es público. Los commits usan el email noreply, configurado solo en este proyecto.

## Avisos para BUILD

- La IA no puede leer ni escribir `.env` ni `.env.example`: cualquier variable nueva la añade Diego.
- La base real tiene las tablas de sesiones, caché y usuarios. La copia previa a la tabla de usuarios está en `~/habit-tracker-backups/`.
- Fortify está instalado y solo tiene activos el registro y la verificación del email. Socialite llega en el ticket 23.
- MySQL crea la base y el usuario de los tests solo la primera vez, con la contraseña que tenga `.env` en ese momento.
- Si Docker responde `permission denied`, queda abierta una sesión antigua de tmux: hay que cerrarla y abrir otra.
- La aplicación ve todos los dispositivos como `172.18.0.1`. La velocidad en `/mnt/c` cumple: p95 de 491 ms en la pantalla de entrada. Si una pantalla pasa de 800 ms, Diego decide si se mueve el repositorio.
- Diego tiene que crear las credenciales de Google antes del ticket 23.

## Bloqueos

Ninguno.
