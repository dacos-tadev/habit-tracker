# 01: Laravel en Docker con las cuatro comprobaciones

**What to build:** Al arrancar los contenedores, una página de Laravel responde en el ordenador y en el móvil. Lint, tipos, tests y auditoría se ejecutan con un comando cada uno, y los tests no pueden tocar la base de datos real. Queda preparado el comando que mide el rendimiento.

**Blocked by:** None (can start immediately)

**Status:** resolved

**Sprint:** 1

**Historias de `docs/SPEC.md`:** 69

- [x] Con un `.env` creado a partir del ejemplo, `docker compose up -d` deja los tres servicios en marcha y la página de inicio responde 200 en `http://localhost:8000`.
- [x] La misma página responde desde el móvil por la IP del ordenador. Se anota qué IP de cliente ve la aplicación.
- [x] Los cuatro comandos de comprobación de `docs/PROJECT.md` terminan sin errores, con al menos un test de PHP y otro de JavaScript. Un error introducido a propósito hace fallar cada uno de los tres primeros.
- [x] No quedan Vite, Tailwind ni sus dependencias en el proyecto.
- [x] Los tests usan la base y el usuario propios de los tests aunque el contenedor defina otras variables `DB_*`. Ese usuario no puede leer la base real.
- [x] Los comandos de Laravel que borran tablas fallan contra la base real.
- [x] `/.env`, `/.git/config` y `/composer.json` no se pueden descargar por la IP de la wifi.
- [x] La página de errores detallados está desactivada en el uso diario.
- [x] El comando de rendimiento hace 20 peticiones separadas 3 segundos e imprime la mediana y el percentil 95. OPcache está activo y PCOV no actúa en las páginas servidas por Apache.
- [x] Si la medida supera los 800 ms tras aplicar lo anterior, se para y se pregunta a Diego si se mueve el repositorio al disco de Linux.

## Comments

**2026-12-26.** Resultados:

- El móvil de Diego (Android, Chrome) abre la página por `http://192.168.0.18:8000`. La aplicación lo ve como `172.18.0.1`, la puerta de enlace de Docker, igual que las peticiones de este ordenador. El límite de intentos de entrada no puede distinguir dispositivos por la IP, como ya preveía `docs/SPEC.md`.
- La página de inicio responde con una mediana de 284 ms y un p95 de 347 ms. No hace falta mover el repositorio.
- La negativa de `migrate:fresh` y `db:wipe` se probó con los comandos reales contra un MySQL temporal cuya base se llamaba `habit_tracker`, para no ejecutarlos sobre los datos de Diego. El test `DatabaseIsolationTest` cubre `db:wipe`.

**2026-12-26.** Vuelta a BUILD: `config/` queda en cinco ficheros. `cache.php`, `logging.php`, `mail.php` y `session.php` guardan solo lo que cambia respecto al framework, y `fortify.php` es propio. El resto era copia de la plantilla. `logging.php` se volvió a crear, reducido, en el arreglo del ticket 03. La sesión, el correo y la base de datos conservan los mismos valores.

**2026-12-26.** Vuelta a BUILD: `docs/PROJECT.md` explica cómo generar `APP_KEY` en la primera instalación y cuándo reconstruir la imagen.
