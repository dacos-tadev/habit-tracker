# Una frecuencia mensual es la que no tiene días

Cada frecuencia guarda los días de la semana en un solo número, con un bit por día. Si está vacío, la frecuencia es mensual. Una restricción de la base de datos solo admite de 1 a 127, de modo que no puede existir un hábito semanal sin días ni uno mensual con ellos.

## Opciones consideradas

- **Columna de tipo junto a los días (`esceptico` y `pragmatico`, que la retiraron):** se lee mejor en la base de datos, pero permite combinaciones imposibles y obliga a vigilar que las dos columnas coincidan.

## Consecuencias

- El resto del código no trabaja con el valor vacío, sino con un objeto que responde si es mensual y si incluye un día.
