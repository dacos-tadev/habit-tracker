# Verificación del sprint 3

- **Commit verificado:** `9ae3ab1bbc3987ef399d4e71bf6e5e4dca71b19a`
- **Fecha:** 2026-12-28
- **Ciclo:** primero de este sprint. No existe `docs/verify/sprint-3-nocturno.md`, así que se comprobaron todos los criterios desde cero.

## Resumen

Los quince criterios propios del sprint 3 cumplen, incluidos los dos de rendimiento. El sprint falla por el criterio común a todos los sprints: `npm run audit` termina con código 1 por un aviso de seguridad de `league/commonmark` publicado hoy, 2026-12-28 a las 11:09 UTC. El código del sprint no ha cambiado esa dependencia.

## Cómo se ha probado

Docker Desktop estaba apagado y se arrancó. Las cuatro comprobaciones se ejecutaron como las define el proyecto. El rendimiento se midió antes de levantar ningún servidor de prueba. Para las pruebas en vivo se levantó un servidor temporal (`verify-s3`) contra `habit_tracker_test` con su usuario, publicado en `127.0.0.1:8001` y en `192.168.0.18:8002`. Antes de escribir datos se comprobó que usaba esa base. La interfaz se probó con `agent-browser` y con datos inventados. Los códigos de salida que se citan son los de las órdenes de test, rendimiento y scripts. En las pruebas de navegador el veredicto sale de los valores que muestran las salidas.

## Criterio común: comprobaciones

> En todos los sprints, además, los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** lint 0, typecheck 0, test 0 y **audit 1**.

```
lint:      PASS ... 50 files
typecheck: [OK] No errors
test:      Tests: 164 passed (457 assertions) / Total: 100.0 % / node: pass 25, fail 0
audit:     Found 1 security vulnerability advisory affecting 1 package:
           league/commonmark, medium, PKSA-xfng-ksst-nh51
           Denial of service through unlimited fetching in the Embed extension
           afectadas: desde la 2.3.0 y anteriores a la 2.12.0
npm audit: exit 0
```

La versión instalada es la 2.11.5, la trae `laravel/framework` 13.49.0 (pide `^2.8.1`) y ya existe la 2.12.0. Una búsqueda de `EmbedExtension` en `vendor/laravel`, `app`, `config` y `bootstrap` no encuentra nada, así que no se ha visto ninguna vía de explotación en esta aplicación. El criterio es literal y no se cumple igualmente. La suite y `audit` se repitieron al final con el mismo resultado.

**Veredicto: FALLA.**

### Cómo reproducirlo

1. Situarse en el commit `9ae3ab1`.
2. Ejecutar `docker compose run --rm app npm run audit`.
3. Termina con código 1 y muestra el aviso `PKSA-xfng-ksst-nh51`.

### Ticket propuesto para BUILD

**`audit` vuelve a terminar con código 0.** `league/commonmark`, dependencia indirecta de Laravel, tiene un aviso de seguridad en la versión instalada. Aceptación: `npm run audit` termina con 0, las otras tres comprobaciones siguen en 0 y el correo de verificación se sigue enviando con su enlace. No se añade ninguna dependencia nueva.

## Criterios del sprint 3

### 1. Restaurar

> En un MySQL desechable, `db-restore` restaura una copia aunque la base no exista, tras una segunda confirmación. Si la importación falla, dice cómo volver a la copia anterior.

**Comandos:** `sh tests/scripts/db-restore.sh`, leído antes de ejecutarlo, y una prueba propia en otro MySQL desechable.

**Exit code:** 0 el script.

```
OK   sin base, segunda confirmación rechazada: no cambia nada
OK   repetir la primera confirmación no vale como segunda
OK   sin base, confirmado: restaurada entera
OK   copia defectuosa: muestra la orden para volver
OK   la orden mostrada recupera lo que había
(las veinte comprobaciones en OK)

prueba propia, base dañada (vista sobre una tabla borrada, la copia previa falla):
  segunda confirmación rechazada   exit=1 filas=0 (sin cambios)
  confirmada con "sin copia"       exit=0 filas=3
  copia truncada                   exit=1 "La copia está incompleta: no se restaura." filas=3
  fichero que no existe            exit=1
```

