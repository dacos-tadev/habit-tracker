# Habit Tracker

Aplicación web personal para seguir hábitos: Laravel 13, Blade, MySQL y JavaScript sin compilar. Corre solo en local con Docker y se abre desde el móvil por la wifi de casa. La interfaz está en inglés; la documentación, en español.

## Documentos

- `docs/PROJECT.md`: alcance, OutOfScope y herramientas aprobadas. Si algo se contradice, manda este.
- `docs/SPEC.md`: reglas detalladas, contratos y decisiones de prueba. Léelo antes de programar un ticket.
- `docs/SPRINTS.md`: sprints con sus líneas `aceptacion:` y `perf:`.
- `docs/adr/`: decisiones y alternativas descartadas. `docs/plan/` es solo el debate previo; valen los ADR.
- `GLOSSARY.md`: usa estos términos en el código, los tests y los tickets.

## Comandos

PHP, Composer y Node se ejecutan siempre en el contenedor `app`, nunca en el ordenador.

- Arrancar: `docker compose up -d`. Aplicación en `http://localhost:8000` y correos en `http://localhost:8025`.
- Comprobar: `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`. Las cuatro deben pasar antes de cerrar un ticket.
- Consola de Laravel: `docker compose exec app php artisan ...`

## Reglas del dominio

- Las fechas del dominio no llevan hora. "Hoy" se calcula en un único sitio, con la zona horaria de la cuenta.
- Las rachas y las metas se calculan en clases puras que reciben el día de hoy. No se guardan ni se calculan en SQL o en JavaScript.
- Today, el calendario, la validación al marcar y las rachas usan la misma definición de si un hábito toca.
- Cambiar la frecuencia, archivar y recuperar vale desde hoy, o desde mañana si hoy está marcado.
- Toda consulta de hábitos parte del usuario conectado. Un hábito ajeno responde 404.

## Trampas

- **Datos reales:** la base de desarrollo es la que Diego usa a diario. Nada de `migrate:fresh`, `db:wipe` ni `docker compose down -v`. Las migraciones solo añaden, y antes se hace una copia.
- **Tests:** usan la base `habit_tracker_test` con su propio usuario. No ejecutes `config:cache`: Laravel ignoraría la configuración de los tests.
- **CSRF:** toda petición `fetch` pasa por el módulo común que añade el token. Sin él funciona en `localhost` y falla solo en el móvil.
- **Host:** `trustHosts()` no protege con `APP_ENV=local`. Los enlaces de los correos se construyen desde `APP_URL`.
- **Sin HTTPS en el móvil:** no hay cookies `Secure`, `crypto.randomUUID` ni service workers.
- **Dependencias:** solo las aprobadas en `docs/PROJECT.md`. Cualquier otra la aprueba Diego antes.

## Interfaz

Cada pantalla cumple `.claude/rules/ui.md` en su propio ticket, incluidos los estados de carga, vacío y error. Esa regla no se carga sola al editar ficheros `.js`: léela.

## Agent skills

### Issue tracker

Spec in `docs/SPEC.md` and tickets as local markdown in `.scratch/mvp/issues/`, never on GitHub. See `docs/agents/issue-tracker.md`.

### Domain docs

Single-context: `GLOSSARY.md` and `docs/adr/`. See `docs/agents/domain.md`.
