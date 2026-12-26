# 03: Verificar el email

**What to build:** Quien se registra recibe un correo en Mailpit y no puede usar la aplicación hasta abrir el enlace. Puede pedir otro correo.

**Blocked by:** 02 (Registrarse, entrar y salir)

**Status:** ready-for-agent

**Sprint:** 1

**Historias de `docs/SPEC.md`:** 3, 4

- [ ] Un usuario sin verificar que abre Today ve la pantalla que le pide verificar el email.
- [ ] El enlace del correo verifica la cuenta y lleva a Today. Un enlace manipulado o caducado se rechaza con una explicación.
- [ ] El enlace empieza siempre por `APP_URL`, también si el registro llegó por la IP de la wifi o con una cabecera Host falsa.
- [ ] Un registro hecho en el móvil se puede verificar en el ordenador, entrando allí si hace falta.
- [ ] Se puede pedir otro correo, con un límite de envíos.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
