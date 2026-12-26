# 23: Entrar con Google y vincular la cuenta

**What to build:** En el ordenador, Diego entra con Google. Si ya tenía una cuenta con ese email, sigue siendo la misma. Antes de empezar, Diego tiene que crear las credenciales en Google Cloud y guardarlas en `.env`.

**Blocked by:** 21 (Recuperar la contraseña olvidada)

**Status:** ready-for-agent

**Sprint:** 7

**Historias de `docs/SPEC.md`:** 12, 13, 14, 15, 17

- [ ] El botón solo aparece en `localhost`. Por la IP de la wifi, las rutas de Google responden 404.
- [ ] Si Google no confirma el email, no se crea ni se vincula nada.
- [ ] Una cuenta local verificada se vincula y conserva su contraseña y sus hábitos.
- [ ] Si la cuenta local no estaba verificada, pierde la contraseña y se cierran todas sus sesiones. Una petición posterior con la cookie de sesión antigua, o con la de recuerdo, acaba en la entrada.
- [ ] Si la cuenta ya está vinculada a otro usuario de Google, la entrada se rechaza con un mensaje.
- [ ] Una cuenta creada con Google guarda la zona horaria del navegador. Si falta, se muestra un mensaje y no se crea.
- [ ] Una cuenta creada con Google puede crear una contraseña con "Forgot password" y entrar desde el móvil.
- [ ] Cancelar en la pantalla de Google vuelve a la entrada con un mensaje.
- [ ] Diego comprueba una entrada real con su cuenta de Google.
