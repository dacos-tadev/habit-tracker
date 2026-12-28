# Verificación del sprint 4

- **Commit verificado:** `b9f8bc798cbc62090e10f61ae8bd45d787453de8`
- **Fecha:** 2026-12-28, entre las 17:27 y las 18:04.
- **Ciclo:** segundo de este sprint. El informe del primero está en el historial de git. No existe `docs/verify/sprint-4-nocturno.md`.

## Resumen

El sprint **falla** por dos motivos, los dos de tiempo:

1. Today responde con un p95 por encima de 800 ms en tres de cuatro pasadas del comando de rendimiento.
2. `test` terminó con código 1 en dos de nueve ejecuciones. En la que se pudo identificar, falló el test que exige calcular las rachas en 100 ms o menos (101,19 ms).

Los criterios funcionales del sprint cumplen. El fallo de `audit` del primer ciclo está corregido. Desde aquel ciclo, lo único que ha cambiado fuera de la documentación es `composer.lock` (`egulias/email-validator` 4.0.5 a 4.0.7), y todas las respuestas medidas son ahora bastante más lentas, también las que el sprint no toca. No se ha determinado la causa. Se preguntó a Diego si quería reiniciar Docker antes de repetir las medidas y decidió cerrar el informe así.

El siguiente VERIFY será el tercero del sprint 4. Si sigue fallando, hay que parar y decide Diego.

## Cómo se ha probado

- Las cuatro comprobaciones, como las define el proyecto.
- Los tests del sprint, leídos antes para comprobar que miden lo que dice cada criterio, y ejecutados por separado con la **orden A** (31 tests, 112 aserciones, código 0):
  `docker compose run --rm app php artisan test --filter='MonthlyHabitTest|TypeChangeTest|HabitLockTest|test_a_monthly_habit|marks_from_before_a_switch'`
- Los once casos límite y de error escritos en el primer ciclo, leídos y ejecutados de nuevo con la **orden B** (11 tests, 73 aserciones, código 0). No forman parte de la suite:
  `docker compose run --rm app php artisan test docs/verify/Sprint4CasosTest.php`
- La aplicación real en un servidor temporal (`verify-s4`, `127.0.0.1:8001`) contra `habit_tracker_test` con su usuario y datos inventados, con `agent-browser` a 360 px. Antes de escribir se comprobó la base y que estaba vacía. El contenedor se paró y se eliminó al terminar, y la suite posterior vació la base de tests.

En las pruebas de navegador el veredicto sale de los valores que muestran las salidas, no de un código de salida.

## Criterio común: comprobaciones

> En todos los sprints, además, los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** lint 0, typecheck 0, audit 0 y **test 0 en siete ejecuciones y 1 en dos**.

```
lint:      PASS ... 57 files
typecheck: [OK] No errors
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
test (bien):  Tests: 233 passed (672 assertions) / Total: 100.0 % / node: pass 29, fail 0
test (mal):   FAILED  Tests\Unit\StreaksTest > the streaks of 20 habits with 3 years ta…
              Failed asserting that 101.188904 is equal to 100 or is less than 100.
              at tests/Unit/StreaksTest.php:61
              Tests: 1 failed, 232 passed (672 assertions)
```

De la primera ejecución fallida solo se guardó el recuento (1 fallo y 232 aciertos), así que no consta qué test fue.

Caso límite: el mismo cálculo, sin Laravel y con la cobertura (PCOV) desactivada, tardó 43,1, 29,5, 29,7, 22,9 y 22,5 ms. El test se acerca al límite cuando se ejecuta dentro de la suite con cobertura. Caso de error: no se provocó un fallo adrede en `lint`, `typecheck` ni `audit`; el primer ciclo ya mostró que `audit` devuelve 1 ante un aviso.

**Veredicto: FALLA.**

### Cómo reproducirlo

1. En la raíz del proyecto, con el commit verificado, ejecutar `docker compose run --rm app npm run test` varias veces seguidas.
2. En alguna de ellas (dos de nueve en esta sesión) termina con código 1.

### Ticket propuesto para BUILD

**La suite falla de forma intermitente por el límite de 100 ms de las rachas.** `npm run test` termina con código 0 de forma repetible en el ordenador de Diego, sin dejar de comprobar el criterio del sprint 3: el cálculo de las rachas de 20 hábitos con 3 años de historial tarda 100 ms o menos.

## Criterios del sprint 4

### 1. «More options» y «This month»

> "More options" abre el formulario completo, y un hábito mensual creado ahí aparece en "This month", debajo de los hábitos de hoy.

**Comandos:** orden A, orden B (`test_c1`) y `agent-browser`.

**Exit code:** 0 y 0.

```
✓ the full form creates a monthly habit that shows under this month
✓ this month does not appear without monthly habits
✓ c1 only a monthly habit / ✓ c1 bad data creates nothing
navegador: «More options» se abre con Enter; con Monthly, los días quedan en display: none
           secciones: Read y Gym en "today"; Haircut, Rent, Budget y Dentist (recién creado) en "month"
           ancho 360, scrollWidth 360
```

