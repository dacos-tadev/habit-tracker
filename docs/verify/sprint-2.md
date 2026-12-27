# Verificación del sprint 2

- **Commit verificado:** `a12290054e0f8d6240f29868e5681b7df251622d`
- **Fecha:** 2026-12-27
- **Ciclo:** primero de este sprint. No existe `docs/verify/sprint-2-nocturno.md`, así que no había criterios pendientes por los que empezar. Se han comprobado todos.

## Resumen

Falla un criterio, el primero, por un caso límite: con un nombre válido y largo sin espacios, el botón de marcar queda fuera de la pantalla. Los demás criterios cumplen. El p95 de Today cumple con muy poco margen (779 a 799 ms sobre un límite de 800).

## Cómo se ha probado

Las cuatro comprobaciones se ejecutaron tal como las define el proyecto. Para las pruebas en vivo se levantó un servidor temporal (`verify-s2`) contra `habit_tracker_test` con su usuario, publicado en `127.0.0.1:8001` y en `192.168.0.18:8002` (la IP de la wifi). Antes de escribir nada se comprobó que Apache usaba esa base. La interfaz se probó con `agent-browser` a 390×844. Los códigos de salida de las pruebas de navegador solo indican que las órdenes se ejecutaron: el veredicto sale de los valores que muestran las salidas.

## Criterios

### 0. Comprobaciones (común a todos los sprints)

> Los cuatro comandos de comprobación de `PROJECT.md` terminan con código 0.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** 0 en los cuatro.

```
lint:      PASS ... 41 files
typecheck: [OK] No errors
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
test:      Tests: 88 passed (254 assertions) / Total: 100.0 % / node: pass 21, fail 0
```

El `lint` se repitió al final, con el script de prueba ya en `docs/verify/`, y terminó con 0.

**Veredicto: CUMPLE.**

### 1. Crear un hábito

> Con el botón "+" y solo un nombre se crea un hábito que aparece en Today sin marcar y con racha 0.

**Comando:** `agent-browser` contra `http://127.0.0.1:8001`: botón "New habit", campo "Name", botón "Add habit" y lectura de las tarjetas.

**Exit code:** 0.

```
[["Read","false","Streak 0 · Best 0"]]
nombre en blanco:        The name field is required.
101 caracteres:          422 The name field must not be greater than 100 characters.
100 caracteres (ñ):      len 100, pressed false, Streak 0 · Best 0
                         ancho de pantalla 390, ancho de la página 1209
```

El caso principal y el de error funcionan. Falla el caso límite: con 100 caracteres sin espacios, que la aplicación admite, la tarjeta se ensancha y el botón de marcar queda entre x=1145 y x=1193 en una pantalla de 390 px. En escritorio, a 1280 px, también queda fuera (x=1529). La captura está en `docs/verify/sprint-2-nombre-largo.png`.

No hace falta llegar a 100 caracteres:

```
a 390 px: 24 sin espacios cabe; 28 desborda (botón termina en x=409); 40, en x=540
a 320 px: 20 ya desborda (x=322)
una dirección web de 39 caracteres desborda en los dos anchos
100 caracteres con espacios: no desborda
```

`docs/PROJECT.md` pide que cada tarjeta tenga siempre visible el botón para marcar, y ese documento manda si algo se contradice. Ningún test cubre este caso. La frase literal del criterio se cumple con un nombre corto; el veredicto de fallo es un juicio de esta verificación sobre el caso límite, y Diego puede decidir que un nombre así queda fuera del criterio.

**Pasos para reproducir:**

1. Entrar en la aplicación desde el móvil o con la ventana a 390 px.
2. Pulsar "+", escribir 40 caracteres sin espacios y pulsar "Add habit".
3. En Today, el botón de marcar no se ve sin desplazar la página en horizontal.

**Ticket propuesto para BUILD:** «Un nombre largo sin espacios no puede sacar el botón de marcar de la pantalla». Aceptación: con un nombre de 100 caracteres sin espacios, a 320, 390 y 1280 px, no hay desplazamiento horizontal y el botón y las rachas se ven; la comprobación queda repetible.

