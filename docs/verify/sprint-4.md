# Verificación del sprint 4

- **Commit verificado:** `6d80780043968d65565b0900f19152516a7b9046`
- **Fecha:** 2026-12-28
- **Ciclo:** primero de este sprint. No existe `docs/verify/sprint-4-nocturno.md`, así que se comprobaron todos los criterios desde cero.

## Resumen

Los ocho criterios del sprint 4 cumplen. El sprint **falla por el criterio común**: `audit` termina con código 1 por dos avisos de gravedad alta en `egulias/email-validator`. Los avisos se publicaron a las 15:39 UTC (16:39 hora local), durante esta verificación. La primera ejecución de `audit`, anterior a esa hora, terminó con código 0. No es un defecto introducido por el código del sprint.

## Cómo se ha probado

- Las cuatro comprobaciones, como las define el proyecto.
- Los tests existentes, leídos antes para comprobar que miden lo que dice cada criterio, y ejecutados por separado.
- Once casos límite y de error propios, en `docs/verify/Sprint4CasosTest.php`. No forman parte de la suite.
- La aplicación real en un servidor temporal (`verify-s4`, `127.0.0.1:8001`) contra `habit_tracker_test` con su usuario, con datos inventados, probada con `agent-browser` a 360 px de ancho. Antes de escribir datos se comprobó que usaba esa base. El servidor se paró al terminar y la suite posterior vació la base de tests.
- El rendimiento, contra la aplicación del puerto 8000 y antes de levantar el servidor temporal.

En las pruebas de navegador el veredicto sale de los valores que muestran las salidas, no de un código de salida.

## Criterio común: comprobaciones

> En todos los sprints, además, los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** lint 0, typecheck 0, test 0 y **audit 1**.

```
lint:      PASS ... 55 files
typecheck: [OK] No errors
test:      Tests: 233 passed (672 assertions) / Total: 100.0 % / node: pass 29, fail 0
audit:     Found 2 security vulnerability advisories affecting 1 package
           egulias/email-validator, high, PKSA-q5t3-8g8c-p7t9
             SMTP command injection through an unfolded CRLF in a quoted local part,
             a comment and a domain literal. Affected: >=1.2.17,<=4.0.5
           egulias/email-validator, high, PKSA-vkg8-98zx-4wms
             Quadratic CPU use in RFCValidation on long Unicode domain labels. Affected: <=4.0.5
```

`lint`, `typecheck` y `test` se repitieron al final, ya con los ficheros de esta verificación dentro de `docs/verify/`.

**Veredicto: FALLA.**

### Cómo reproducirlo

1. En la raíz del proyecto, con el commit verificado, ejecutar `docker compose run --rm app npm run audit`.
2. El comando muestra los dos avisos y termina con código 1.

Datos para el ticket: la versión instalada es la 4.0.5. `composer show egulias/email-validator --all` lista además la 4.0.6 y la 4.0.7. El paquete lo piden `laravel/framework` (`^4.0`) y `symfony/mailer`. El registro valida el email con la regla `email` (`app/Actions/Fortify/CreateNewUser.php`, línea 21), y la aplicación está abierta a la wifi. No se comprobó si alguno de los dos fallos se puede explotar desde aquí.

### Ticket propuesto para BUILD

**Aviso de seguridad en `egulias/email-validator`.** `audit` vuelve a terminar con código 0, las otras tres comprobaciones siguen pasando y el registro sigue aceptando un email válido y rechazando uno que no lo es. Según `STATE.md`, un aviso nuevo de `audit` detiene el sprint.

## Criterios del sprint 4

### 1. «More options» y «This month»

> "More options" abre el formulario completo, y un hábito mensual creado ahí aparece en "This month", debajo de los hábitos de hoy.

**Comandos:** `php artisan test tests/Feature/MonthlyHabitTest.php --filter='full_form|this_month_does_not|without_days_is_explained'`, los casos `test_c1` propios y `agent-browser`.

**Exit code:** 0 y 0.

```
Tests: 4 passed (9 assertions)
Tests: 2 passed (9 assertions)   (casos propios)
navegador: cerrado, el diálogo solo muestra Name y «More options»; al abrirlo con Enter
           aparecen Repeats y Days; con Monthly, los días quedan en display: none;
           el hábito nuevo sale en la región «This month», después de «Read»
```

