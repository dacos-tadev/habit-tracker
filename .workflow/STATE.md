# Estado del proyecto

- **Fase:** DEFINE terminada el 2026-12-26. Todavía no hay sprints, código ni dependencias instaladas.
- **Hecho:** `docs/PROJECT.md` (objetivo, MVP, OutOfScope, stack y comandos), seis ADR en `docs/adr/`, `GLOSSARY.md` y los comandos de comprobación. Diego ha confirmado el OutOfScope.
- **Siguiente paso:** abrir la fase PLAN y escribir `docs/SPRINTS.md`, con líneas `aceptacion:` y `perf:` en cada sprint, a partir del MVP de `docs/PROJECT.md`.

## Decisiones vivas

- Laravel 13 con Fortify y Socialite, sin kit de inicio. Pantallas en Blade, con CSS y JavaScript sin compilar.
- La aplicación corre solo en local con Docker. La entrada con Google solo funciona en `localhost`; en el móvil se usa contraseña.
- Las frecuencias se guardan con su historial, y las rachas y metas se calculan al consultarlas.
- Cada marca guarda la fecha local del usuario, sin hora.
- Cualquier herramienta que no esté en `docs/PROJECT.md` necesita la aprobación de Diego antes de instalarse.
- El repositorio de GitHub es público. Los commits usan el email noreply de GitHub, configurado solo en este proyecto.

## Avisos para BUILD

- El primer sprint debe crear los contenedores, `composer.json` y `package.json` con los scripts `lint`, `typecheck`, `test` y `audit`. Hasta entonces las comprobaciones fallan.
- La cobertura mínima del 80 % se exige también dentro de `npm run test`, y solo para PHP.
- Diego tiene que crear las credenciales de Google en Google Cloud y guardarlas en `.env`.

## Bloqueos

Ninguno.
