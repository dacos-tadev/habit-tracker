# 35: Carpeta propia para las vistas compiladas

**What to build:** Cada usuario compila las vistas en su propia carpeta, para que compilarlas como `root` no deje la aplicación en error 500.

**Blocked by:** None

**Status:** resolved

**Sprint:** 4

**Origen:** P2 4 de `docs/REVIEW.md`.

- [x] `config/view.php` añade a `VIEW_COMPILED_PATH` una subcarpeta por usuario.
- [x] Tras `php artisan view:cache` como `root` y una plantilla más reciente, la página de entrada responde 200.
- [x] `php artisan view:clear` no borra lo demás que haya en `/tmp`.
- [x] Today se vuelve a medir después del cambio.

## Comments

**2026-12-28.** La revisión proponía una carpeta propiedad de `www-data` creada en el `Dockerfile`. Se probó y la página seguía en 500: si la plantilla es más reciente pero compila igual, Laravel cambia la fecha del fichero compilado con `touch()`, y eso solo puede hacerlo su dueño. Con una subcarpeta por usuario no hay ficheros ajenos, y no hace falta reconstruir la imagen.
