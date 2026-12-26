# Verificación del sprint 1

- **Commit verificado:** `674bcecf544192e0486d25c17e64cf57200c6e38`
- **Fecha:** 2026-12-26
- **Ciclo:** primero de este sprint. No existía `docs/verify/sprint-1-nocturno.md`, así que no había criterios pendientes por los que empezar.

## Cómo se ha probado

Los comandos de comprobación se ejecutaron tal como los define el proyecto. Para las pruebas en vivo se levantaron tres servidores temporales con `docker compose run`, conectados a la base `habit_tracker_test` con su usuario, en los puertos 8001, 8002 y 8003 del ordenador. Así no se ha creado ninguna cuenta en la base de uso diario: una consulta de solo lectura confirma que tiene 0 cuentas con email `verify-*`. Las órdenes que borran tablas se probaron contra un MySQL desechable. Los cuatro contenedores temporales se pararon al terminar.

Quedan en Mailpit los correos enviados a direcciones `verify-*@example.com`. No se han borrado.

## Criterios

### 1. Comprobaciones y cobertura

> Los cuatro comandos de comprobación terminan con código 0, y la cobertura de PHP es del 80 % o más.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** 0 en los cuatro.

```
lint:      PASS ... 29 files (Pint), ESLint sin avisos
typecheck: [OK] No errors (PHPStan), tsc sin salida
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
test:      Tests: 35 passed (115 assertions) / Total: 100.0 % / node: pass 2, fail 0
```

**Caso límite y de error:** `php artisan test --coverage --min=80 --filter=TodayTest` termina con 1 (`Total: 48.4 %`, `FAIL Code coverage below expected`), así que el umbral del 80 % se aplica de verdad. ESLint con `const unused = 1;` por la entrada estándar termina con 1 (`no-unused-vars`). No se introdujeron errores en ficheros para PHPStan ni Pint, porque en VERIFY no se toca el código.

**Veredicto: CUMPLE.**

### 2. Registro, correo, enlace y Today

> Un visitante se registra, recibe el correo en Mailpit, abre el enlace y llega a Today vacía. Antes de verificar, Today no se puede abrir.

**Comando:** recorrido con `agent-browser` a 390×844 contra `http://localhost:8001`, y consulta a la API de Mailpit.

**Exit code:** 0.

```
GET / sin sesión                       acaba en /login
registro con el teclado                acaba en /email/verify
/, /?verified=1, /login, /register     sin verificar, acaban en /email/verify
Mailpit: messages_count 1, "Verify your email address"
enlace del correo                      acaba en /, "Today" y "No habits yet"
email_verified_at                      2026-12-26 20:39:26
```

**Casos de error:** el enlace con un carácter añadido muestra «This link does not work». El enlace de otra cuenta responde 403 con la misma explicación y esa cuenta sigue sin verificar. El enlace abierto sin sesión pide entrar y, tras hacerlo, vuelve al enlace. La caducidad la cubre `test_an_expired_link_is_rejected_with_an_explanation`, que avanza 61 minutos y comprueba que la cuenta no queda verificada.

**Caso límite:** abrir el enlace por segunda vez no da error y sigue en Today.

**Veredicto: CUMPLE.** Ver el hallazgo 1 sobre Mailpit caído.

### 3. Zona horaria

> La cuenta guarda la zona horaria del navegador, y un registro sin zona válida se rechaza con un mensaje.

**Comandos:** registro con `agent-browser` y lectura con `php artisan tinker`; envíos directos con un cliente HTTP en PHP dentro del servidor temporal.

**Exit code:** 0.

```
navegador en Europe/Madrid             se guarda Europe/Madrid
zona del navegador simulada            se guarda Asia/Tokyo
sin campo, vacía, Mars/Olympus, europe/madrid, +02:00:
  302 /register :: We could not detect your time zone. ...
timezone[]=x:
  302 /register :: The timezone field must be a string.
cuentas con zona rechazada: 0
```

