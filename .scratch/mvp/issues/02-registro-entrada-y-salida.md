# 02: Registrarse, entrar y salir

**What to build:** Diego crea su cuenta con email y contraseña, entra desde el ordenador y desde el móvil, ve Today vacía y puede salir. La zona horaria se detecta sola. Se establece también el diseño base, con las variables de color claras y oscuras.

**Blocked by:** 01 (Laravel en Docker con las cuatro comprobaciones)

**Status:** ready-for-agent

**Sprint:** 1

**Historias de `docs/SPEC.md`:** 1, 2, 5, 6, 7, 8, 66, 67

- [ ] El registro guarda la zona horaria del navegador y acepta nombres antiguos, como `Asia/Calcutta`. Si falta o no es válida, muestra un mensaje y no crea la cuenta.
- [ ] El email se guarda en minúsculas. No se puede registrar dos veces, y dos emails que solo difieren en un acento son distintos.
- [ ] Tras 5 fallos en un minuto, el siguiente intento se rechaza aunque la contraseña sea correcta. Pasado el minuto, funciona.
- [ ] La cookie de sesión es `HttpOnly` y `SameSite=Lax`, no lleva `Secure` y dura 30 días. Se comprueba por `localhost` y por la IP de la wifi.
- [ ] Sin sesión, Today lleva a la entrada. Al salir, la sesión deja de valer.
- [ ] El doble factor, las passkeys y la edición del perfil de Fortify están desactivados, y sus rutas responden 404.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