Caso límite: con un solo hábito mensual, Today muestra «Nothing due today.» y debajo «This month». Caso de error: un nombre vacío, uno de 101 caracteres o un tipo `yearly` enviados a mano no crean nada. Capturas en `docs/verify/sprint-4-more-options.png` y `docs/verify/sprint-4-this-month.png`.

**Veredicto: CUMPLE.**

### 2. Hecho hasta fin de mes

> Un hábito mensual marcado sigue hecho hasta el último día del mes y aparece pendiente el día 1 del siguiente.

**Comandos:** `php artisan test tests/Feature/MonthlyHabitTest.php --filter='stays_done_until|counts_for_january'` y los casos `test_c2` propios.

**Exit code:** 0 y 0.

```
Tests: 2 passed (7 assertions)
Tests: 3 passed (15 assertions)   (casos propios)
```

Casos límite: el 29 de febrero de 2028 sigue hecho y el 1 de marzo está pendiente; lo mismo entre el 31 de diciembre y el 1 de enero; con la cuenta en `Pacific/Auckland`, el día 1 llega según su zona y no según UTC. Caso de error: marcar por adelantado el mes siguiente responde 422 y no guarda. El cambio de mes se comprobó moviendo el reloj de la aplicación en los tests, no en el servidor en vivo.

**Veredicto: CUMPLE.**

### 3. Dos marcas a la vez

> Dos marcas en días distintos del mismo mes, enviadas a la vez, dejan una sola guardada.

**Comandos:** `php artisan test --filter='only_one_mark_a_month|HabitLockTest'` y peticiones HTTP simultáneas contra el servidor temporal. `HabitLockTest` solo demuestra que una marca espera al bloqueo del hábito, así que la prueba que cuenta es la segunda.

**Exit code:** 0 y 0.

```
Tests: 2 passed (7 assertions)
ejemplo 422: { "message": "This month is already done on 21 December. Unmark that day first." }
2 a la vez {"estados=200,422 marcas=1":50}
8 a la vez {"estados=200,422,422,422,422,422,422,422 marcas=1":30}
```

En las 80 tandas quedó exactamente una marca. El hábito de prueba se adelantó antes al 1 de diciembre en la base de tests; una primera pasada sin eso no medía nada, porque los días anteriores a su creación no se pueden marcar. La prueba se ejecutó con `docker exec -i verify-s4 node --input-type=module`: entra con la cuenta de prueba, toma el token CSRF y, en cada tanda, hace

```js
const res = await Promise.all(batch.map((d) => send('PUT', d)));  // días distintos de diciembre
const done = await marked();   // celdas data-state="done" en /habits/{id}
for (const d of done) await send('DELETE', d);
```

**Veredicto: CUMPLE.**

### 4. Botón desactivado y con fecha

> Un hábito mensual cumplido hace más de 7 días muestra el botón hecho, desactivado y con la fecha.

**Comandos:** `php artisan test tests/Feature/MonthlyHabitTest.php --filter='more_than_7_days|month_is_locked'`, el caso `test_c4` propio y `agent-browser`.

**Exit code:** 0 y 0.

```
Tests: 3 passed (11 assertions)
Tests: 1 passed (4 assertions)   (caso propio)
navegador: Rent:3/3:true:disabled, «Done on 5 December», button "Done: Rent" [disabled]
```

Caso límite: con 7 días de antigüedad se puede desmarcar y con 8 el botón queda desactivado. Caso de error: desmarcar a mano el de 8 días responde 422 y la marca se conserva. Captura en `docs/verify/sprint-4-today.png`.

**Veredicto: CUMPLE.**

### 5. Racha de meses

> Con tres meses seguidos cumplidos, la racha es 3 y no se rompe durante el mes en curso.

**Comandos:** `php artisan test --filter='test_a_monthly_habit|marks_from_before_a_switch'`, el caso `test_c5` propio y `agent-browser`.

**Exit code:** 0 y 0.

```
Tests: 6 passed (6 assertions)
Tests: 1 passed (7 assertions)   (caso propio)
navegador: Haircut (septiembre a noviembre cumplidos, diciembre pendiente): 3/3
           al marcar diciembre: 4/4; al desmarcar: 3/3
```

Casos límite: la racha sigue en 3 el último día del cuarto mes sin marcar. Caso de error: el día 1 del quinto mes, con el cuarto sin cumplir, pasa a 0 con la mejor en 3.