La variable `TZ` no cambió la zona de Chrome en Windows. Para comprobar que el valor sale del navegador y no está fijo, se sustituyó `Intl.DateTimeFormat().resolvedOptions()` en la página y se volvió a cargar `forms.js`; el campo y la cuenta recogieron `Asia/Tokyo`. El caso límite de un nombre antiguo (`Asia/Calcutta`) lo cubre `test_old_time_zone_names_are_accepted`.

**Veredicto: CUMPLE.**

### 4. Cabecera Host falsa

> Con una cabecera Host falsa en el registro, el enlace del correo empieza por `http://localhost:8000`.

**Comando:** registro y reenvío contra el servidor temporal con `Host`, `X-Forwarded-Host` y `Forwarded` apuntando a `evil.example`; lectura de los dos correos con la API de Mailpit.

**Exit code:** 0.

```
registro con Host falso: 302 /
reenvio con Host falso: 302
  URL en correo: http://localhost:8000
  URL en correo: http://localhost:8000/email/verify/5/...
  contiene evil.example: no          (en los dos correos)
enlace con origen localhost:8000: 302 /
verify-host verificado: true
```

El último paso muestra que la firma del enlace es válida para el origen `http://localhost:8000`, y no solo que el texto empiece así. El caso de error es el propio Host falso, y el límite, el reenvío.

**Veredicto: CUMPLE.**

### 5. Límite de intentos

> El sexto intento de entrada en un minuto, tras cinco fallos, se rechaza aunque la contraseña sea correcta.

**Comando:** cinco entradas fallidas y una correcta contra el servidor temporal, con variantes.

**Exit code:** 0.

```
fallo 1 a 5: 302 /login These credentials do not match our records.
sexto, contrasena correcta: 302 /login Too many login attempts. Please try again in 53 seconds.
otra sesion sin cookies / email en mayusculas / email con espacios / X-Forwarded-For falso:
  302 /login Too many login attempts.
limite (4 fallos y quinto correcto): 302 /
pasados 61 s: 302 /
```

No se probaron intentos simultáneos, que el criterio no menciona.

**Veredicto: CUMPLE.**

### 6. Base real protegida

> El usuario de MySQL de los tests recibe un error de permisos al leer la base real, y `php artisan migrate:fresh` se niega a ejecutarse contra ella.

**Comandos:** consultas con `tinker` como `habit_tracker_test` contra `habit_tracker`; `migrate:fresh --force` contra un MySQL desechable (en memoria) cuya base se llama `habit_tracker`, comprobando antes el nombre del servidor conectado.

**Exit code:** la secuencia termina con 0; cada orden destructiva, con 1.

```
show grants: USAGE ON *.* y ALL PRIVILEGES ON habit_tracker_test.*
select count(*) from habit_tracker.users: 1142 SELECT command denied
use habit_tracker: 1044 Access denied
drop table habit_tracker.verify_no_existe: 1142 DROP command denied

hostname conectado: verify-s1-mysql
migrate:fresh, db:wipe, migrate:refresh, migrate:reset:
  WARN This command is prohibited from running in this environment. / exit 1
centinela existe: true
```

La configuración de la aplicación en uso apunta a `habit_tracker`, con `env=local` y `debug=false`. El test `DatabaseIsolationTest` cubre el permiso de lectura y `db:wipe`, pero no `migrate:fresh`; por eso se ejecutó la orden real.

**Veredicto: CUMPLE.**

### 7. Ficheros sensibles por la wifi

> Por la IP de la wifi, `/.env`, `/.git/config` y `/composer.json` no devuelven su contenido.

**Comando:** `curl` a `http://192.168.0.18:8000` para cada ruta, mostrando solo el código y el número de marcas de contenido, con fallo si no es 404 sin marcas.

**Exit code:** 0.

```
/.env 404 marcas=0
/.git/config 404 marcas=0
/composer.json 404 marcas=0
```

