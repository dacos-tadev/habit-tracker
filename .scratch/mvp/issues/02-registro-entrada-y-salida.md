# 02: Registrarse, entrar y salir

**What to build:** Diego crea su cuenta con email y contraseña, entra desde el ordenador y desde el móvil, ve Today vacía y puede salir. La zona horaria se detecta sola. Se establece también el diseño base, con las variables de color claras y oscuras.

**Blocked by:** 01 (Laravel en Docker con las cuatro comprobaciones)

**Status:** resolved

**Sprint:** 1

**Historias de `docs/SPEC.md`:** 1, 2, 5, 6, 7, 8, 66, 67

- [x] El registro guarda la zona horaria del navegador y acepta nombres antiguos, como `Asia/Calcutta`. Si falta o no es válida, muestra un mensaje y no crea la cuenta.
- [x] El email se guarda en minúsculas. No se puede registrar dos veces, y dos emails que solo difieren en un acento son distintos.
- [x] Tras 5 fallos en un minuto, el siguiente intento se rechaza aunque la contraseña sea correcta. Pasado el minuto, funciona.
- [x] La cookie de sesión es `HttpOnly` y `SameSite=Lax`, no lleva `Secure` y dura 30 días. Se comprueba por `localhost` y por la IP de la wifi.
- [x] Sin sesión, Today lleva a la entrada. Al salir, la sesión deja de valer.
- [x] El doble factor, las passkeys y la edición del perfil de Fortify están desactivados, y sus rutas responden 404.
- [x] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.

## Comments

**2026-12-26.** Resultados:

- Fortify 1.45.0 instalado; arrastra `laravel/passkeys`, cuyas rutas quedan sin registrar. Solo está activo el registro; recuperar y cambiar la contraseña se activan en los tickets 21 y 22.
- La duración de la sesión está fija en `config/session.php` (30 días) y ya no depende de `SESSION_LIFETIME`.
- La cookie se comprobó por `localhost` y por `192.168.0.18`: `HttpOnly`, `SameSite=Lax`, 30 días y sin `Secure`. Un POST sin token CSRF responde 419 por las dos direcciones.
- La pantalla de entrada responde con una mediana de 381 ms y un p95 de 491 ms.
- Antes de migrar se copió la base a `~/habit-tracker-backups/antes-ticket-02.sql`, fuera del repositorio.
- La cabecera `Cache-Control: no-cache` de CSS y JavaScript necesita `mod_headers`, así que hay que reconstruir la imagen (`docker compose build app`) en otro ordenador o copia antigua.
- Las pantallas se revisaron en Edge sin ventana a 500 px de ancho, en claro y oscuro, con los contrastes calculados. La prueba en el móvil y el recorrido con teclado quedan para VERIFY.

**2026-12-26.** Diego confirma que se registra en el ordenador, verifica el email desde Mailpit y entra y sale desde su móvil por la wifi.

**2026-12-26.** Vuelta a BUILD: hay un test de que `forms.js` rellena la zona horaria del navegador (`tests/js/forms.test.js`) y otro de la negativa de `migrate:fresh` contra la base real (`DatabaseIsolationTest`, del ticket 01).
