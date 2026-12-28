# Revisión del Sprint 3

Rango revisado: `fase-verify.4..HEAD` (tickets 26, 27, 28, 09, 10, 29, 11 y 12). Se pasaron `deslop`, cuyo único cambio (quitar un contador de consultas duplicado en `HabitTest`) se deshizo porque dejaba ese fichero con una aserción menos, `thermo-nuclear-code-quality-review` y `/code-review high` sobre `fase-verify.4..1e54779`. Las correcciones de esta última revisión están en `0d2b5ef` y no se han vuelto a revisar; las cuatro comprobaciones, `tests/scripts/db-restore.sh` y `tests/browser/long-name.sh` pasan sobre ese commit.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Important | `resources/views/components/habit-edit.blade.php` | Al guardar sin ningún día, el aviso quedaba fuera de la pantalla y parecía guardado. | Corregido: la primera casilla recibe el foco. Comprobado en navegador a 390 px. |
| Important | `app/Models/Habit.php` | Cambiar solo el nombre podía adelantar a hoy un cambio de días programado para mañana. | Corregido: si los días no cambian, las frecuencias no se tocan. |
| Anterior al sprint | `docker/mysql-bin/db-backup` | Restaurar una copia hecha en ese mismo segundo la sobrescribía. | Corregido: la segunda copia lleva un sufijo. |
| Nit | `resources/views/habits.blade.php` | La lista podía verse antigua al volver con «atrás», también tras cerrar la sesión. | Corregido: `public/js/habits.js` la recarga. |
| Nit | `tests/scripts/db-restore.sh` | Si MySQL no arranca, la prueba no termina. | Pendiente, sin urgencia. |
| Nit | `public/js/habit.js` | Al marcar y desmarcar un día, «Nothing marked yet» no vuelve hasta recargar. | Sin cambios. |
| Bloqueante de calidad | `app/Http/Controllers/HabitController.php` | El nombre y los días se guardaban por separado. | Corregido: `Habit::edit` guarda los dos en la misma transacción. |
| Bloqueante de calidad | `resources/views/components/habit-edit.blade.php` | Reescribía a mano el componente de campo. | Se corrigió y se deshizo: el componente de más subía Today unos 90 ms (649 frente a 555 ms). |
| Bloqueante de calidad | `app/Models/Habit.php` | Los bits de la frecuencia se comparan fuera de `Frequency`, y el ticket 13 usará `null`. | Aplazado al sprint 4 por decisión de Diego. |
| Bloqueante de calidad | `app/Domain/Timeline.php` | «Un hábito siempre tiene frecuencia» no está en los tipos. | Aplazado al sprint 4. |
| Bloqueante de calidad | `app/Http/Controllers/HabitController.php` | Cada acción busca por su cuenta el hábito del usuario. | Aplazado al sprint 4. |
| Importante de calidad | `app/Models/Habit.php` | `streaks()` solo reenviaba, y la consulta de un hábito estaba repetida. | Corregido: `Streaks::of` y `Completion::datesOf`. |
| Importante de calidad | `app/Domain/Calendar.php` | Devolvía días corregibles de otros meses y la vista los filtraba. | Corregido. |
| Menor de calidad | `public/css/app.css` | La hoja pasó de 329 a 633 líneas. | Dividida en `app.css`, `habits.css` y `habit.css`, por decisión de Diego. |
| Menor de calidad | `app/Domain/Calendar.php` | Interpreta el mes pedido; iconos, días de la semana y sumas de días están repetidos. | Sin cambios. |

## Rendimiento tras la revisión

Today dio un p95 de 1089 ms en la aplicación real, por encima del límite de 800. Parte era del equipo, porque marcar también se había triplicado, y parte de las vistas compiladas en `/mnt/c`. Por decisión de Diego, `compose.yaml` las lleva ahora a `/tmp`: Today 669 ms, pantalla del hábito 726 ms y marcar 485 ms. Este cambio tampoco ha pasado por la revisión de código.

## Segunda vuelta: ticket 30

Rango revisado: `fase-verify.5..HEAD`, que es el commit `7435753`. Actualiza `league/commonmark` de 2.11.5 a 2.12.0 en `composer.lock` y añade el ticket. `deslop` y `thermo-nuclear-code-quality-review` no encontraron nada que cambiar. `/code-review high` no encontró fallos de corrección ni de seguridad. Las cuatro comprobaciones terminan con código 0 sobre ese commit.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Nit | `.scratch/mvp/issues/30-aviso-de-seguridad-en-audit.md:9` | El ticket dice ser del Sprint 3, pero `docs/SPRINTS.md` no lo lista. | Pendiente: la IA no puede editar ese fichero y lo decide Diego. |

Important abiertos: 0