**Casos límite y de error:** `/composer.lock`, `/.env.example`, `/.git/HEAD`, `/compose.yaml`, `/vendor/autoload.php`, `/%2eenv`, `/%2egit/config`, `/..%2f.env`, `/public/../.env` y `/index.php/../.env` responden 404; `/../.env` y `/../composer.json`, 400; `/storage/logs/laravel.log`, 403. Ninguna contiene marcas. Como control, `/login` y `/css/app.css` responden 200. Las peticiones salieron del propio ordenador hacia su IP de la wifi.

**Veredicto: CUMPLE.**

### 8. Móvil

> Diego confirma que entra y sale desde su móvil por la wifi.

**Comprobación:** pregunta directa a Diego durante esta verificación, sobre el commit `674bcec`. No tiene comando ni exit code.

**Respuesta de Diego:** «Sí, probado ahora».

**Caso límite y de error:** no se han probado desde el móvil.

**Veredicto: CUMPLE**, por confirmación de Diego.

### 9. Tiempo de la pantalla de entrada

> La pantalla de entrada responde con un p95 de 800 ms o menos. Se mide con el comando de rendimiento: contenedores arrancados y 20 peticiones separadas 3 segundos, contra `http://localhost` dentro de `app`.

**Comando:** `docker compose exec app npm run perf -- /login`

**Exit code:** 0.

```
http://localhost/login  mediana 475 ms  p95 633 ms
```

El comando no falla por sí solo al pasar de 800 ms; el umbral se ha comparado a mano (633 ≤ 800). **Caso de error:** `perf -- /` responde 302 y el comando termina con 1 («solo se mide una respuesta 200»). **Caso límite:** el cálculo del p95 (la segunda peor de 20) lo cubre `tests/js/stats.test.js`. Es una sola tanda.

**Veredicto: CUMPLE.**

### 10. Duración de los tests

> `docker compose run --rm app npm run test` tarda 60 segundos o menos con MySQL ya arrancado, medido con `time`.

**Comando:** `time (docker compose run --rm app npm run test)`, dos veces.

**Exit code:** 0.

```
primera: real 0m40.467s
segunda: real 0m40.710s
```

El caso límite con MySQL parado queda fuera del criterio y no se probó, para no detener la base de uso diario.

**Veredicto: CUMPLE.**

## Interfaz

En el registro, el tabulador recorre email, contraseña, repetición, botón y enlace en ese orden, con un contorno de 3 px. A 390 px no hay desplazamiento horizontal en el registro ni en Today. El modo oscuro cambia los colores. El envío del formulario de entrada desactiva el botón y muestra «Logging in…». La consola no mostró errores. El contraste no se ha medido en esta verificación, y ningún criterio del sprint lo pide.

## Hallazgos que no cambian el resultado

### Hallazgo 1: con el correo caído, el registro da un 500 y la cuenta queda creada

Ya figura como pendiente en `.workflow/STATE.md`. Se ha reproducido.

Pasos:

1. `docker compose run -d --rm --no-deps --name verify-s1-c -p 127.0.0.1:8003:80 -e DB_DATABASE=habit_tracker_test -e DB_USERNAME=habit_tracker_test -e APP_URL=http://localhost:8003 -e MAIL_HOST=verify-sin-correo app`
2. Abrir `http://localhost:8003/register` y registrarse con `verify-nomail@example.com`.
3. Se ve la página «500 Server Error», y `User::where('email', 'verify-nomail@example.com')->count()` devuelve 1.
4. `docker stop verify-s1-c`.

**Ticket propuesto para BUILD:** «Registro con el servidor de correo caído». Un fallo al enviar el correo no debe mostrar un 500; la persona debe saber que la cuenta existe, que el correo no salió y cómo pedir otro. Debe quedar cubierto por un test.

### Hallazgo 2: dos comportamientos sin test automático

Ningún test cubre `migrate:fresh` contra la base real ni que `forms.js` rellene la zona horaria del navegador. Los dos se han comprobado a mano en esta verificación. **Ticket propuesto para BUILD:** «Cubrir con tests la negativa de `migrate:fresh` y la captura de la zona horaria».

## Resumen

Los diez criterios del sprint 1 cumplen. El criterio 8 descansa en la confirmación de Diego.

Resultado: PASA
