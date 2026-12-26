# Enlaces de los correos con origen fijo en localhost

Laravel construye los enlaces de los correos con la cabecera Host de la petición. Alguien en la wifi podría pedir la recuperación de la contraseña con un Host falso y recibir el token si Diego pulsa el enlace. Por eso los enlaces de verificación y de recuperación se construyen siempre a partir de `APP_URL`, que apunta a `localhost`. Es también el destino correcto cuando la petición viene del móvil, porque los correos solo se leen en el ordenador.

La protección habitual, `trustHosts()`, no sirve aquí: en Laravel 13 no actúa con `APP_ENV=local` y no avisa de ello.

La pantalla de recuperación es solo para invitados. Quien abra el enlace con la sesión iniciada verá una pantalla que le pide cerrarla y volver a abrir el enlace, en lugar de acabar en Today sin explicación. Esa misma pantalla atiende a quien pulsa "Change password" sin tener contraseña.

## Opciones consideradas

- **Lista de hosts permitidos con una versión propia de `TrustHosts` (`arquitecto` y `esceptico`, en momentos distintos del debate):** rechaza cualquier Host falso, pero deja el móvil fuera cada vez que cambia la IP del ordenador.
- **Enviar la recuperación a `127.0.0.1`, donde no llega la sesión de `localhost` (`arquitecto` y `pragmatico`):** evita la pantalla de aviso, pero deja al usuario en un segundo origen, con otra sesión y sin Google, y nadie lo ha probado.

## Consecuencias

- El origen se fija solo en los correos. Fijarlo en toda la aplicación rompería las páginas que se sirven al móvil.
- La firma del enlace de verificación incluye el origen, así que debe fijarse antes de firmar.