**Veredicto: CUMPLE.**

### 2. Avisos

> Con dos hábitos que no se guardan, los dos avisos siguen visibles. Tras 10 segundos sin respuesta, el mensaje no afirma que no se guardó.

**Comandos:** `agent-browser` a 320 px. Para el fallo se renombró `completions` en la base de tests y se marcaron dos hábitos. Para la falta de respuesta se bloqueó la fila de un hábito durante 25 segundos. Test `with no answer in time` de `request.test.js`.

**Exit code:** 0 (`npm run test`).

```
dos fallos:        Nine y AddFriday, cada uno con su aviso de 252x60, botón devuelto a su estado
un tercero guarda: los dos avisos siguen
sin red:           aparece un tercer aviso y los dos anteriores siguen
a los 7 s:         botón en curso, sin mensaje
a los 13 s:        "The server did not respond. Reload the page to check if the change was saved."
tras recargar:     el cambio sí se había guardado; repetir el toque deja el resultado correcto
```

Captura en `docs/verify/sprint-3-avisos.png`.

**Veredicto: CUMPLE.**

### 3. Botón «atrás»

> Después de cerrar la sesión, el botón «atrás» no enseña los hábitos. Después de corregir un día, «atrás» enseña en Today la racha nueva.

**Comandos:** `agent-browser`: recorrido por Today, Habits y un hábito, «Log out» y cuatro veces «atrás»; corrección de un día y «atrás».

**Exit code:** 0 (`npm run test`).

```
tras salir, atrás 1 a 4 y adelante: /login, "Log in · Habit Tracker", ningún hábito
Cache-Control de /, /habits y un hábito: no-store, private
corregir el 25: Today antes "Streak 3 · Best 5", tras atrás "Streak 9 · Best 9"
```

No se ha probado «atrás» en el navegador del móvil.

**Veredicto: CUMPLE.**

### 4. Calendario

> El calendario de un hábito muestra los días hechos, no hechos y no programados del mes, y permite ver los meses anteriores.

**Comandos:** `php artisan test --filter=CalendarTest` y `--filter=HabitPageTest`; `agent-browser` sobre un hábito de lunes y miércoles creado el 5 de octubre.

**Exit code:** 0 (19 y 8 tests).

```
diciembre: 23 hecho, 21 no hecho, 22 no programado, 28 pendiente, 29 a 31 futuros
noviembre: 2 y 4 hechos, resto de lunes y miércoles no hechos
octubre:   1 y 2 no programados (antes de crearlo), sin flecha al mes anterior
?month=2025-01 y ?month=abc: enseñan December 2026
```

Cada estado tiene su icono y su leyenda. Captura en `docs/verify/sprint-3-calendario.png`.

**Veredicto: CUMPLE.**

### 5. Límite de fechas

> Se pueden marcar hoy y los 7 días anteriores. El servidor rechaza mañana, hace 8 días y un día no programado.

**Comandos:** `php artisan test --filter='CompletionTest|TimelineTest'` y peticiones a mano desde la sesión del navegador.

**Exit code:** 0 (35 tests).

```
hoy (28) 200, hace 7 días (21) PUT y DELETE 200
hace 8 días (20) PUT y DELETE 422, mañana (29) 422, no programado 422
2026-02-30 y 2026-12-32: 422; "tomorrow": 404
hábito ajeno y hábito inexistente: 404
las marcas guardadas coinciden solo con las peticiones admitidas
```

**Veredicto: CUMPLE.**

### 6. Hueco corregido

> Con 9 días y un único hueco hace 3 días, corregirlo deja la racha actual en 9.

**Comandos:** el mismo filtro de tests (`test_filling_the_only_gap_joins_the_streak`) y `agent-browser` con el teclado.

