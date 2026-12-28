# Verificación del sprint 4

- **Commit verificado:** `2b75b35512f078db4f13e42654f66169ab68380c`
- **Fecha:** 2026-12-28, entre las 19:22 y las 19:41.
- **Ciclo:** tercero de este sprint. Los informes anteriores están en el historial de git. No existe `docs/verify/sprint-4-nocturno.md`, así que se empezó por lo que falló en el segundo ciclo (el tiempo de Today y `test`).

## Resumen

El sprint **pasa**. Los ocho criterios y las cuatro comprobaciones comunes cumplen. Los dos fallos del segundo ciclo no se han reproducido: Today dio un p95 de 182, 196 y 207 ms, y `test` terminó con código 0 en cinco ejecuciones seguidas.

Los tiempos valen para el estado del ordenador de hoy. El ticket 38 atribuye la lentitud anterior al acceso de Docker a `C:`, sin causa de fondo conocida, así que puede volver. Antes de medir, `/login` dio una mediana de 98 ms (p95 313 ms).

## Cómo se ha probado

- Las cuatro comprobaciones, como las define el proyecto.
- Los tests del sprint, leídos antes, y ejecutados aparte con la **orden A** (31 tests, 112 aserciones, código 0):
  `docker compose run --rm app php artisan test --filter='MonthlyHabitTest|TypeChangeTest|HabitLockTest|test_a_monthly_habit|marks_from_before_a_switch'`
- Los once casos del primer ciclo, leídos y ejecutados con la **orden B** (11 tests, 73 aserciones, código 0):
  `docker compose run --rm app php artisan test docs/verify/Sprint4CasosTest.php`
- Siete casos límite y de error nuevos, con la **orden C** (7 tests, 50 aserciones, código 0):
  `docker compose run --rm app php artisan test docs/verify/Sprint4Casos3Test.php`
- La aplicación real en un servidor temporal (`verify-s4c3`, `127.0.0.1:8001`) contra `habit_tracker_test` con su usuario y datos inventados, con `agent-browser` a 360 px. Antes de escribir se comprobó la base y que no tenía usuarios. El contenedor se paró al terminar y se eliminó solo (`--rm`).

En las pruebas de navegador el veredicto sale de los valores que muestran las salidas, no de un código de salida.

## Criterio común: comprobaciones

> En todos los sprints, además, los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** lint 0, typecheck 0, audit 0 y test 0 en cinco ejecuciones de cinco.

```
lint:      PASS ... 57 files
typecheck: [OK] No errors
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
test:      Tests: 232 passed (669 assertions) / Total: 100.0 %
           OK (1 test, 3 assertions)   (grupo timing, sin PCOV)
           node: pass 29, fail 0
duración:  32, 30, 58, 30 y 30 s
```

El test de las rachas en 100 ms, que era el intermitente, corre ahora en una pasada aparte sin PCOV, con el mismo límite y los mismos datos (`git diff b9f8bc7 HEAD -- tests`). Caso límite: repetido 15 veces seguidas con `php -d pcov.enabled=0 vendor/bin/phpunit --group=timing`, 15 bien y 0 mal, código 0. Caso de error: `php artisan test --coverage --min=80 --filter=CalendarTest` termina con código 1 (`Code coverage below expected: 23.8 %`), así que el mínimo de cobertura sí se exige.

**Veredicto: CUMPLE.**

## Criterios del sprint 4

### 1. «More options» y «This month»

> "More options" abre el formulario completo, y un hábito mensual creado ahí aparece en "This month", debajo de los hábitos de hoy.

**Comandos:** órdenes A, B (`test_c1`) y C (`test_c1`), y `agent-browser`.

**Exit code:** 0, 0 y 0.

```
✓ the full form creates a monthly habit that shows under this month
✓ this month does not appear without monthly habits
✓ c1 only a monthly habit / ✓ c1 bad data creates nothing
✓ c1 name of 100 and foreign monthly habit
navegador: «More options» se abre con Enter; 7 casillas de día con Weekly y 0 con Monthly
           Read, Gym, "This month", Haircut, Rent, Budget, Dentist (recién creado)
           ancho 360, scrollWidth 360
```

Caso límite: un nombre de 100 caracteres se acepta, y con un solo mensual Today muestra «Nothing due today.» y debajo «This month». Caso de error: nombre vacío, de 101 caracteres o tipo `yearly` no crean nada, y un mensual ajeno no aparece. Capturas: `sprint-4-c3-more-options.png` y `sprint-4-c3-this-month.png`.

