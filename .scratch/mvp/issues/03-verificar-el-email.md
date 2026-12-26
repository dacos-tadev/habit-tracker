# 03: Verificar el email

**What to build:** Quien se registra recibe un correo en Mailpit y no puede usar la aplicación hasta abrir el enlace. Puede pedir otro correo.

**Blocked by:** 02 (Registrarse, entrar y salir)

**Status:** resolved

**Sprint:** 1

**Historias de `docs/SPEC.md`:** 3, 4

- [x] Un usuario sin verificar que abre Today ve la pantalla que le pide verificar el email.
- [x] El enlace del correo verifica la cuenta y lleva a Today. Un enlace manipulado o caducado se rechaza con una explicación.
- [x] El enlace empieza siempre por `APP_URL`, también si el registro llegó por la IP de la wifi o con una cabecera Host falsa.
- [x] Un registro hecho en el móvil se puede verificar en el ordenador, entrando allí si hace falta.
- [x] Se puede pedir otro correo, con un límite de envíos.
- [x] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.

## Comments

**2026-12-26.** Resultados:

- El enlace se firma con `APP_URL` sobre una copia del generador de URL, así que las páginas que ve el móvil conservan su origen.
- Con `Host: evil.example` en el registro, el correo recibido en Mailpit lleva un enlace que empieza por `http://localhost:8000`. Se probó contra un servidor temporal dentro de `app` que usaba la base de tests.
- El enlace caduca a los 60 minutos. Se pueden pedir 6 correos por minuto.
- Las pantallas se revisaron en Edge sin ventana a 500 px; el recorrido con teclado y la prueba en el móvil quedan para VERIFY.
- El comando de tests tarda 29 segundos con MySQL arrancado.
