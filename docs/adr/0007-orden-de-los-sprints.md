# Siete sprints, con el móvil primero y las cuentas completas al final

El MVP se construye en siete sprints: entrar desde el ordenador y el móvil; marcar cada día; corregir y elegir días; hábitos mensuales; gestión y archivo; metas, tema y ayuda; contraseñas y Google. Diego puede usar la aplicación a diario desde el final del segundo.

El primero se limita a entrar porque comprueba lo que podría invalidar el plan: que el móvil llega a la aplicación y que el código en `/mnt/c` responde a tiempo. Elegir días va en el tercero, junto a la corrección de días pasados. Hasta entonces todos los hábitos son diarios, y una racha rota por un día que no tocaba no se puede arreglar después.

## Opciones consideradas

- **Marcar hábitos ya en el primer sprint (`pragmatico`):** adelanta el uso diario, pero reúne entorno, cuentas y rachas, y retrasa la medida que puede obligar a mover el repositorio.
- **Ocho sprints, con las rachas separadas de las marcas (`esceptico`):** cada uno es más pequeño, pero el segundo entregaría marcas sin racha, que es lo que da sentido a la aplicación.
- **Elegir días junto a los hábitos mensuales (`arquitecto`):** agrupa todo lo relativo a la frecuencia, pero mantiene un sprint más las rachas rotas por días que no tocaban.

## Consecuencias

- Hasta el séptimo sprint no se puede recuperar una contraseña olvidada.
- Desde el segundo hay datos reales: las migraciones solo añaden, y se hace una copia antes de aplicarlas.
