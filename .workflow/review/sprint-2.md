# Revisión del Sprint 2

Rango revisado: `fase-verify.2..HEAD` (tickets 04 a 08). Se pasaron `deslop`, que no cambió nada, `thermo-nuclear-code-quality-review` sobre los tickets y `/code-review high` sobre `fase-verify.2..160b660`. Las correcciones de esta última revisión están en `b1e797f` y no se han vuelto a revisar; las cuatro comprobaciones pasan sobre ese commit. Las reglas de denegación impiden revisar `.env.example`: Diego confirmó que las dos variables nuevas están vacías.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Important | `public/css/app.css` | En modo de colores forzados, un hábito sin marcar enseñaba el signo y parecía marcado. | Corregido: el dibujo se oculta con `visibility`. |
| Important | `public/css/app.css` | El aviso de error, fijo abajo, podía tapar el botón del último hábito. | Corregido: ahora va dentro del flujo. Comprobado a 390 px con 12 hábitos. |
| Bloqueante de calidad | `app/Domain/Streaks.php` | Las rachas y los datos de ejemplo recorrían los días por su cuenta. | Corregido con `Timeline::dueDates`. |
| Bloqueante de calidad | `app/Http/Controllers/CompletionController.php` | La regla de marcar se comprobaba fuera de la transacción que bloquea el hábito. | Corregido: `Habit` bloquea, comprueba y escribe. |
| Bloqueante de calidad | `app/Http/Controllers/CompletionController.php` | La fecha marcada se usaba como "hoy" al calcular la racha. | Corregido. |
| Importante de calidad | `database/seeders/DatabaseSeeder.php` | Calculaba "hoy" y los días que tocaban por su cuenta. | Corregido: usa `User::today()`, `Timeline` y `User::addHabit()`. |
| Importante de calidad | `public/js/completion.js` | El protocolo HTTP estaba repartido en dos módulos, y un fallo al pintar la racha deshacía una marca ya guardada. | Corregido: todo está en `request.js`. |
| Importante de calidad | `app/Domain/Frequency.php` | Admitía una frecuencia sin días, que respondía que no tocaba nunca. | Corregido: los días son obligatorios hasta el ticket 13. |
| Importante de calidad | `docs/PROJECT.md` | Faltaba el título de la sección de comprobaciones. | Corregido. |
| Nit | `docs/PROJECT.md` | Al actualizar una copia, `db-backup` no existe hasta recrear el contenedor. | Corregido en las instrucciones. |
| Nit | `scripts/perf.js` | El mensaje de entrada fallida no servía si había cambiado la contraseña. | Corregido. |
| Nit | `resources/views/today.blade.php:54` | `maxlength` cuenta los emojis como dos caracteres, así que caben menos de 100. | Pendiente, sin urgencia. |
| Menor | `tsconfig.json` | `tsc` no revisa `scripts/perf.js` ni `tests/js`. | Pendiente desde el sprint 1: incluirlos pide `@types/node`, que tiene que aprobar Diego. |
| Menor | `app/Http/Controllers/TodayController.php` | La agrupación de marcas encajaría mejor en `Completion`. | Sin cambios. |

Important abiertos: 0