**Veredicto: CUMPLE.**

### 2. Hecho hasta fin de mes

> Un hábito mensual marcado sigue hecho hasta el último día del mes y aparece pendiente el día 1 del siguiente.

**Comandos:** órdenes A, B (`test_c2`) y C (`test_c2`), y `agent-browser`.

**Exit code:** 0, 0 y 0.

```
✓ it stays done until the last day and is pending on the 1st
✓ marking 30 january on 3 february counts for january
✓ c2 leap february and new year
✓ c2 the 1st follows the time zone of the account
✓ c2 next month cannot be marked
✓ c2 last day does not count for the next month
navegador: Haircut, con noviembre cumplido, pendiente en diciembre; marcado sigue hecho al recargar
```

Casos límite: 29 de febrero de 2028, cambio de año, 30 de abril y una cuenta en `Pacific/Auckland`. Caso de error: marcar el mes siguiente responde 422 y no guarda. El cambio de mes se comprobó moviendo el reloj en los tests, no en el servidor en vivo.

**Veredicto: CUMPLE.**

### 3. Dos marcas a la vez

> Dos marcas en días distintos del mismo mes, enviadas a la vez, dejan una sola guardada.

**Comandos:** orden A (`HabitLockTest`) y peticiones HTTP simultáneas contra el servidor temporal con `docker exec -i verify-s4c3 node --input-type=module`. `HabitLockTest` solo demuestra que una marca espera al bloqueo del hábito, así que la prueba que cuenta es la segunda: envía los `PUT` con `Promise.all`, cuenta las celdas `data-state="done"` del calendario y desmarca. El script sale con 1 si alguna tanda no da lo esperado.

**Exit code:** 0 y 0.

```
2 dias distintos {"estados=200,422 marcas=1":50}
8 dias distintos {"estados=200,422,422,422,422,422,422,422 marcas=1":30}
limite: mismo dia dos veces {"estados=200,200 marcas=1":20}
error: sin token 419, habito inexistente 404, marcas 0
tandas fuera de lo esperado: 0
mensaje del 422: This month is already done on 21 December. Unmark that day first.
```

**Veredicto: CUMPLE.**

### 4. Botón desactivado y con fecha

> Un hábito mensual cumplido hace más de 7 días muestra el botón hecho, desactivado y con la fecha.

**Comandos:** órdenes A, B (`test_c4`) y C (`test_c4`), y `agent-browser`.

**Exit code:** 0, 0 y 0.

```
✓ done more than 7 days ago the button is locked and dated  (dos casos: 7 y 8 días)
✓ when the mark of the month is locked no day of that month is offered
✓ c4 unmarking by hand at 7 and 8 days
✓ c4 mark on the 1st
navegador: "Done on 5 December" / button "Done: Rent" [disabled] / Rent:3/3:true:true
```

Caso límite: a los 7 días se puede desmarcar y a los 8 no, también con la marca del día 1. Caso de error: desmarcar a mano el de 8 días, o marcar otro día de ese mes, responde 422 y la marca se conserva.

**Veredicto: CUMPLE.**

### 5. Racha de meses

> Con tres meses seguidos cumplidos, la racha es 3 y no se rompe durante el mes en curso.

**Comandos:** órdenes A, B (`test_c5`) y C (`test_c5`), y `agent-browser`.

**Exit code:** 0, 0 y 0.

```
✓ a monthly habit: "three months in a row", "the month in course does not break it",
  "a month without it breaks it", "done again after the gap"
✓ c5 three months through today
✓ c5 across the year and with a gap
navegador: Haircut 3/3 (diciembre pendiente); marcado 4/4; desmarcado 3/3
```

Caso límite: tres meses que cruzan el año cuentan 3, y sigue en 3 el último día del cuarto mes sin marcar. Caso de error: con un mes perdido en medio la racha no suma los anteriores (1, mejor 2), y el día 1 tras un mes sin cumplir pasa a 0.

**Veredicto: CUMPLE.**

### 6. Cambio de tipo

> Cambiar entre semanal y mensual muestra un aviso antes de guardar. Al confirmar sin haber marcado hoy, las dos rachas quedan en 0 y las marcas siguen en el calendario.

**Comandos:** órdenes A (`TypeChangeTest`), B (`test_c6`) y C (`test_c6`), y `agent-browser`.

**Exit code:** 0, 0 y 0.