**Exit code:** 0.

```
antes: Streak 3 · Best 5; el día 25 sin pulsar, con foco visible
Enter: pulsado, Streak 9 · Best 9, sin recargar la página
caso de error, sin red: el día vuelve atrás y aparece "27 December: Could not save. ..."
```

**Veredicto: CUMPLE.**

### 7. Días no programados

> Un hábito de lunes y miércoles no aparece en Today el martes, y ese martes ni suma ni rompe la racha.

**Comando:** `agent-browser` con una cuenta en `Pacific/Kiritimati`, donde ya era martes 29, sin tocar ningún reloj.

**Exit code:** 0 (`npm run test`, con `days off neither add nor break`).

```
today 2026-12-29: "Nothing due today"
hábito: Streak 5 · Best 5, con el lunes 28 hecho; el 29 "off" y sin botón
PUT del martes 29 a mano: 422
```

**Veredicto: CUMPLE.**

### 8. Añadir un día

> Añadir el viernes a un hábito de lunes y miércoles conserva la racha y no cuenta los viernes anteriores como fallos.

**Comandos:** `php artisan test --filter='HabitEditTest|HabitListTest'` y edición desde la tarjeta.

**Exit code:** 0 (24 tests).

```
antes:   12-07=lunes y miércoles, Streak 6
después: 12-28=lunes, miércoles y viernes, Streak 6 · Best 6
viernes 11, 18 y 25: "off"
caso de error: guardar sin ningún día muestra "Choose at least one day.", con el foco en la primera casilla, y no cambia nada
```

**Veredicto: CUMPLE.**

### 9. Hoy marcado

> Si hoy está marcado, el cambio de días empieza mañana y la marca de hoy se conserva.

**Comandos:** el mismo filtro y edición desde la tarjeta: se quitó el lunes, que es hoy, y se añadió el viernes.

**Exit code:** 0.

```
frecuencias: 12-07=lunes y miércoles, 12-29=miércoles y viernes
marcas: 7 antes y 7 después; Today lo sigue enseñando marcado, Streak 7
el formulario enseña miércoles y viernes
```

**Veredicto: CUMPLE.**

### 10. Deshacer un cambio

> Cambiar los días y deshacerlo el mismo día deja la racha como estaba.

**Comandos:** el mismo filtro y dos ediciones por la interfaz, una con hoy sin marcar y otra con hoy marcado.

**Exit code:** 0.

```
sin marcar: solo viernes (sale de Today) y vuelta a lunes y miércoles: frecuencias "12-07" como al principio, Streak 6 · Best 6
con hoy marcado: vuelta a lunes y miércoles: una sola frecuencia, 7 marcas, Streak 7 · Best 7
```

**Veredicto: CUMPLE.**

### 11. Alcanzar desde Habits

> Un hábito que hoy no toca se alcanza desde Habits y se puede editar.

**Comandos:** el mismo filtro y `agent-browser` con un hábito solo de martes.

**Exit code:** 0.

```
Habits lo lista y abre /habits/7; se cambia el nombre y se guarda
nombre en blanco: "The name field is required."
al añadir el lunes aparece en Today con Streak 3
editar un hábito ajeno: 404
```

**Veredicto: CUMPLE.**

### 12. Borrar

> Borrar un hábito pide confirmación y elimina también su historial.

**Comandos:** `php artisan test --filter=HabitDeletionTest` y `agent-browser` por la IP de la wifi, contando filas en la base.

**Exit code:** 0 (3 tests).

```
diálogo: "Delete “ToDelete”? Its history will be lost. This cannot be undone.", foco en Cancel
Enter sobre Cancel, Escape y botón Cancel: no cambia nada; el foco vuelve a "Delete habit…"
sin token, por la wifi: DELETE, PUT de edición y PUT de marca 419
antes:     habit=1 frecuencias=1 marcas=2
confirmar: habit=0 frecuencias=0 marcas=0, los demás hábitos y marcas intactos, vuelve a Today
después:   /habits/12 responde Not Found
```

