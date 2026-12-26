# 01: Laravel en Docker con las cuatro comprobaciones

**What to build:** Al arrancar los contenedores, una página de Laravel responde en el ordenador y en el móvil. Lint, tipos, tests y auditoría se ejecutan con un comando cada uno, y los tests no pueden tocar la base de datos real. Queda preparado el comando que mide el rendimiento.

**Blocked by:** None (can start immediately)

**Status:** ready-for-agent

**Sprint:** 1

**Historias de `docs/SPEC.md`:** 69

- [ ] Con un `.env` creado a partir del ejemplo, `docker compose up -d` deja los tres servicios en marcha y la página de inicio responde 200 en `http://localhost:8000`.
- [ ] La misma página responde desde el móvil por la IP del ordenador. Se anota qué IP de cliente ve la aplicación.
- [ ] Los cuatro comandos de comprobación de `docs/PROJECT.md` terminan sin errores, con al menos un test de PHP y otro de JavaScript. Un error introducido a propósito hace fallar cada uno de los tres primeros.
- [ ] No quedan Vite, Tailwind ni sus dependencias en el proyecto.
- [ ] Los tests usan la base y el usuario propios de los tests aunque el contenedor defina otras variables `DB_*`. Ese usuario no puede leer la base real.
- [ ] Los comandos de Laravel que borran tablas fallan contra la base real.
- [ ] `/.env`, `/.git/config` y `/composer.json` no se pueden descargar por la IP de la wifi.
- [ ] La página de errores detallados está desactivada en el uso diario.
- [ ] El comando de rendimiento hace 20 peticiones separadas 3 segundos e imprime la mediana y el percentil 95. OPcache está activo y PCOV no actúa en las páginas servidas por Apache.
- [ ] Si la medida supera los 800 ms tras aplicar lo anterior, se para y se pregunta a Diego si se mueve el repositorio al disco de Linux.
