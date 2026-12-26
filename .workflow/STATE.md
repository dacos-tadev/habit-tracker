# Estado del proyecto

- **Fase:** PLAN terminada el 2026-12-26. Todavía no hay código de la aplicación ni dependencias instaladas.
- **Hecho:** `docs/SPEC.md`, siete sprints en `docs/SPRINTS.md`, 23 tickets en `.scratch/mvp/issues/`, ADR 0007 a 0013, `CLAUDE.md`, `Dockerfile` y `compose.yaml`. Diego ha aprobado el plan. La imagen se construye y los tres servicios arrancan.
- **Siguiente paso:** abrir BUILD con el Sprint 1 y empezar por el ticket 01, que instala Laravel y deja funcionando los cuatro comandos de comprobación.

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`. Los ADR explican cada decisión; `docs/plan/` es solo el debate previo.
- PHP, Composer y Node se ejecutan siempre en el contenedor `app`.
- Un hábito archivado es de solo lectura, no se marcan días anteriores a su creación y archivar pone a cero la racha actual.
- Cualquier herramienta que no esté en `docs/PROJECT.md` necesita la aprobación de Diego antes de instalarse.
- El repositorio de GitHub es público. Los commits usan el email noreply, configurado solo en este proyecto.

## Avisos para BUILD

- Los cuatro comandos de comprobación fallan hasta que el ticket 01 cree `composer.json`, `package.json` y `.env`.
- MySQL crea la base y el usuario de los tests solo la primera vez, con la contraseña que tenga `.env` en ese momento.
- Si Docker responde `permission denied`, queda abierta una sesión antigua de tmux: hay que cerrarla y abrir otra.
- El acceso desde el móvil y la velocidad en `/mnt/c` están sin probar. Si una pantalla pasa de 800 ms, Diego decide si se mueve el repositorio.
- Diego tiene que crear las credenciales de Google antes del ticket 23.

## Bloqueos

Ninguno.