Caso límite: con un solo hábito mensual, Today muestra «Nothing due today.» y debajo «This month». Caso de error: un nombre vacío, uno de 101 caracteres o un tipo `yearly` no crean nada. Capturas: `sprint-4-c2-more-options.png` y `sprint-4-c2-this-month.png`.

**Veredicto: CUMPLE.**

### 2. Hecho hasta fin de mes

> Un hábito mensual marcado sigue hecho hasta el último día del mes y aparece pendiente el día 1 del siguiente.

**Comandos:** orden A y orden B (`test_c2`).

**Exit code:** 0 y 0.

```
✓ it stays done until the last day and is pending on the 1st
✓ marking 30 january on 3 february counts for january
✓ c2 leap february and new year
✓ c2 the 1st follows the time zone of the account
✓ c2 next month cannot be marked
```

Casos límite: 29 de febrero de 2028, cambio de año y una cuenta en `Pacific/Auckland`. Caso de error: marcar el mes siguiente responde 422 y no guarda. El cambio de mes se comprobó moviendo el reloj en los tests, no en el servidor en vivo.

**Veredicto: CUMPLE.**

### 3. Dos marcas a la vez

> Dos marcas en días distintos del mismo mes, enviadas a la vez, dejan una sola guardada.

**Comandos:** orden A (`HabitLockTest`) y peticiones HTTP simultáneas contra el servidor temporal, con `docker exec -i verify-s4 node --input-type=module`. `HabitLockTest` solo demuestra que una marca espera al bloqueo del hábito, así que la prueba que cuenta es la segunda: en cada tanda envía los `PUT` con `Promise.all`, cuenta las celdas `data-state="done"` del calendario y desmarca.

**Exit code:** 0 y 0.

```
2 dias distintos a la vez {"estados=200,422 marcas=1":50}
 ejemplo 422: This month is already done on 21 December. Unmark that day first.
8 dias distintos a la vez {"estados=200,422,422,422,422,422,422,422 marcas=1":30}
limite: el mismo dia dos veces a la vez {"estados=200,200 marcas=1":20}
error: PUT sin token 419 marcas 0
```

**Veredicto: CUMPLE.**

### 4. Botón desactivado y con fecha

> Un hábito mensual cumplido hace más de 7 días muestra el botón hecho, desactivado y con la fecha.

**Comandos:** orden A, orden B (`test_c4`) y `agent-browser`.

**Exit code:** 0 y 0.

```
✓ done more than 7 days ago the button is locked and dated  (dos casos: 7 y 8 días)
✓ when the mark of the month is locked no day of that month is offered
✓ c4 unmarking by hand at 7 and 8 days
navegador: paragraph "Done on 5 December" / button "Done: Rent" [disabled] / Rent:3/3:true:disabled
```

Caso límite: con 7 días se puede desmarcar y con 8 no. Caso de error: desmarcar a mano el de 8 días responde 422 y la marca se conserva.

**Veredicto: CUMPLE.**

### 5. Racha de meses

> Con tres meses seguidos cumplidos, la racha es 3 y no se rompe durante el mes en curso.

**Comandos:** orden A, orden B (`test_c5`) y `agent-browser`.

**Exit code:** 0 y 0.

```
✓ a monthly habit: "three months in a row", "the month in course does not break it",
  "a month without it breaks it", "done again after the gap"
✓ c5 three months through today
navegador: Haircut 3/3 (diciembre pendiente); marcado 4/4; desmarcado 3/3
```

Caso límite: sigue en 3 el último día del cuarto mes sin marcar. Caso de error: el día 1 del quinto mes, con el cuarto sin cumplir, pasa a 0 con la mejor en 3.

**Veredicto: CUMPLE.**

### 6. Cambio de tipo

> Cambiar entre semanal y mensual muestra un aviso antes de guardar. Al confirmar sin haber marcado hoy, las dos rachas quedan en 0 y las marcas siguen en el calendario.

**Comandos:** orden A (`TypeChangeTest`), orden B (`test_c6`) y `agent-browser`. La suite comprueba las rachas a 0 solo de semanal a mensual; el sentido contrario lo cubren el caso propio y el navegador.

**Exit code:** 0 y 0.

```
semanal a mensual (Gym, 5/5):
  aviso "The current and best streak go back to 0. The history is kept.", foco en Cancel
  Enter sobre Cancel: se cierra y sigue 5/5
  confirmar: Gym 0/0; calendario con hechos del 23 al 27 de diciembre
mensual a semanal (Haircut, 3/3):
  Escape: sigue 3/3
  confirmar: Haircut 0/0; 2026-09-10, 2026-10-10 y 2026-11-10 siguen hechos
con hoy marcado (Read): "From tomorrow, the current and best streak go back to 0."; sigue 1/1
base: Read    2026-12-01:127 | 2026-12-29:mensual  marcas=1
      Gym     2026-12-01:127 | 2026-12-28:mensual  marcas=5
      Haircut 2026-09-01:mensual | 2026-12-28:127  marcas=3
```

