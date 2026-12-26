# Marcar los hábitos por la fecha local del usuario

Un hábito se cumple en un día del calendario del usuario, no en un instante. Por eso cada marca guarda una fecha sin hora, y "hoy" se calcula en el servidor con la zona horaria guardada en la cuenta. Así, un hábito marcado cerca de medianoche cuenta en el día que el usuario ve en su reloj, aunque el servidor funcione en UTC.

## Opciones consideradas

- **Guardar el instante en UTC y convertirlo al consultarlo:** conserva la hora exacta, que la aplicación no usa, y obliga a convertir fechas en cada cálculo de rachas y metas.
- **Usar la fecha que envía el navegador:** no necesita guardar la zona horaria, pero el servidor no podría comprobar los límites de los 7 días y de las fechas futuras.

## Consecuencias

- La zona horaria se detecta al crear la cuenta y no se puede cambiar en el MVP. Si el usuario viaja, el día sigue cambiando a la medianoche de su zona original.
