# Aplicación solo en local y Google limitado a localhost

El MVP corre en Docker en el ordenador de Diego y se abre desde el móvil por la wifi de casa, para terminarlo antes y comprobar si se usa a diario. Google no admite una dirección IP como URL de retorno y exige HTTPS salvo en `localhost`, así que la entrada con Google solo funciona en el ordenador. En el móvil se entra con email y contraseña.

## Opciones consideradas

- **Publicar la aplicación en un servidor:** resuelve el acceso desde cualquier sitio, pero añade al MVP un dominio, HTTPS, correo real y copias de seguridad. Es la primera mejora prevista después del MVP.
- **Dominio con HTTPS apuntando al ordenador:** permitiría usar Google desde el móvil, pero complica el entorno solo para esa función.

## Consecuencias

- El botón de Google se oculta cuando la aplicación no se abre desde `localhost`.
- Quien se registró con Google crea una contraseña con "Forgot password" para entrar desde el móvil. El correo se lee en Mailpit, desde el ordenador.
- El tráfico entre el móvil y el ordenador va por HTTP sin cifrar.