**Veredicto: FALLA.**

### 2. Marcar y desmarcar

> Un toque marca el hábito y sube la racha sin recargar la página; otro lo desmarca y la baja.

**Comando:** `agent-browser click` sobre el botón, con una variable puesta en `window` para detectar recargas.

**Exit code:** 0.

```
antes:           marker sin-recarga, pressed false, Streak 0 · Best 0
tras toque 1:    marker sin-recarga, pressed true,  Streak 1 · Best 1
tras toque 2:    marker sin-recarga, pressed false, Streak 0 · Best 0
doble toque:     pressed true, Streak 1 · Best 1 (la segunda pulsación no deshace la marca)
tras recargar:   pressed true, Streak 1 · Best 1
teclado (Space): pressed false, Streak 0 · Best 0
```

**Caso de error:** marcar ayer o mañana por HTTP responde 422 y no cambia nada. **Caso límite:** el doble toque y el teclado, arriba. El test `tests/js/completion.test.js` mide el doble toque y el cambio inmediato del botón.

**Veredicto: CUMPLE.**

### 3. Fallo del servidor al marcar

> Si el servidor falla al marcar, el botón vuelve a su estado y aparece un mensaje.

**Comando:** en la base de tests se renombró la tabla `completions` para provocar un 500 real, se pulsó el botón y se restauró la tabla. Además, `agent-browser set offline on`.

**Exit code:** 0.

```
500 al marcar:    pressed false, Streak 0 · Best 0, "Could not save. Check your connection and try again."
reintento:        pressed true,  Streak 1 · Best 1, sin mensaje
500 al desmarcar: pressed true,  Streak 1 · Best 1, mismo mensaje
sin red:          pressed true,  mismo mensaje, la marca sigue guardada
```

El mensaje se ve (`display: block`) y no tapa el botón: el aviso empieza en y=192 y el botón ocupa de 112 a 160. El 422 se muestra con el texto del servidor, cubierto por `tests/js/request.test.js`.

**Veredicto: CUMPLE.**

### 4. Racha de 5 días

> Con 5 días seguidos hechos y hoy pendiente, la racha actual es 5. Al día siguiente sin marcar es 0, y la mejor sigue en 5.

**Comando:** dos hábitos reales en la base de tests (uno hecho hasta ayer y otro hasta anteayer) leídos en Today, y el controlador de Today ejecutado con el reloj simulado en `tinker`.

**Exit code:** 0.

```
Hasta ayer      / Streak 5 · Best 5
Hasta anteayer  / Streak 0 · Best 5
marcar el primero: Streak 6 · Best 6
2026-03-06 00:00 Madrid: actual=5 mejor=5
2026-03-06 23:59 Madrid: actual=5 mejor=5
2026-03-07 00:00 Madrid: actual=0 mejor=5
2026-03-20 13:00 Madrid: actual=0 mejor=5
```

**Caso de error:** intentar rellenar ayer responde 422 «This day can no longer be marked», así que la racha no se puede recuperar por esa vía. **Caso límite:** la medianoche de Madrid, arriba; los tests de `StreaksTest` cubren además el cambio de mes y de año, el 29 de febrero y los cambios de hora.

**Veredicto: CUMPLE.**

### 5. Hábito de otro usuario

> Marcar un hábito de otro usuario responde 404 y no guarda nada.

**Comando:** con la sesión y el token CSRF válidos de `verify-b`, peticiones contra el hábito 69 de `verify-a`, contando las marcas antes y después.

**Exit code:** 0.

```
PUT /habits/69/completions/2026-12-27     404    marcas del hábito 69: 0
DELETE /habits/69/completions/2026-12-27  404    marcas del hábito 69: 1 (la que ya tenía)
PUT /habits/999999/...                    404
PUT /habits/abc/...                       404
```

El hábito ajeno tampoco aparece en el Today de `verify-b`.

**Veredicto: CUMPLE.**

### 6. CSRF por la IP de la wifi

> Una petición de marcar sin token CSRF, enviada por la IP de la wifi, responde 419. Desde la interfaz, por la misma IP, funciona.

