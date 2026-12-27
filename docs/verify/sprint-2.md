# Verificación del sprint 2

- **Commit verificado:** `081049b7124d85dee642921b2afb7a1c32442ba2`
- **Fecha:** 2026-12-27
- **Ciclo:** segundo de este sprint. El informe del primero, sobre `a122900`, falló por el criterio 1 y sigue en el historial de Git (commit `d5b1a73`). No existe `docs/verify/sprint-2-nocturno.md`, así que se empezó por el criterio que falló en el primero y después se comprobaron todos.

## Resumen

Todos los criterios cumplen. El fallo del primer ciclo, el botón de marcar fuera de la pantalla con un nombre largo sin espacios, ya no se reproduce en la aplicación. Quedan dos observaciones para Diego, que no rompen ningún criterio y están al final.

## Cómo se ha probado

Las cuatro comprobaciones se ejecutaron tal como las define el proyecto. El rendimiento se midió antes de levantar ningún servidor de prueba. Para las pruebas en vivo se levantó un servidor temporal (`verify-s2`) contra `habit_tracker_test` con su usuario, publicado en `127.0.0.1:8001` y en `192.168.0.18:8002` (la IP de la wifi). Antes de crear cuentas se comprobó que usaba esa base, y el primer inicio de sesión, con una cuenta que solo existía allí, lo confirmó en Apache. La interfaz se probó con `agent-browser`. Los códigos de salida de las órdenes de navegador solo indican que se ejecutaron: el veredicto sale de los valores que muestran las salidas.

## Criterios

### 0. Comprobaciones (común a todos los sprints)

> Los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`. Además, `sh tests/browser/long-name.sh`.

**Exit code:** 0 en los cinco.

```
lint:      PASS ... 42 files
typecheck: [OK] No errors
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
test:      Tests: 88 passed (254 assertions) / Total: 100.0 % / node: pass 21, fail 0
long-name: seis medidas OK
```

Al final se repitieron `test` y `lint`, también con exit code 0.

**Veredicto: CUMPLE.**

### 1. Crear un hábito

> Con el botón "+" y solo un nombre se crea un hábito que aparece en Today sin marcar y con racha 0.

**Comando:** `agent-browser` contra `http://127.0.0.1:8001`: botón "+", campo "Name", botón "Add habit" y lectura de las tarjetas. Para el caso límite se crearon hábitos con 100 letras W seguidas (por la interfaz), y con una dirección web, 28 letras seguidas, 100 letras ñ, emojis y una frase larga, y se midieron las posiciones de nombre, racha y botón.

**Exit code:** 0.

```
[["Read","false","Streak 0 · Best 0"]]
7 tarjetas a 320, 390 y 1280 px (letra 16), a 320 px (letra 24 y 32) y a 390 px (letra 32):
  scrollWidth igual al ancho de la pantalla, fuera=[] y botones redondos
control, anulando en la página la regla del ticket 24: scrollWidth=1865, botones fuera=3
nombre en blanco:   The name field is required. (el diálogo sigue abierto, no se crea)
101 caracteres:     422 The name field must not be greater than 100 characters.
```

El control demuestra que la medida detecta el fallo del primer ciclo si falta la corrección. La captura está en `docs/verify/sprint-2-ciclo2-nombres.png`. También se leyó `tests/browser/long-name.sh`: mide el desbordamiento de la página y la posición del nombre, la racha y los botones, sobre la plantilla y el CSS reales con un solo hábito.

**Veredicto: CUMPLE.**

### 2. Marcar y desmarcar

> Un toque marca el hábito y sube la racha sin recargar la página; otro lo desmarca y la baja.

**Comando:** `agent-browser click` sobre el botón de un hábito con cinco días hechos, con una variable puesta en `window` para detectar recargas.

**Exit code:** 0.

```
antes:        marca sin-recarga, pressed false, Streak 5 · Best 5
toque 1:      marca sin-recarga, pressed true,  Streak 6 · Best 6
toque 2:      marca sin-recarga, pressed false, Streak 5 · Best 5
doble toque:  pressed true, Streak 6 · Best 6 (la segunda pulsación no deshace la marca)
teclado:      pressed false, Streak 5 · Best 5
tras marcar y recargar: pressed true, Streak 6 · Best 6
```