**Veredicto: CUMPLE.**

### 6. Cambio de tipo

> Cambiar entre semanal y mensual muestra un aviso antes de guardar. Al confirmar sin haber marcado hoy, las dos rachas quedan en 0 y las marcas siguen en el calendario.

**Comandos:** `php artisan test --filter=TypeChangeTest`, los casos `test_c6` propios y `agent-browser`. La suite comprueba las rachas a 0 solo de semanal a mensual; el sentido contrario lo cubren el caso propio y el navegador.

**Exit code:** 0 y 0.

```
Tests: 8 passed (57 assertions)
Tests: 3 passed (33 assertions)   (casos propios)
navegador, semanal a mensual (Gym, racha 5/5):
  aviso «The current and best streak go back to 0. The history is kept.», foco en Cancel
  Enter (Cancel): el diálogo se cierra, sigue 5/5 y no hay frecuencia nueva
  confirmar: 0/0, 5 marcas, el calendario sigue mostrando del 23 al 27 de diciembre
navegador, mensual a semanal (Haircut, racha 3/3):
  Escape: sigue 3/3
  confirmar: 0/0, y septiembre, octubre y noviembre conservan su marca
navegador, con hoy marcado (Read): «From tomorrow, ...», la racha sigue en 1/1 y la
  frecuencia nueva empieza el 2026-12-29
```

Caso límite: cambiar un hábito de lunes y miércoles en martes, con marcas del mismo mes, deja el mensual sin cumplir y en 0/0. Caso de error: con `confirm_type_change=0` no se guarda, y el hábito de otro usuario responde 404. Capturas en `docs/verify/sprint-4-aviso.png` y `docs/verify/sprint-4-calendario.png`.

**Veredicto: CUMPLE.**

### 7. Confirmación desde el móvil

> Diego confirma que las dos secciones se distinguen bien en su móvil.

**Comando:** ninguno; es una confirmación de Diego. Se le preguntó en esta sesión si lo había comprobado por la wifi con al menos un hábito mensual, y respondió: «Sí, se distinguen bien».

**Veredicto: CUMPLE.**

### 8. Rendimiento

> Today responde con un p95 de 800 ms o menos y hace 8 consultas o menos con 20 hábitos, 5 de ellos mensuales, y 10 cambios de frecuencia por hábito. El tiempo se mide con el comando de rendimiento, y las consultas, con un test.

**Comandos:** `docker compose exec -T app npm run perf`, `php artisan test --filter=20_habits_and_10_changes` y el caso `test_perf` propio, que añade marcas. Antes se comprobó con una consulta de solo lectura que `perf@example.com` tiene 20 hábitos, 5 mensuales hoy, 11 filas de frecuencia cada uno (10 cambios) y 14.347 marcas en tres años.

**Exit code:** 0, 0 y 0.

```
http://localhost/  mediana 176 ms  p95 211 ms
http://localhost/habits/30  mediana 125 ms  p95 137 ms
http://localhost/habits/30/completions/2026-12-28  mediana 106 ms  p95 146 ms
Tests: 1 passed (3 assertions)
consultas de Today: 6
Tests: 1 passed (5 assertions)   (caso propio)
```

Caso límite: con marcas en los 20 hábitos siguen siendo 6 consultas. No se aplica un caso de error: el comando de rendimiento ya se detiene si una respuesta no es 200.

**Veredicto: CUMPLE.**

## Observaciones que no son fallos de un criterio

- Tras pasar un hábito de semanal a mensual, el calendario dice «Only one day a month.» aunque los días anteriores al cambio que aún se pueden corregir (21 y 22 de diciembre en `sprint-4-calendario.png`) siguen la regla diaria. Que se puedan marcar varios se deduce del código (`Timeline::occasionOf`); no se probó en vivo.
- No se revisaron el tema claro ni el teclado completo; ningún criterio de este sprint los pide.

## Notas de la verificación

- La medida de rendimiento marcó y desmarcó un hábito de la cuenta de medida en la base real y creó sesiones. No se leyó ni cambió ningún dato de la cuenta de Diego.
- `docs/verify/sprint-4-casos.php` es un sobrante: se creó con un nombre que PHPUnit no admite y el hook no permite renombrar ni borrar. Solo contiene una nota y se puede borrar.

Resultado: FALLA
