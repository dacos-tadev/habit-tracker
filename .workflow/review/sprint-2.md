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

## Segunda vuelta: ticket 24

Rango revisado: `fase-verify.3..HEAD`, el arreglo del fallo que encontró VERIFY. Se pasaron `deslop`, que no cambió nada, `thermo-nuclear-code-quality-review`, sin bloqueantes, y `/code-review high` sobre `fase-verify.3..1ce17ce`, sin fallos de corrección. Las dos correcciones de esta última revisión son posteriores a ese commit y no se han vuelto a revisar; la comprobación de navegador pasa con ellas.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Menor de calidad | `public/css/app.css` | `min-width: 0` ya no hacía nada junto a `overflow-wrap: anywhere`. | Quitado. |
| Menor de calidad | `tests/browser/long-name.sh` | La comprobación arrancaba Laravel con acceso a la base real. | Corregido: se anula el servidor de la base de datos. |
| Nit | `tests/browser/long-name.sh` | Anular solo `DB_HOST` no bastaba si `.env` definía `DB_URL`. | Corregido: también se vacía `DB_URL`. |
| Nit | `tests/browser/long-name.sh` | Ejecutado desde otra carpeta, dejaba el HTML generado sin ignorar. | Corregido: el script va a la raíz del proyecto. |
| Nit | `tests/browser/long-name.sh` | `agent-browser` no está entre las herramientas aprobadas de `docs/PROJECT.md`. | Aprobado por Diego y anotado en `docs/PROJECT.md` (ticket 25). |
| Menor | `tests/browser/long-name.php` | Repite los datos que pasa `TodayController` y `npm run test` no lo ejecuta. | Sin cambios. |
| Menor | `resources/views/today.blade.php` | Con la letra al doble de tamaño y 320 px, la página mide 463 px. No lo causa este ticket. | Investigado y corregido en el ticket 25. |

## Tercera vuelta: ticket 25

Rango revisado: `sprint-2.2..HEAD`, Today con la letra grande en una pantalla estrecha. Se pasaron `deslop`, que no cambió nada, `thermo-nuclear-code-quality-review`, sin bloqueantes, y `/code-review high` sobre `sprint-2.2..4025340`, sin hallazgos Important. La aserción añadida después a la comprobación de navegador no se ha vuelto a revisar; falla si el texto pide 14rem y pasa con los 8rem actuales.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Menor de calidad | `tests/browser/long-name.sh` | Los casos dependían del orden, porque el nombre corto sustituía al largo. | Corregido: cada caso pone su nombre. |
| Menor de calidad | `public/css/app.css` | `justify-content: space-between` ya no hacía nada en la tarjeta. | Quitado. |
| Menor de calidad | `public/css/app.css` | Los dos botones redondos repetían reglas, y solo uno impedía encogerse. | Corregido: comparten una regla. |
| Nit | `tests/browser/long-name.sh` | La comprobación no fallaba si la barra o la tarjeta se partían a tamaño normal. | Corregido: lo comprueba con la letra de 16 px. |
| Nit | `public/css/app.css` | Con la letra grande, el botón de marcar baja y queda a la izquierda. | Pendiente de que decida Diego. |
| Nit | `tests/browser/long-name.sh` | El nombre `long-name` ya no describe todo lo que comprueba. | Sin cambios. |

Important abiertos: 0