**Caso de error:** enviar a mano ayer, mañana o el 30 de febrero responde 422 con PUT y con DELETE, y un texto en lugar de la fecha responde 404. **Caso límite:** el doble toque y el teclado.

**Veredicto: CUMPLE.**

### 3. Fallo del servidor al marcar

> Si el servidor falla al marcar, el botón vuelve a su estado y aparece un mensaje.

**Comando:** en la base de tests se renombró la tabla `completions` para provocar un 500 real, se pulsó el botón y se restauró el nombre. Después, `agent-browser set offline on`, y un bloqueo de la fila del hábito durante 16 segundos para superar el límite de 10 segundos de la petición.

**Exit code:** 0.

```
500 al marcar:    pressed false, Streak 0 · Best 0, "Could not save. Check your connection and try again."
reintento:        pressed true,  Streak 1 · Best 1, sin mensaje
500 al desmarcar: pressed true,  Streak 1 · Best 1, mismo mensaje
sin red:          pressed true,  mismo mensaje, y tras recargar la marca sigue
servidor lento:   a los 11,5 s pressed false y mismo mensaje; tras recargar, pressed true (observación 1)
```

El mensaje se ve y no tapa el botón: el botón ocupa de 112 a 160 y el aviso empieza en 192. La captura está en `docs/verify/sprint-2-ciclo2-fallo.png`.

**Veredicto: CUMPLE.**

### 4. Racha de 5 días

> Con 5 días seguidos hechos y hoy pendiente, la racha actual es 5. Al día siguiente sin marcar es 0, y la mejor sigue en 5.

**Comandos:** hábitos reales en la base de tests leídos en Today; el controlador de Today con el reloj simulado; `php artisan test --filter='current_and_the_best_streak|StreaksTest'`; y una pestaña abierta antes de una medianoche real en `Asia/Karachi`.

**Exit code:** 0.

```
hasta ayer:      Streak 5 · Best 5
hasta anteayer:  Streak 0 · Best 5
2026-12-27 23:59 Madrid: actual=5 mejor=5
2026-12-28 00:00 Madrid: actual=0 mejor=5
test: 16 passed (17 assertions)
medianoche real: antes Streak 5 · Best 5, después Streak 0 · Best 5
```

**Caso de error:** rellenar ayer a mano responde 422, así que la racha no se recupera por esa vía. **Caso límite:** la medianoche real; los tests de `StreaksTest` cubren además cambio de mes y de año, 29 de febrero y cambios de hora.

**Veredicto: CUMPLE.**

### 5. Hábito de otro usuario

> Marcar un hábito de otro usuario responde 404 y no guarda nada.

**Comando:** con la sesión y el token CSRF válidos de una segunda cuenta, peticiones contra un hábito de la primera, contando las marcas antes y después.

**Exit code:** 0.

```
DELETE ajeno 404, PUT ajeno 404     marcas del hábito: 1 antes y 1 después
PUT ajeno sobre el hábito sin marcas: 404, marcas 0
PUT 999999, abc, -1 y 99999999999999999999: 404
```

El hábito ajeno tampoco aparece en el Today de la segunda cuenta.

**Veredicto: CUMPLE.**

### 6. CSRF por la IP de la wifi

> Una petición de marcar sin token CSRF, enviada por la IP de la wifi, responde 419. Desde la interfaz, por la misma IP, funciona.

**Comandos:** `agent-browser` en `http://192.168.0.18:8002` (`isSecureContext` es `false`), y `curl` sin token contra la aplicación real en `http://192.168.0.18:8000`.

**Exit code:** 0.

```
interfaz: marcar Streak 1, desmarcar Streak 0, crear un hábito funciona
misma sesión sin token:     PUT 419 | DELETE 419 | token falso 419 | POST /habits 419
marcas=0, hábitos creados sin token=0
aplicación real sin token:  PUT 419 | DELETE 419
con Sec-Fetch-Site cross-site o none, o con un Origin ajeno: 419
con Sec-Fetch-Site same-origin escrita a mano: 401 (observación 2)
```