```
semanal a mensual (Gym, 5/5):
  aviso "The current and best streak go back to 0. The history is kept.", foco en Cancel
  con el aviso abierto la base sigue igual: 2026-12-01:127
  Enter sobre Cancel: se cierra y sigue 5/5, también al recargar
  confirmar: Gym 0/0; calendario con hechos del 23 al 27 de diciembre
mensual a semanal (Haircut, 3/3):
  Escape: sigue 3/3
  confirmar: Haircut 0/0; 2026-09-10, 2026-10-10 y 2026-11-10 siguen hechos
con hoy marcado (Read): "From tomorrow, the current and best streak go back to 0."; sigue 2/2
base: Read    2026-12-01:127 | 2026-12-29:mensual  marcas=2
      Gym     2026-12-01:127 | 2026-12-28:mensual  marcas=5
      Haircut 2026-09-01:mensual | 2026-12-28:127  marcas=3
```

Casos límite: hoy marcado y desmarcado antes de confirmar deja 0/0; un mensual ya cumplido este mes que pasa a semanal deja 0/0 y conserva la marca; confirmar y deshacer el mismo día conserva la racha. Caso de error: con `confirm_type_change=0` no se guarda, y el hábito de otro usuario responde 404. Capturas: `sprint-4-c3-aviso.png` y `sprint-4-c3-calendario.png`.

**Veredicto: CUMPLE.**

### 7. Confirmación desde el móvil

> Diego confirma que las dos secciones se distinguen bien en su móvil.

**Comando:** ninguno; es una confirmación de Diego. Se le preguntó en esta sesión y respondió: «Sí, se distinguen bien».

**Veredicto: CUMPLE.**

### 8. Rendimiento

> Today responde con un p95 de 800 ms o menos y hace 8 consultas o menos con 20 hábitos, 5 de ellos mensuales, y 10 cambios de frecuencia por hábito. El tiempo se mide con el comando de rendimiento, y las consultas, con un test.

**Comandos:** `docker compose exec -T app npm run perf` (tres veces; la tercera filtrada con `awk` para salir con 1 si el p95 de Today pasa de 800); para las consultas, el test `today uses at most 8 queries with 20 habits and 10 changes each` (orden A) y el caso `test_perf` (orden B), que añade marcas. Una consulta de solo lectura confirmó que la cuenta de medida tiene 20 hábitos, 5 mensuales hoy, 11 filas de frecuencia cada uno y 14.347 marcas.

**Exit code:** perf 0, 0 y 0 (la tercera, con umbral); tests 0.

| Pasada | Today mediana / p95 | Hábito mediana / p95 | Marcar mediana / p95 |
|---|---|---|---|
| 1 (19:23) | 167 / **182** ms | 129 / 159 ms | 108 / 120 ms |
| 2 (19:26) | 171 / **196** ms | 128 / 142 ms | 109 / 147 ms |
| 3 (al final) | 170 / **207** ms | 128 / 133 ms | 112 / 150 ms |

```
consultas de Today: 6
```

Caso límite: las 6 consultas se mantienen con marcas en los 20 hábitos. Caso de error: `npm run perf -- /` sin sesión responde 302 y el comando termina con código 1 en lugar de dar un tiempo falso.

**Veredicto: CUMPLE.**

## Observaciones que no son fallos de un criterio

- En un hábito recién pasado de semanal a mensual, el calendario dice «Only one day a month.» aunque los días 21 y 22 de diciembre, anteriores al cambio y todavía corregibles, siguen la regla diaria (`sprint-4-c3-calendario.png`).
- Al cancelar el aviso de cambio de tipo, el foco queda en el cuerpo de la página. `.claude/rules/ui.md` pide un orden de teclado lógico y el foco siempre visible, así que conviene decidir si se corrige.
- `test` tardó 58 s en una de las cinco ejecuciones, cerca de los 60 s del `perf:` del sprint 1; las otras cuatro, entre 30 y 32 s.
- No se revisaron el tema claro ni el teclado completo.

## Notas de la verificación

- La medida de rendimiento marcó y desmarcó un hábito de la cuenta de medida en la base real y creó sesiones. No se leyó ni cambió ningún dato de la cuenta de Diego.
- Los tests y el servidor temporal usaron solo `habit_tracker_test`. Quedan en ella los datos inventados del navegador hasta que vuelvan a pasar los tests que la vacían.
- Ficheros nuevos de esta verificación, sin commit: `Sprint4Casos3Test.php` y las capturas `sprint-4-c3-*.png`.
- Siguen en `docs/verify/` los sobrantes `sprint-4-casos.php`, `estado-recorte.tmp` y `estado-recorte.tmp.new`.

Resultado: PASA