**Comandos:** `agent-browser` en `http://192.168.0.18:8002` (`isSecureContext` es `false`), y `curl` sin token contra la aplicación real en `http://192.168.0.18:8000`.

**Exit code:** 0.

```
interfaz, marcar:    antes=5, tras marcar=6, Streak 1
interfaz, desmarcar: tras desmarcar=5, Streak 0
misma sesión sin token:      PUT 419 | DELETE 419
token falso:                 PUT 419
POST /habits sin _token:     419 (habitos creados=0)
aplicación real sin token:   PUT 419 | DELETE 419
```

La consola del navegador no mostró errores.

**Veredicto: CUMPLE.**

### 7. Pestaña del día anterior

> Una pestaña abierta el día anterior se recarga una sola vez al volver a ella y muestra el día de hoy.

**Comando:** dos pestañas reales en `agent-browser`, que disparan `visibilitychange` al cambiar entre ellas. El paso del día se simuló: la página se abrió con la cuenta en `Pacific/Pago_Pago` (día 27), después la cuenta pasó a `Pacific/Kiritimati` (día 28) y el reloj de la página se adelantó 24 horas. Las recargas se contaron en las líneas `GET /` del log de Apache.

**Exit code:** 0.

```
volver el mismo día:     today 2026-12-27, marca de la pestaña intacta, GET / = 13 (sin recarga)
volver al día siguiente: today 2026-12-28, nav "reload", GET / = 14 (una recarga)
volver otra vez:         GET / = 14
```

**Caso límite:** con un reloj siempre adelantado (`--init-script docs/verify/sprint-2-reloj-adelantado.js`), cada carga produce una sola recarga y se detiene (de 14 a 16 y de 16 a 18, estable tras 4 y 5 segundos). **Caso de error:** con las sesiones borradas, volver a la pestaña vieja lleva a `/login`. `tests/js/day.test.js` comprueba lo mismo con un DOM simulado.

No se ha esperado a una medianoche real ni se ha probado en el móvil la recuperación de una pestaña descartada por el navegador.

**Veredicto: CUMPLE.**

### 8. Datos de ejemplo

> El comando de datos de ejemplo crea el usuario de demostración, no duplica nada al repetirlo y se niega a funcionar fuera del entorno local.

**Comando:** `php artisan db:seed --force` en `verify-s2`, con las contraseñas pasadas por `docker exec -e`, contando usuarios, hábitos y marcas.

**Exit code:** 1 fuera de local y sin contraseña (esperado); 0 las dos veces en local.

```
production, testing, staging: "The demo data is only for the local environment."  u=3 h=4 c=17 (sin cambios)
sin PERF_PASSWORD:            "Set PERF_PASSWORD in .env before seeding."         u=3 h=4 c=17
primera vez:                  demo@example.com created. perf@example.com created. u=5 h=29 c=19121
segunda vez:                  already exists: left as it is.                      u=5 h=29 c=19121
```

Las cuentas que ya existían no cambiaron. Sin `--force`, en `production` Laravel cancela antes (`Command cancelled`, exit 1).

**Veredicto: CUMPLE.**

### 9. Copia y restauración

> Una copia de la base de datos se restaura en otra base y contiene los mismos hábitos y marcas.

**Comandos:** `docker compose exec mysql db-backup`, `db-restore <copia> habit_tracker_test` y la suma SHA-256 de cada tabla en las dos bases, antes y después.

**Exit code:** 0.

```
antes de restaurar (control): las cuatro tablas DISTINTO (base de tests vacía)
users:             real=3      tests=3      IGUAL
habits:            real=26     tests=26     IGUAL
habit_frequencies: real=26     tests=26     IGUAL
completions:       real=19104  tests=19104  IGUAL
```

**Caso de error:** un fichero que no existe, la base `mysql` como destino y una llamada sin destino terminan con 1, y las sumas siguen iguales. **Caso límite:** un hábito llamado «Café ñ» con un emoji, copiado desde la base de tests, borrado y restaurado, conserva los mismos bytes (`436166C3A920C3B120F09F8F83`). No se ha probado restaurar sobre la base real ni una copia incompleta.