Caso límite: pasar a mensual en un día que no tocaba, con marcas del mismo mes, deja 0/0 y sin cumplir. Caso de error: con `confirm_type_change=0` no se guarda, y el hábito de otro usuario responde 404. Capturas: `sprint-4-c2-aviso.png` y `sprint-4-c2-calendario.png`.

**Veredicto: CUMPLE.**

### 7. Confirmación desde el móvil

> Diego confirma que las dos secciones se distinguen bien en su móvil.

**Comando:** ninguno; es una confirmación de Diego. Se le volvió a preguntar en esta sesión y respondió: «Sí, se distinguen bien».

**Veredicto: CUMPLE.**

### 8. Rendimiento

> Today responde con un p95 de 800 ms o menos y hace 8 consultas o menos con 20 hábitos, 5 de ellos mensuales, y 10 cambios de frecuencia por hábito. El tiempo se mide con el comando de rendimiento, y las consultas, con un test.

**Comandos:** `docker compose exec -T app npm run perf` (cuatro veces); para las consultas, el test `today uses at most 8 queries with 20 habits and 10 changes each` (orden A) y el caso `test_perf` (orden B), que añade marcas. Una consulta de solo lectura confirmó que la cuenta de medida tiene 20 hábitos, 5 mensuales hoy, 11 filas de frecuencia cada uno y 14.347 marcas.

**Exit code:** el comando terminó con 0 las cuatro veces (no comprueba el umbral, solo mide); los tests, con 0.

| Pasada | Today mediana / p95 | Hábito mediana / p95 | Marcar mediana / p95 |
|---|---|---|---|
| 1 | 648 / **820** ms | 519 / 547 ms | 358 / 586 ms |
| 2 (17:36) | 648 / **839** ms | 515 / 549 ms | 417 / 612 ms |
| 3 (17:40) | 630 / 705 ms | 546 / 717 ms | 405 / 536 ms |
| 4 (17:50) | 668 / **838** ms | 515 / 545 ms | 459 / 603 ms |

```
consultas de Today: 6
```

Las consultas cumplen. El tiempo no: tres de cuatro pasadas superan los 800 ms.

Datos de diagnóstico, medidos después de las dos primeras pasadas fallidas:

- `/login`, cinco peticiones separadas 3 segundos: entre 354 y 411 ms. El informe del sprint 1 anotó para `/login` una mediana de 103 ms.
- `/login`, seis peticiones seguidas: entre 276 y 411 ms.
- Un fichero estático (`/js/today.js`): entre 45 y 54 ms.
- Leer los atributos de 59 ficheros del proyecto dentro de `app`: 0,59 s.
- Carga media de la máquina virtual: 0,22. No había contenedores sobrantes.
- En el primer ciclo, hoy mismo, Today midió 176 ms de mediana y 211 ms de p95.

Estos datos indican una lentitud general del entorno y no un cambio del código del sprint, pero no demuestran la causa. No se midió la carga de Windows (el hook no permitió la consulta por PowerShell y `typeperf` no devolvió datos).

**Veredicto: FALLA.**

### Cómo reproducirlo

1. Con los contenedores arrancados y la cuenta de medida creada, ejecutar `docker compose exec -T app npm run perf`.
2. Comparar el p95 de `http://localhost/` con 800 ms. Conviene repetirlo, porque una de las cuatro pasadas quedó por debajo.

### Ticket propuesto para BUILD

**Today supera los 800 ms en el ordenador de Diego.** Today responde con un p95 de 800 ms o menos de forma repetible con la cuenta de medida. Antes de tocar código hay que saber por qué todas las peticiones, también `/login`, tardan unas tres veces más que en medidas anteriores. El ADR 0010 dice que el tiempo depende del ordenador y que la cifra no se relaja.

## Observaciones que no son fallos de un criterio

- Tras pasar un hábito de semanal a mensual, el calendario dice «Only one day a month.» aunque los días anteriores al cambio que aún se pueden corregir (21 y 22 de diciembre en `sprint-4-c2-calendario.png`) siguen la regla diaria.
- Al cancelar el aviso de cambio de tipo, el foco queda en el cuerpo de la página y no vuelve a la tarjeta.
- No se revisaron el tema claro ni el teclado completo.

## Notas de la verificación

- La medida de rendimiento marcó y desmarcó un hábito de la cuenta de medida en la base real y creó sesiones. No se leyó ni cambió ningún dato de la cuenta de Diego.
- Siguen en `docs/verify/` los sobrantes `sprint-4-casos.php`, `estado-recorte.tmp` y `estado-recorte.tmp.new`.

Resultado: FALLA
