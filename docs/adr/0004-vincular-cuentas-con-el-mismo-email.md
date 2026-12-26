# Vincular las cuentas que tienen el mismo email

Si alguien entra con Google y ya existe una cuenta con ese email, ambas se vinculan y son la misma cuenta, para que el usuario no acabe con sus hábitos repartidos en dos. La vinculación solo se hace si Google confirma que el email está verificado.

Si la cuenta local no había verificado su email, al vincularla se anula su contraseña y se cierran sus sesiones. Sin esta regla, un atacante podría registrar antes el email de otra persona y conservar el acceso cuando la víctima entrara con Google.

## Opciones consideradas

- **Rechazar la entrada y pedir la contraseña:** también es seguro, pero añade un paso y bloquea a quien no la recuerda.
- **Crear cuentas separadas:** obliga a permitir emails repetidos y divide el historial.

## Consecuencias

- La contraseña de una cuenta puede estar vacía, tanto en las creadas con Google como en las que la pierden al vincularse.
