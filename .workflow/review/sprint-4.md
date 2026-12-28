# Revisión del Sprint 4

Rango revisado: `fase-review..HEAD` (tickets 31, 32, 33, 13, 14, 34 y 35). Se pasaron `deslop`, que solo corrigió dos comentarios, `thermo-nuclear-code-quality-review` y `/code-review high` sobre `fase-review..dbb0249`. Las correcciones de esta última revisión están en `62ca7dc` y no se han vuelto a revisar; `lint`, `typecheck` y `test` pasan sobre ese commit.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Important | `app/Models/Habit.php:59` | En un mensual con la marca del mes de hace más de 7 días, el calendario ofrecía días que nunca se podrían marcar y pedía desmarcar uno que ya no se puede. | Corregido: esos días no son botones y el mensaje no pide desmarcar. |
| Nit | `public/css/habits.css` | En «New habit», el aviso de días se montaba sobre las casillas. | Corregido. |
| Nit | `resources/views/habit.blade.php` | La nota «Only one day a month.» miraba la frecuencia de mañana. | Corregido: mira la de hoy. |
| Nit | `resources/views/today.blade.php` | Tras un alta rechazada, lo elegido podía quedar escondido en «More options». | Corregido. |
| Nit | `resources/views/habit.blade.php` | En un mensual, el signo de hoy no cambia al corregir otro día hasta recargar. | Pendiente. |
| Nit | `public/js/completion.js` | Si el servidor atiende dos correcciones al revés de como se enviaron, la racha queda antigua hasta recargar. | Pendiente. |
| Nit | `config/view.php` | `view:clear` desde la consola, como `root`, ya no vacía las vistas de Apache. | Anotado en `STATE.md`: se usa `-u www-data`. |
| Error | `app/Http/Controllers/HabitController.php` | Un `loaded` enviado como lista dejaba el aviso de cambio de tipo en 500. | Corregido: se valida como texto. |
| Estructura | `app/Domain/Timeline.php` | La regla de qué marca cumple un día o un mes estaba escrita en cuatro sitios. | Corregido por decisión de Diego: `Timeline::occasionOf()` y `typeOn()`. |
| Menor de calidad | `resources/views/today.blade.php` | Con el nombre y los días mal, dos campos pedían el foco. | Corregido. |
| Estructura | `app/Models/Habit.php` | Las escrituras devuelven `?string` con dos significados. | Aplazado por decisión de Diego, para antes del ticket 15. |
| Estructura | `public/js/today.js` | El formulario de edición se rellena en Blade y en JavaScript con las mismas reglas. | Aplazado por decisión de Diego, para antes del ticket 15. |
| Importante de calidad | `public/js/today.js` | La protección de medianoche no se activa si el navegador no conoce la zona horaria. | Pendiente, con el punto 11 aplazado de `docs/REVIEW.md`. |
| Importante de calidad | `app/Http/Controllers/HabitController.php` | Tipo y días admiten faltar, aunque la interfaz siempre los envía. | Sin cambios: exigirlos cambia el comportamiento. |
| Importante de calidad | `app/Http/Controllers/TodayController.php` | La tarjeta de Today es un array sin tipo. | Pendiente. |
| Menor de calidad | `resources/views/components/habit-edit.blade.php` | Repite a mano el componente de campo. | Pendiente, con la reforma del formulario. |
| Comportamiento | `app/Http/Controllers/TodayController.php` | Un mensual desmarcado y vuelto a tocar sin recargar conserva el día anterior. | Se queda así, por decisión de Diego. |

## Segundo ciclo de BUILD (ticket 36)

Rango revisado: `fase-verify.7..HEAD`, que es solo el commit `ce1c0fa`: `egulias/email-validator` pasa de 4.0.5 a 4.0.7 en `composer.lock`, sin código de la aplicación. `deslop` no encontró nada que limpiar, `thermo-nuclear-code-quality-review` lo aprobó sin hallazgos y `/code-review high` no encontró fallos. Ninguna de las tres revisiones leyó el código del paquete entre las dos versiones. Sobre ese commit, `lint`, `typecheck`, `test` y `audit` terminan con código 0.

Important abiertos: 0

## Tercer ciclo de BUILD (tickets 37 a 39)

Rango revisado: `fase-verify.8..17a272b`. `deslop` no encontró nada que limpiar. `thermo-nuclear-code-quality-review` lo aprobó sin bloqueos y propuso dejar escrito en `docs/PROJECT.md` por qué la segunda pasada de tests usa `phpunit` directamente; se hizo en `17a272b`. `/code-review high` no encontró fallos; esa revisión leyó el diff, pero no ejecutó comandos de comprobación ni medidas. Antes de ella, sobre el contenido de `17a272b`, `lint`, `typecheck`, `test` y `audit` terminaron con código 0.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Nit | `docs/PROJECT.md:177` | No constaba por qué la pasada sin PCOV no usa `artisan test`. | Corregido. |

Important abiertos: 0