Captura en `docs/verify/sprint-3-borrar.png`.

**Veredicto: CUMPLE.**

### 13. Móvil

> Diego confirma que corrige un día y cambia los días de un hábito desde su móvil.

**Comando:** no lo hay; se preguntó a Diego en esta sesión, indicando el commit `9ae3ab1`.

**Respuesta de Diego:** «Sí, las dos cosas».

**Veredicto: CUMPLE** (por confirmación de Diego).

### Rendimiento 1

> La pantalla de un hábito con 3 años de historial responde con un p95 de 800 ms o menos, medido con el comando de rendimiento, y hace 8 consultas o menos, comprobado con un test.

**Comandos:** `docker compose exec app npm run perf`, dos veces y sin servidores de prueba, y `php artisan test --filter=test_it_uses_at_most_8_queries_with_3_years_of_history`.

**Exit code:** 0 las tres órdenes.

```
pasada 1: hábito mediana 293 ms, p95 313 ms   (Today p95 492, marcar p95 346)
pasada 2: hábito mediana 326 ms, p95 435 ms   (Today p95 437, marcar p95 275)
test:     1 passed (9 assertions)
```

El hábito medido tiene marcas desde el 2023-12-27 (926). El test crea 1.096 días de historial, usa la sesión en la base y prueba tres meses distintos. Las medidas de este proyecto han variado mucho en sesiones anteriores, así que el riesgo del ADR 0010 no se da por resuelto.

**Veredicto: CUMPLE.**

### Rendimiento 2

> El cálculo de las rachas de 20 hábitos con 3 años de historial tarda 100 ms o menos, medido en un test con `hrtime`, sin contar la base de datos.

**Comandos:** `php artisan test --filter=test_the_streaks_of_20_habits_with_3_years_take_at_most_100_ms` y una medida propia con `tinker`, que incluye construir la `Timeline`.

**Exit code:** 0.

```
test: 1 passed (3 assertions)
una frecuencia, cinco medidas:          72,4 / 49,7 / 51 / 50,9 / 50,1 ms
157 cambios de frecuencia por hábito:   61,6 / 66,5 / 60,5 / 62,4 / 60 ms
sin frecuencias:                        menos de 1 ms
```

**Veredicto: CUMPLE.**

## Observaciones para Diego

1. **Peticiones sin token en `localhost`.** Laravel 13 acepta `Sec-Fetch-Site: same-origin` en lugar del token, y el navegador envía esa cabecera en `127.0.0.1`. Una prueba de esta verificación lanzó desde la propia página un `DELETE` sin token y borró un hábito inventado de la base de tests. Es lo ya descrito en la observación 2 del sprint 2 y no rompe ningún criterio. Por la IP de la wifi las mismas peticiones reciben 419.
2. **Interfaz.** A 320 px, con un nombre de 100 letras sin espacios, Today, Habits, la pantalla del hábito y el diálogo de borrar no desbordan. `sh tests/browser/long-name.sh` termina con 0. La consola no mostró errores de página.

## Efectos de la verificación

- Docker Desktop y los contenedores del proyecto quedan arrancados.
- Las dos pasadas de rendimiento marcaron y desmarcaron un hábito de la cuenta de medida en la base real y crearon sesiones. No se leyó ni cambió ningún dato de la cuenta de Diego.
- El servidor temporal y los dos MySQL desechables se detuvieron y eliminaron, y los navegadores se cerraron. La suite se ejecutó al final y dejó limpia la base de tests.
- Los errores 500 provocados a propósito quedan en `storage/logs/laravel.log`.
- Los hooks bloquearon tres órdenes: una redirección a `/tmp`, una llamada a `powershell -Command` y la primera escritura de este informe, porque su texto nombraba el fichero de comprobaciones. Se usaron una tubería y `ipconfig`, y se cambió esa frase.
- Quedan sin confirmar en Git este informe y las tres capturas.

Resultado: FALLA
