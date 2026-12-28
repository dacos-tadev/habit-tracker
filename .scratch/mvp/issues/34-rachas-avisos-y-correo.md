# 34: Rachas en orden, avisos de la página y dónde está el correo

**What to build:** Tres arreglos pequeños: la racha del calendario no retrocede con una respuesta antigua, los campos vacíos los explica la página y no el navegador, y la pantalla de verificación dice dónde está el correo en local.

**Blocked by:** None

**Status:** ready-for-agent

**Sprint:** 4

**Origen:** P2 3, 14 y 15 de `docs/REVIEW.md`.

- [ ] Si dos correcciones responden en desorden, se queda la racha de la última petición enviada.
- [ ] Ningún formulario muestra el aviso propio del navegador: un campo vacío, un correo mal escrito y una contraseña corta se explican en la página y en inglés.
- [ ] En el entorno local, la pantalla de verificación dice que el correo está en `http://localhost:8025` y que solo se abre desde el ordenador. Fuera de local no lo dice.
