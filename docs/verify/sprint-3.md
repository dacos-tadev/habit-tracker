# Verificación del sprint 3, segundo ciclo

- **Commit verificado:** `2491ff02983b897f74bb8c8051fc243192b6714a`
- **Fecha:** 2026-12-28
- **Ciclo:** segundo de este sprint. El informe del primero está en el commit `f1313bd`. No existe `docs/verify/sprint-3-nocturno.md`, así que se empezó por el criterio que había fallado y después se comprobaron todos.

## Resumen

Los quince criterios del sprint 3 y el criterio común de las cuatro comprobaciones cumplen. El fallo del primer ciclo está resuelto: `audit` termina con código 0 con `league/commonmark` 2.12.0. Desde el commit `9ae3ab1`, el único cambio de código es `composer.lock`.

## Cómo se ha probado

Las cuatro comprobaciones se ejecutaron como las define el proyecto. El rendimiento se midió antes de levantar ningún servidor de prueba. Para las pruebas en vivo se levantó un servidor temporal (`verify-s3`) contra `habit_tracker_test` con su usuario, publicado en `127.0.0.1:8001` y en `192.168.0.18:8002`, y antes de escribir datos se comprobó que usaba esa base. Los datos eran inventados y la interfaz se probó con `agent-browser`, a 320 px de ancho.

En cada criterio se cita el exit code de los tests, leídos antes para comprobar que miden lo que dice el criterio. En las pruebas de navegador el veredicto sale de los valores que muestran las salidas, no de un código de salida.

## Criterio común: comprobaciones

> En todos los sprints, además, los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run audit`, y lo mismo con `lint`, `typecheck` y `test`.

**Exit code:** audit 0, lint 0, typecheck 0 y test 0.

```
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
lint:      PASS ... 50 files
typecheck: [OK] No errors
test:      Tests: 164 passed (457 assertions) / Total: 100.0 % / node: pass 25, fail 0
```

`composer show league/commonmark` da la 2.12.0. Al final de la verificación se repitieron `test` y `audit` con el mismo resultado. El correo de verificación no se probó en vivo en esta ocasión; la suite, que lo cubre, pasa.

**Veredicto: CUMPLE.**

## Criterios del sprint 3

### 1. Restaurar

> En un MySQL desechable, `db-restore` restaura una copia aunque la base no exista, tras una segunda confirmación. Si la importación falla, dice cómo volver a la copia anterior.

**Comandos:** `sh tests/scripts/db-restore.sh` y una prueba propia en otro MySQL desechable.

**Exit code:** 0 el script.

```
OK   sin base, segunda confirmación rechazada: no cambia nada
OK   repetir la primera confirmación no vale como segunda
OK   sin base, confirmado: restaurada entera
OK   copia defectuosa: muestra la orden para volver
OK   la orden mostrada recupera lo que había
(las veinte comprobaciones en OK)

prueba propia:
  base dañada, segunda confirmación rechazada   exit=1 filas=1 (sin cambios)
  base dañada, confirmada con "sin copia"       exit=0 filas=3
  copia truncada                                exit=1 "La copia está incompleta: no se restaura."
  fichero que no existe                         exit=1
  base ajena (mysql)                            exit=1
  base inexistente, confirmada con "sin copia"  exit=0 filas=3
