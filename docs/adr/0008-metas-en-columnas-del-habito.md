# Metas en tres columnas del hábito

Las metas semanal, mensual y anual se guardan en tres columnas de la tabla de hábitos, vacías cuando no hay meta. La lista de periodos es cerrada y no se pide historial de metas, así que las columnas garantizan por sí solas una meta por periodo.

## Opciones consideradas

- **Tabla de metas con una fila por periodo (`esceptico` y `pragmatico`, que la retiraron en el debate):** admite periodos nuevos sin cambiar el esquema, pero añade una tabla, una clave única y una consulta para guardar tres números.

## Consecuencias

- Las metas se leen con el hábito, sin consultas añadidas.
- Guardar el historial de metas exigiría una tabla nueva.