**Veredicto: CUMPLE.**

### 10. Móvil

> Diego confirma que crea y marca un hábito desde su móvil.

**Comando:** no lo hay; se preguntó a Diego en esta sesión de VERIFY, indicando el commit.

**Respuesta de Diego:** «Sí, creé y marqué».

**Caso límite:** en la base real, su cuenta tenía en el momento de la comprobación 1 hábito y ninguna marca, compatible con haber marcado y desmarcado. No es una prueba independiente.

**Veredicto: CUMPLE** (por confirmación de Diego).

### Rendimiento 1

> Today y la acción de marcar responden con un p95 de 800 ms o menos cada una, con el usuario de medida (20 hábitos). Se mide con el comando de rendimiento: 20 peticiones separadas 3 segundos por cada una.

**Comando:** `docker compose exec -T app npm run perf`, tres veces seguidas y sin otros servidores de prueba levantados. Antes de repetir se fijó que solo cumpliría si las tres tiradas quedaban en 800 ms o menos.

**Exit code:** 0 las tres.

```
17:46  Today  mediana 620 ms  p95 799 ms    marcar  mediana 381 ms  p95 428 ms
17:49  Today  mediana 622 ms  p95 779 ms    marcar  mediana 383 ms  p95 418 ms
17:51  Today  mediana 632 ms  p95 781 ms    marcar  mediana 375 ms  p95 435 ms
```

La cuenta de medida de la base real tiene 20 hábitos y 18.626 marcas. **Caso de error:** el comando se detiene si una respuesta no es 200, según el código de `scripts/perf.js`; no se ha provocado.

**Aviso:** el margen de Today es de 1 a 21 ms. Con la máquina más cargada, o con lo que añadan los siguientes sprints, puede dejar de cumplir.

**Veredicto: CUMPLE.**

### Rendimiento 2

> Today hace 8 consultas o menos, y las mismas con 1 hábito que con 20, comprobado con un test.

**Comandos:** `php artisan test --filter="test_today_uses_at_most_8_queries"` y un recuento propio en `tinker` con el registro de consultas y sesión en base de datos.

**Exit code:** 0.

```
test:    1 passed (5 assertions)
propio:  0, 1, 20 (con 3 años de marcas) y 50 hábitos: consultas=5 en todos
```

El test usa la sesión en la base y cuenta la petición completa. El recuento propio fija el usuario sin consultarlo, por lo que equivale a 6 en la aplicación. El test crea hábitos sin marcas; el recuento propio cubre el caso con marcas.

**Veredicto: CUMPLE.**

## Efectos de la verificación

- En `backups/` quedan dos copias nuevas, fuera de Git. `habit_tracker-2026-12-27_170402Z.sql` es una copia de la base real. `habit_tracker_test-2026-12-27_170446Z.sql` se hizo cuando la base de tests contenía una copia de la real (incluye las cuentas y sus contraseñas cifradas) y conviene que Diego la borre.
- `npm run perf` marcó y desmarcó un hábito de la cuenta de medida en la base real y creó sesiones. El total de marcas sigue en 19.104.
- Se enviaron un PUT y un DELETE sin token a la aplicación real; respondieron 419.
- Los errores 500 provocados a propósito quedan en `storage/logs/laravel.log`, porque el servidor temporal comparte la carpeta del proyecto.
- El servidor temporal y los navegadores se cerraron. La suite se ejecutó de nuevo (88 tests y 21 de Node, exit 0) y la base de tests quedó sin usuarios, hábitos ni marcas.
- El hook bloqueó cuatro órdenes: registros en `/tmp` (se sustituyó por tuberías sin ficheros), la orden `eval` de `agent-browser` dentro de una sustitución de la shell (se ejecutó directa, como pedía el mensaje), un `rm` del script de prueba (el fichero se conserva, con `/* global window */` para que no rompa el lint) y un `sed -i` sobre este informe (se reescribió con `cat`).

Resultado: FALLA
