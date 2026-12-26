# 21: Recuperar la contraseña olvidada

**What to build:** Con "Forgot password", Diego recibe un correo en Mailpit y elige una contraseña nueva, también si la pidió desde el móvil.

**Blocked by:** 03 (Verificar el email)

**Status:** ready-for-agent

**Sprint:** 7

**Historias de `docs/SPEC.md`:** 9, 10

- [ ] El enlace empieza siempre por `APP_URL`, también con una cabecera Host falsa.
- [ ] El enlace caduca y solo sirve una vez. Una segunda petición inmediata no envía otro correo.
- [ ] La respuesta no revela si un email tiene cuenta.
- [ ] Con la sesión iniciada, el enlace lleva a una pantalla que pide salir y volver a abrirlo. El recorrido completo se prueba en la aplicación real por `localhost`.
- [ ] Una cuenta sin contraseña puede crear una por este camino.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