```

**Veredicto: CUMPLE.**

### 2. Avisos

> Con dos hábitos que no se guardan, los dos avisos siguen visibles. Tras 10 segundos sin respuesta, el mensaje no afirma que no se guardó.

**Comandos:** `node --test tests/js/request.test.js` y `agent-browser`. Para el fallo se renombró la tabla `completions` de la base de tests y se marcaron dos hábitos. Para la falta de respuesta se bloqueó la fila de un hábito durante 25 segundos.

**Exit code:** 0 (7 tests).

```
dos fallos:        Gym y ToDelete, cada uno con su aviso de 252x60 y el botón devuelto a su estado
un tercero guarda: los dos avisos siguen
sin red:           aparece un tercer aviso y los dos anteriores siguen
reintento:         se limpia solo el aviso del hábito que se reintenta
a los 7 s:         botón en curso, sin mensaje
a los 14 s:        "The server did not respond. Reload the page to check if the change was saved."
tras recargar:     el cambio sí se había guardado
```

El test simula el vencimiento del plazo y no comprueba que sean 10 segundos; eso lo muestra la prueba en vivo. Captura en `docs/verify/sprint-3-ciclo2-avisos.png`.

**Veredicto: CUMPLE.**

### 3. Botón «atrás»

> Después de cerrar la sesión, el botón «atrás» no enseña los hábitos. Después de corregir un día, «atrás» enseña en Today la racha nueva.

**Comandos:** `php artisan test --filter=test_the_browser_is_told_not_to_keep_a_copy`, `node --test tests/js/day.test.js` y `agent-browser`.

**Exit code:** 0 (1 y 7 tests).

```
corregir el 25: Today antes "Streak 3 · Best 5"; tras «atrás», "Streak 9 · Best 9"
quitar el 21 y «atrás»: Today enseña "Streak 7 · Best 7"
Cache-Control de /, /habits y un hábito: no-store, private
tras «Log out», cinco veces «atrás» y una «adelante»: /login, ningún nombre de hábito
petición PUT tras salir: 401
```

No se ha probado «atrás» en el navegador del móvil.

**Veredicto: CUMPLE.**

### 4. Calendario

> El calendario de un hábito muestra los días hechos, no hechos y no programados del mes, y permite ver los meses anteriores.

**Comandos:** `php artisan test --filter='CalendarTest|HabitPageTest'` y `agent-browser` sobre un hábito de lunes y miércoles creado el 5 de octubre.

**Exit code:** 0 (27 tests).

```
diciembre: hechos 7, 9, 14, 16, 21 y 23; no hecho 2; pendiente 28; futuros 29 a 31; el resto no programados
noviembre: hechos 2 y 4; no hechos el resto de lunes y miércoles
octubre:   los días 1 a 4 no programados (antes de crearlo), sin flecha al mes anterior
?month= con 2025-01, 2027-03, abc, 2026-13 o vacío: December 2026
hábito ajeno, inexistente o "abc": 404
```

Los días coinciden con los datos sembrados. Captura en `docs/verify/sprint-3-ciclo2-calendario.png`.

**Veredicto: CUMPLE.**

### 5. Límite de fechas

> Se pueden marcar hoy y los 7 días anteriores. El servidor rechaza mañana, hace 8 días y un día no programado.

**Comandos:** `php artisan test --filter=CompletionTest` y peticiones a mano desde la sesión del navegador, comparando las filas antes y después.

**Exit code:** 0 (21 tests).

```
hoy (28) PUT y DELETE 200; hace 7 días (21) PUT y DELETE 200
hace 8 días (20) PUT y DELETE 422; mañana (29) PUT y DELETE 422
no programados (22 y 27 de un hábito de lunes y miércoles): 422
2026-02-30, 2026-12-32 y 2027-12-28: 422; "tomorrow": 404
hábito ajeno e inexistente: 404
las marcas guardadas coinciden solo con las peticiones admitidas
```

**Veredicto: CUMPLE.**

### 6. Hueco corregido

> Con 9 días y un único hueco hace 3 días, corregirlo deja la racha actual en 9.

**Comandos:** `php artisan test --filter=test_filling_the_only_gap_joins_the_streak` y `agent-browser`, con hoy marcado y con hoy pendiente.

**Exit code:** 0.

```
hoy marcado:   Streak 3 · Best 5; Enter sobre el día 25 (foco visible, 3px): Streak 9 · Best 9, sin recargar
hoy pendiente: Streak 2 · Best 6; toque en el día 25: Streak 9 · Best 9
sin red:       el día vuelve a su estado y aparece "24 December: Could not save. ..."
```

Captura en `docs/verify/sprint-3-ciclo2-dia.png`.

**Veredicto: CUMPLE.**

### 7. Días no programados

> Un hábito de lunes y miércoles no aparece en Today el martes, y ese martes ni suma ni rompe la racha.

**Comandos:** `php artisan test --filter=test_days_off_neither_add_nor_break`, `agent-browser` con una cuenta en `Pacific/Kiritimati`, donde ya era martes 29, y una prueba propia de las clases de dominio. No se tocó ningún reloj.

**Exit code:** 0.

```
today 2026-12-29: "Nothing due today"
hábito: Streak 5 · Best 5; el 28 hecho; el 29 "off" y sin botón
PUT del martes 29 a mano: 422
dominio: martes sin marca 3/3; martes con marca (no suma) 3/3; miércoles pendiente 3/3; jueves tras fallar el miércoles 0/3
```

**Veredicto: CUMPLE.**

### 8. Añadir un día

> Añadir el viernes a un hábito de lunes y miércoles conserva la racha y no cuenta los viernes anteriores como fallos.

**Comandos:** `php artisan test --filter=test_adding_a_day_does_not_count_the_past_ones_as_missed` y edición desde la tarjeta, leyendo las frecuencias de la base.

**Exit code:** 0.

```
antes:   10-05=lunes y miércoles, Streak 6 · Best 6
después: 12-28=lunes, miércoles y viernes, Streak 6 · Best 6
viernes 4, 11, 18 y 25 de diciembre: "off"
guardar sin ningún día: "Choose at least one day.", foco en la primera casilla, y no cambia nada
```

**Veredicto: CUMPLE.**

### 9. Hoy marcado

> Si hoy está marcado, el cambio de días empieza mañana y la marca de hoy se conserva.

**Comandos:** `php artisan test --filter=test_with_today_marked_the_change_starts_tomorrow` y edición desde la tarjeta: se quitó el lunes, que era hoy, y se añadió el viernes.

**Exit code:** 0.

```
frecuencias: 10-05=lunes y miércoles, 12-29=miércoles y viernes
marcas: 9 antes y 9 después; Today lo sigue enseñando marcado, Streak 7 · Best 7
el formulario enseña miércoles y viernes
guardar solo el nombre: las frecuencias no cambian
desmarcar y volver a marcar hoy: 6 y 7, se sigue admitiendo
```

**Veredicto: CUMPLE.**

### 10. Deshacer un cambio

> Cambiar los días y deshacerlo el mismo día deja la racha como estaba.

**Comandos:** `php artisan test --filter=test_undoing_a_change` y ediciones por la interfaz, con hoy sin marcar y con hoy marcado.

**Exit code:** 0.

```
sin marcar:  solo viernes (sale de Today) y vuelta a lunes y miércoles: una sola frecuencia, Streak 6 · Best 6
hoy marcado: vuelta a lunes y miércoles: una sola frecuencia, 9 marcas, Streak 7 · Best 7
```

**Veredicto: CUMPLE.**

### 11. Alcanzar desde Habits

> Un hábito que hoy no toca se alcanza desde Habits y se puede editar.

**Comandos:** `php artisan test --filter='HabitListTest|HabitEditTest'` y `agent-browser` con un hábito solo de martes.

**Exit code:** 0 (24 tests).

```
no está en Today; Habits lo lista y abre su pantalla
nombre en blanco: "The name field is required.", sin cambios
se renombra, se añade el lunes y aparece en Today con Streak 3 · Best 3
PUT y DELETE de un hábito ajeno: 404, el hábito sigue con su nombre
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
confirmar: habit=0 frecuencias=0 marcas=0, los demás intactos, vuelve a Today
después:   /habits/7 responde Not Found (404)
borrar un hábito ajeno: 404
```

Una petición `fetch` posterior a `/habits/7` dio `Failed to fetch` en el navegador de prueba sin llegar al servidor. El 404 se comprobó navegando a la dirección y en el registro del servidor. Captura en `docs/verify/sprint-3-ciclo2-borrar.png`.

**Veredicto: CUMPLE.**

### 13. Móvil

> Diego confirma que corrige un día y cambia los días de un hábito desde su móvil.

**Comando:** no lo hay; se preguntó a Diego en esta sesión, indicando el commit `2491ff0`.

**Respuesta de Diego:** «Sí, las dos cosas».

**Veredicto: CUMPLE** (por confirmación de Diego).

### Rendimiento 1

> La pantalla de un hábito con 3 años de historial responde con un p95 de 800 ms o menos, medido con el comando de rendimiento, y hace 8 consultas o menos, comprobado con un test.

**Comandos:** `docker compose exec app npm run perf`, dos veces, y `php artisan test --filter=test_it_uses_at_most_8_queries_with_3_years_of_history`.

**Exit code:** 0 las tres órdenes.

```
pasada 1: hábito mediana 259 ms, p95 276 ms   (Today p95 456, marcar p95 313)
pasada 2: hábito mediana 276 ms, p95 393 ms   (Today p95 376, marcar p95 246)
test:     passed
caso límite (1096 marcas y 157 cambios de frecuencia, base de tests): 7 consultas; una carga, 392 ms
hábito ajeno: 404
```

El hábito medido tiene 926 marcas entre el 2023-12-27 y el 2026-12-26. Las 7 consultas del caso límite son 6 contadas más la del usuario, que esa prueba fijaba a mano. Las medidas de este proyecto han variado mucho en sesiones anteriores, así que el riesgo del ADR 0010 no se da por resuelto.

**Veredicto: CUMPLE.**

### Rendimiento 2

> El cálculo de las rachas de 20 hábitos con 3 años de historial tarda 100 ms o menos, medido en un test con `hrtime`, sin contar la base de datos.

**Comandos:** `php artisan test --filter=test_the_streaks_of_20_habits` y una medida propia que incluye construir 20 `Timeline` distintas.

**Exit code:** 0.

```
test: passed
una frecuencia, cinco medidas:              75,7 / 54,2 / 48,7 / 49,2 / 48,2 ms
157 cambios de frecuencia por hábito:       66,4 / 66,4 / 64,6 / 65,5 / 61,6 ms
sin frecuencias:                            alrededor de 1 ms, racha 0
Frequency sin días: se rechaza con excepción
```

**Veredicto: CUMPLE.**

## Observaciones para Diego

1. **Navegador de prueba.** Con la contraseña `password` en las cuentas inventadas, los toques dejaban de llegar a la página tras entrar. Con otra contraseña llegaron. Lo atribuyo al aviso de contraseña filtrada de Chrome, aunque no lo vi en pantalla. No es un fallo de la aplicación.
2. **Hooks.** Bloquearon dos órdenes: una redirección a `.workflow/verify/` y una sustitución de órdenes con el navegador de prueba. Se siguió sin ese fichero y con las órdenes una a una. Además, dos órdenes redirigieron dentro de contenedores desechables (la copia truncada del MySQL de prueba y la salida de los tests por criterio, en `/dev/shm`); el hook no las bloqueó y no escribieron nada en el repositorio.

## Efectos de la verificación

- Los contenedores del proyecto quedan arrancados, como estaban.
- Las dos pasadas de rendimiento marcaron y desmarcaron un hábito de la cuenta de medida en la base real y crearon sesiones. Se leyó el número de marcas y las fechas extremas de ese hábito. No se leyó ni cambió ningún dato de la cuenta de Diego.
- El servidor temporal y los dos MySQL desechables se detuvieron y eliminaron, y los navegadores de prueba se cerraron. La suite se ejecutó al final y dejó limpia la base de tests.
- Los errores 500 provocados a propósito quedan en `storage/logs/laravel.log`.
- Quedan sin confirmar en Git este informe y las cuatro capturas nuevas.

Resultado: PASA