La consola del navegador no mostró errores.

**Veredicto: CUMPLE.**

### 7. Pestaña del día anterior

> Una pestaña abierta el día anterior se recarga una sola vez al volver a ella y muestra el día de hoy.

**Comandos:** dos pestañas reales en `agent-browser`, que disparan `visibilitychange` al cambiar entre ellas, contando las líneas `GET /` del registro de Apache. Se probó de dos formas: con una medianoche real (cuenta en `Asia/Karachi`, pestaña abierta a las 18:32 UTC y recuperada a las 19:01 UTC, sin tocar ningún reloj) y con el paso del día simulado por la IP de la wifi.

**Exit code:** 0.

```
medianoche real, al volver:       today 2026-12-28, nav "reload", GET / de 22 a 23
medianoche real, volver otra vez: GET / = 23
simulado, volver el mismo día:    sin recarga, GET / = 16
simulado, volver al día siguiente: today 2026-12-28, GET / = 17; volver otra vez, 17
```

**Caso límite:** con un reloj siempre adelantado, entrar produce la carga y una sola recarga (de 17 a 19, igual cuatro segundos después). **Caso de error:** con la sesión borrada, volver a la pestaña vieja lleva a `/login`. No se ha probado en el móvil la recuperación de una pestaña descartada por el navegador.

**Veredicto: CUMPLE.**

### 8. Datos de ejemplo

> El comando de datos de ejemplo crea el usuario de demostración, no duplica nada al repetirlo y se niega a funcionar fuera del entorno local.

**Comando:** `php artisan db:seed --force` en `verify-s2`, con contraseñas de prueba, contando filas y comparando un resumen del contenido.

**Exit code:** 1 fuera de local y sin contraseña (esperado); 0 las dos veces en local.

```
production, testing, staging: The demo data is only for the local environment.  u=2 h=3 c=6, sin cambios
sin DEMO_PASSWORD o sin PERF_PASSWORD: Set ... in .env before seeding.          sin cambios
primera vez: demo@example.com created. perf@example.com created.               u=4 h=28 c=19110
segunda vez, con otras contraseñas: already exists: left as it is.             u=4 h=28 c=19110, mismo resumen
```

La cuenta de demostración entra y muestra en Today cuatro hábitos con racha y sin marcar; el quinto, de lunes, miércoles y viernes, no toca en domingo.

**Veredicto: CUMPLE.**

### 9. Copia y restauración

> Una copia de la base de datos se restaura en otra base y contiene los mismos hábitos y marcas.

**Comandos:** `docker compose exec mysql db-backup`, `db-restore <copia> habit_tracker_test` y la suma SHA-256 de cada tabla en las dos bases, antes y después.

**Exit code:** 0.

```
antes de restaurar (control): las cuatro tablas DISTINTO
users:             real=3      tests=3      IGUAL
habits:            real=26     tests=26     IGUAL
habit_frequencies: real=26     tests=26     IGUAL
completions:       real=19104  tests=19104  IGUAL
```

**Caso de error:** un fichero que no existe, la base `mysql` como destino, una llamada sin destino y una ruta con `..` terminan con 1, y las sumas no cambian. **Caso límite:** un hábito llamado «Café ñ» con un emoji, copiado desde la base de tests, borrado y restaurado, conserva los mismos bytes. No se ha probado restaurar sobre la base real. El rechazo de una copia incompleta tampoco se ha probado, porque exigía crear un fichero en `backups/`, fuera de las rutas en las que VERIFY puede escribir.

**Veredicto: CUMPLE.**

### 10. Móvil

> Diego confirma que crea y marca un hábito desde su móvil.

**Comando:** no lo hay; se preguntó a Diego en esta sesión, indicando el commit `081049b`, porque la tarjeta había cambiado desde la confirmación del primer ciclo.

**Respuesta de Diego:** «Sí, con la versión actual».

