# Quitar la meta anual mayor que 12 al pasar a mensual

Un hábito mensual se cumple como máximo 12 veces al año. Al pasar de semanal a mensual se quitan las metas semanal y mensual, y también la anual si es mayor que 12. El aviso que ya se muestra antes de confirmar lo explica. Lo ha decidido Diego.

## Opciones consideradas

- **Obligar a escribir una meta nueva (`arquitecto`):** nunca deja una meta imposible, pero añade un campo al aviso y bloquea el cambio.
- **Conservarla y avisar (`esceptico`):** no pierde el dato, pero deja a la vista una meta que no se puede alcanzar.

## Consecuencias

- Las metas se quitan al confirmar, aunque la frecuencia nueva empiece mañana, porque ninguna tarea se ejecuta a medianoche.
- Los hábitos mensuales solo admiten metas anuales de 1 a 12.
