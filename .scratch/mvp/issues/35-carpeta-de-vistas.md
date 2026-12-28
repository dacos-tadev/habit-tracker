# 35: Carpeta propia para las vistas compiladas

**What to build:** Las vistas compiladas dejan `/tmp` y van a una carpeta de `www-data`, para que compilarlas como `root` no deje la aplicación en error 500.

**Blocked by:** None

**Status:** ready-for-agent

**Sprint:** 4

**Origen:** P2 4 de `docs/REVIEW.md`.

- [ ] La imagen crea la carpeta, propiedad de `www-data`, y `VIEW_COMPILED_PATH` apunta a ella.
- [ ] Tras `php artisan view:cache` como `root` y una plantilla más reciente, la página de entrada responde 200.
- [ ] Today se vuelve a medir después del cambio.