Como apoyo, en la base real su cuenta tenía después 2 hábitos y 2 marcas, con el último hábito creado el 2026-12-27 a las 18:38 UTC, durante esta sesión, y una marca de ese día.

**Veredicto: CUMPLE** (por confirmación de Diego).

### Rendimiento 1

> Today y la acción de marcar responden con un p95 de 800 ms o menos cada una, con el usuario de medida (20 hábitos). Se mide con el comando de rendimiento: 20 peticiones separadas 3 segundos por cada una.

**Comando:** `docker compose exec app npm run perf`, tres veces seguidas y sin servidores de prueba levantados. Antes de medir se fijó que solo cumpliría si las tres tiradas quedaban en 800 ms o menos.

**Exit code:** 0 las tres.

```
19:20  Today  mediana 196 ms  p95 251 ms    marcar  mediana 133 ms  p95 150 ms
19:22  Today  mediana 193 ms  p95 231 ms    marcar  mediana 114 ms  p95 122 ms
19:24  Today  mediana 189 ms  p95 232 ms    marcar  mediana 113 ms  p95 145 ms
```

La cuenta de medida tiene 20 hábitos. Los recuentos de la base real eran los mismos antes y después. **Caso de error:** `npm run perf -- /no-existe` termina con 1 («respondió 404: solo se mide una respuesta 200»). Los tiempos son mucho menores que en el primer ciclo (p95 de Today entre 779 y 799 ms) y no se ha averiguado por qué, así que el riesgo anotado para el sprint 3 no se puede dar por resuelto.

**Veredicto: CUMPLE.**

### Rendimiento 2

> Today hace 8 consultas o menos, y las mismas con 1 hábito que con 20, comprobado con un test.

**Comandos:** `php artisan test --filter='test_today_uses_at_most_8_queries'` y un recuento propio en `tinker` con el registro de consultas.

**Exit code:** 0.

```
test:    1 passed (5 assertions)
propio:  0, 1, 20 (con 3 años de marcas) y 50 hábitos: status=200 consultas=5 en todos
```

El test usa la sesión en la base, cuenta la petición completa, compara 1 hábito con 20 y exige 8 o menos. Sus hábitos no tienen marcas; el recuento propio cubre el caso con marcas. El recuento propio fija el usuario sin consultarlo, así que en la aplicación son unas 6.

**Veredicto: CUMPLE.**

## Observaciones para Diego

1. **Servidor lento.** Si el servidor tarda más de 10 segundos, la pantalla dice «Could not save» y desmarca el botón, pero la marca se guarda igualmente y aparece al recargar. No es un fallo del servidor, así que no rompe el criterio 3, y volver a tocar no duplica nada. Si se quiere que la pantalla no contradiga a la base en ese caso, sería un ticket nuevo.
2. **Cabecera `Sec-Fetch-Site`.** Laravel 13 no pide el token CSRF a una petición con `Sec-Fetch-Site: same-origin`. Se ha comprobado en el código del framework y con `curl`. El navegador, por la IP de la wifi, recibe 419 sin token, y una página de otro origen no puede escribir esa cabecera. El criterio 6 se da por cumplido en ese sentido.

## Efectos de la verificación

- En `backups/` quedan dos copias nuevas, fuera de Git. `habit_tracker-2026-12-27_183212Z.sql` es una copia de la base real. `habit_tracker_test-2026-12-27_183154Z.sql` contiene solo datos inventados de las pruebas y se puede borrar.
- La base de tests tuvo una copia de los datos reales entre la restauración y la ejecución final de la suite. Al terminar no tiene usuarios, hábitos ni marcas.
- `npm run perf` marcó y desmarcó un hábito de la cuenta de medida en la base real y creó sesiones.
- Se enviaron peticiones sin token a la aplicación real; ninguna escribió marcas.
- Los errores 500 provocados a propósito quedan en `storage/logs/laravel.log`, porque el servidor temporal comparte la carpeta del proyecto.
- El servidor temporal se detuvo y se eliminó, y los navegadores se cerraron. El hook no bloqueó ninguna orden.

Resultado: PASA
