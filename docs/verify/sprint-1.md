# Verificación del sprint 1

- **Commit verificado:** `ba348b03b1384e7a5311e410a32f1e61913bcd31`
- **Fecha:** 2026-12-26
- **Ciclo:** segundo de este sprint. El primero, sobre `674bcec`, pasó; su informe queda en el historial de Git (commit `6a58ae8`). No existe `docs/verify/sprint-1-nocturno.md`, así que no había criterios pendientes por los que empezar. Se han comprobado los diez.

## Cómo se ha probado

Las cuatro comprobaciones se ejecutaron tal como las define el proyecto. Para las pruebas en vivo se levantaron tres servidores temporales con Apache (`verify-s1-a`, `-b` y `-c`, puertos 8001 a 8003, solo en `127.0.0.1`) contra `habit_tracker_test` con su usuario. Antes de registrar nada se comprobó que Apache escribía en esa base: tres peticiones a `/login` pasaron las sesiones de 0 a 3. Las órdenes que borran tablas se lanzaron solo contra un MySQL desechable en memoria. Los cuatro contenedores se pararon al terminar.

Efectos que han quedado y no se han borrado: correos a `verify-*@example.com` en Mailpit; errores de correo provocados en `storage/logs/laravel.log`, porque los servidores temporales comparten la carpeta del proyecto; y, en la base de uso diario, sesiones anónimas por las peticiones a `/login` y un intento de entrada fallido con `verify-nadie@example.com`. Esa base tiene 0 cuentas `verify-*`.

## Criterios

### 1. Comprobaciones y cobertura

> Los cuatro comandos de comprobación terminan con código 0, y la cobertura de PHP es del 80 % o más.

**Comandos:** `docker compose run --rm app npm run lint`, y lo mismo con `typecheck`, `test` y `audit`.

**Exit code:** 0 en los cuatro.

```
lint:      PASS ... 24 files
typecheck: [OK] No errors
audit:     No security vulnerability advisories found. / found 0 vulnerabilities
test:      Tests: 40 passed (131 assertions) / Total: 100.0 % / node: pass 3, fail 0
```

**Caso de error:** `php artisan test --coverage --min=80 --filter=TodayTest` termina con 1 (`Total: 41.7 %`, `FAIL Code coverage below expected`), así que el umbral se aplica. ESLint con `const unused = 1;` por la entrada estándar termina con 1 (`no-unused-vars`). No se ha provocado un error en Pint, PHPStan, `tsc` ni `audit`: en VERIFY no se crean ficheros de código, y `pint --test` por la entrada estándar devolvió 0 con código mal formateado, así que no sirve de prueba.

**Límite de la medida:** `phpunit.xml` solo cuenta la cobertura de `app/`. `routes/`, `bootstrap/` y `config/` quedan fuera.

**Veredicto: CUMPLE.**

### 2. Registro, correo, enlace y Today

> Un visitante se registra, recibe el correo en Mailpit, abre el enlace y llega a Today vacía. Antes de verificar, Today no se puede abrir.

**Comando:** recorrido con `agent-browser` a 390×844 contra `http://localhost:8001` y consulta a la API de Mailpit.

**Exit code:** 0.

```
GET / sin sesión                                          queda en /login
/, /?verified=1, /login, /register sin verificar          quedan en /email/verify
Mailpit                                                   "Verify your email address"
enlace del correo                                         "Today" y "No habits yet"
verify-a@example.com zona=Europe/Madrid verificado=2026-12-26 21:26:08
```

**Caso de error:** el enlace con un carácter añadido muestra «This link does not work» y la cuenta sigue sin poder abrir Today. El enlace de otra cuenta responde 403 con la explicación. Sin sesión, pide entrar. Un registro sin token CSRF responde 419.

**Caso límite:** abrir el enlace por segunda vez lleva a Today sin error. La caducidad la cubre `test_an_expired_link_is_rejected_with_an_explanation`, que avanza 61 minutos.

**Veredicto: CUMPLE.**

### 3. Zona horaria

> La cuenta guarda la zona horaria del navegador, y un registro sin zona válida se rechaza con un mensaje.

**Comandos:** registro con `agent-browser`, lectura de la cuenta en la base de tests y envíos directos por HTTP desde `verify-s1-b`.

**Exit code:** 0.

```
campo timezone: "Europe/Madrid" / navegador: "Europe/Madrid"
verify-tokyo@example.com zona=Asia/Tokyo
sin campo, vacía, Mars/Olympus, europe/madrid, +02:00, CEST:
  302 /register :: We could not detect your time zone. Check that JavaScript is on, then reload the page.
array: 302 /register :: The timezone field must be a string.
nombre antiguo Asia/Calcutta: 302 /
```

Para ver que el valor sale del navegador, se sustituyó `Intl.DateTimeFormat().resolvedOptions()` en la página, se recargó `forms.js` y se envió el formulario: la cuenta guardó `Asia/Tokyo`. El test `tests/js/forms.test.js` comprueba lo mismo con un DOM simulado.

**Veredicto: CUMPLE.**

### 4. Cabecera Host falsa

> Con una cabecera Host falsa en el registro, el enlace del correo empieza por `http://localhost:8000`.

**Comando:** registro y reenvío contra `verify-s1-b` con `Host`, `X-Forwarded-Host`, `X-Forwarded-Proto` y `Forwarded` falsos; lectura de los dos correos.

**Exit code:** 0.

```
registro con Host falso: 302 /
reenvio con Host falso: 302
  URL en correo: http://localhost:8000/email/verify/5/...
  contiene evil.example: no                    (en los dos correos)
enlace con origen localhost:8000: 302 /
today verificado: 200
```

Las demás direcciones de los correos son el origen `http://localhost:8000` y las dos de `w3.org` de la cabecera HTML. El penúltimo paso muestra que la firma vale para ese origen. El reenvío es el caso límite y el Host falso, el de error.

**Veredicto: CUMPLE.**

### 5. Límite de intentos

> El sexto intento de entrada en un minuto, tras cinco fallos, se rechaza aunque la contraseña sea correcta.

**Comando:** cinco entradas fallidas y una correcta contra `verify-s1-b`, con variantes.

**Exit code:** 0.

```
fallo 1 a 5: 302 /login These credentials do not match our records.
sexto, contrasena correcta: 302 /login Too many login attempts. Please try again in 58 seconds.
  GET / tras el sexto: 302 /login
otra sesion sin cookies / email en mayusculas / con espacios / X-Forwarded-For falso:
  302 /login Too many login attempts.
limite, 4 fallos y quinto correcto: 302 /
pasados 61 s: 302 /
```

No se han probado intentos simultáneos, que el criterio no menciona.

**Veredicto: CUMPLE.**

### 6. Base real protegida

> El usuario de MySQL de los tests recibe un error de permisos al leer la base real, y `php artisan migrate:fresh` se niega a ejecutarse contra ella.

**Comandos:** consultas como `habit_tracker_test` contra `habit_tracker`; `migrate:fresh` y afines contra un MySQL desechable cuya base se llama `habit_tracker`, comprobando antes el nombre del servidor conectado. La aplicación en uso apunta a `habit_tracker` con `env=local`.

**Exit code:** la secuencia termina con 0; cada orden destructiva, con 1.

```
show grants: USAGE ON *.* y ALL PRIVILEGES ON habit_tracker_test.*
select count(*) from habit_tracker.users: 1142 SELECT command denied
use habit_tracker: 1044 Access denied
drop table habit_tracker.verify_no_existe: 1142 DROP command denied

hostname conectado: verify-s1-mysql
migrate:fresh (con y sin --force), db:wipe, migrate:refresh, migrate:reset, migrate:rollback:
  WARN  This command is prohibited from running in this environment.  / exit 1
centinela existe: true
```

`DatabaseIsolationTest` cubre ya el permiso de lectura, `db:wipe` y `migrate:fresh`.

**Veredicto: CUMPLE.**

### 7. Ficheros sensibles por la wifi

> Por la IP de la wifi, `/.env`, `/.git/config` y `/composer.json` no devuelven su contenido.

**Comando:** `curl --path-as-is` a `http://192.168.0.18:8000` para cada ruta, mostrando solo el código y el número de marcas de contenido.

**Exit code:** 0.

```
/.env 404 marcas=0
/.git/config 404 marcas=0
/composer.json 404 marcas=0
```

**Casos límite y de error:** `/composer.lock`, `/.env.example`, `/.git/HEAD`, `/compose.yaml`, `/Dockerfile`, `/phpunit.xml`, `/docs/SPEC.md`, los dos de `/vendor/`, `/.ENV`, `//.env` y las variantes con `%2e` y `..` dentro de la raíz responden 404; `/../.env` y `/../composer.json`, 400; `/storage/logs/laravel.log`, 403; `/.env/` redirige y acaba en 404. Ninguna contiene marcas. Como control, `/login`, `/register`, `/up`, `/css/app.css` y `/js/forms.js` responden 200. Las peticiones salieron del propio ordenador hacia su IP de la wifi.

**Veredicto: CUMPLE.**

### 8. Móvil

> Diego confirma que entra y sale desde su móvil por la wifi.

**Comprobación:** pregunta directa a Diego en esta verificación, sobre el commit `ba348b0`. No tiene comando ni exit code.

**Respuesta de Diego:** «Sí, probado ahora».

**Apoyo desde el ordenador:** por `http://192.168.0.18:8000`, los formularios envían a esa misma IP, la cookie de sesión no es `Secure`, una contraseña incorrecta muestra su mensaje y un envío sin token responde 419. Los casos límite y de error no se han probado en el móvil.

**Veredicto: CUMPLE**, por confirmación de Diego.

### 9. Tiempo de la pantalla de entrada

> La pantalla de entrada responde con un p95 de 800 ms o menos. Se mide con el comando de rendimiento: contenedores arrancados y 20 peticiones separadas 3 segundos, contra `http://localhost` dentro de `app`.

**Comando:** `docker compose exec app npm run perf -- /login`, dos tandas.

**Exit code:** 0.

```
http://localhost/login  mediana 103 ms  p95 136 ms
http://localhost/login  mediana 102 ms  p95 119 ms
```

El comando no falla al pasar de 800 ms; el umbral se ha comparado a mano. En la verificación anterior el p95 fue de 633 ms; no se ha investigado la causa de la diferencia. **Caso de error:** `perf -- /` recibe un 302 y termina con 1 («solo se mide una respuesta 200»). **Caso límite:** el cálculo del p95 (la segunda peor de 20) lo cubre `tests/js/stats.test.js`.

**Veredicto: CUMPLE.**

### 10. Duración de los tests

> `docker compose run --rm app npm run test` tarda 60 segundos o menos con MySQL ya arrancado, medido con `time`.

**Comando:** `time docker compose run --rm app npm run test`, dos veces.

**Exit code:** 0.

```
primera: real 11.937s
segunda: real 21.747s
```

El arranque con MySQL parado queda fuera del criterio y no se probó, para no detener la base de uso diario.

**Veredicto: CUMPLE.**

## Lo que cambió desde la verificación anterior

- **`config/` recortado:** se comparó la configuración efectiva con la que daban los ficheros de `674bcec`. En `session`, `auth` y `filesystems` no hay ninguna diferencia. La cookie sigue siendo `habit-tracker-session` y dura 30 días. El remitente del correo no cambia. El resto son claves que añade el framework, el permiso `0666` del log (buscado) y cambios de valor en `cache.stores.file.lock_path`, el nombre de usuario de Slack y `services.postmark`.
- **Correo caído bajo Apache:** el registro y el reenvío ya no dan 500; muestran «Email not sent». El log es escribible por `www-data`.

## Interfaz

En el registro, el tabulador recorre email, contraseña, repetición, botón y enlace en ese orden, con un contorno de 3 px. A 390 px no hay desplazamiento horizontal en la pantalla de verificación. Entrar y salir funcionan en el navegador, y no se registraron errores en la consola. No se han vuelto a medir el contraste, el modo oscuro ni el estado de carga de los botones.

## Hallazgo que no cambia el resultado

### Con el correo caído, al volver a entrar la pantalla dice que se envió el enlace

El aviso de que el correo no salió se guarda solo en la sesión. Al salir y volver a entrar, la pantalla muestra «Check your email. We sent a link to …», y en Mailpit hay 0 correos para esa cuenta. Se probó con un cliente HTTP nuevo, que equivale a otro dispositivo. El botón «Send another email» sigue disponible.

Pasos:

1. `MSYS_NO_PATHCONV=1 docker compose run -d --rm --no-deps --name verify-s1-c -p 127.0.0.1:8003:80 -e DB_DATABASE=habit_tracker_test -e DB_USERNAME=habit_tracker_test -e APP_URL=http://localhost:8003 -e MAIL_HOST=verify-sin-correo app`
2. En `http://localhost:8003/register`, registrarse. Se ve «Email not sent».
3. Pulsar «Log out» y volver a entrar con la misma cuenta.
4. Se ve «Check your email» y «We sent a link to …», aunque no se envió nada.
5. `docker stop verify-s1-c`.

**Ticket propuesto para BUILD:** «La pantalla de verificación no debe afirmar un envío que no ocurrió». Una persona cuyo correo no salió no debe leer después que se le envió un enlace, entre por donde entre. Debe quedar cubierto por un test que salga y vuelva a entrar. Diego decide si va con el ticket 21, ya anotado para el aviso de correo no enviado.

## Resumen

Los diez criterios del sprint 1 cumplen. El criterio 8 descansa en la confirmación de Diego.

Resultado: PASA

## Anexo: comandos para repetir las pruebas

Los guiones de este anexo son una versión resumida de los ejecutados y no se han vuelto a lanzar tal como quedan escritos. Las salidas citadas en los criterios vienen de los guiones originales.

Los criterios 1, 9 y 10 muestran arriba su comando completo, y el 8 no tiene comando. Todo se ejecuta desde Git Bash con `export MSYS_NO_PATHCONV=1`.

Servidores temporales (se paran con `docker stop`; el `-c` está en los pasos del hallazgo):

```bash
T="-e DB_DATABASE=habit_tracker_test -e DB_USERNAME=habit_tracker_test"
docker compose run -d --rm --no-deps --name verify-s1-a -p 127.0.0.1:8001:80 $T -e APP_URL=http://localhost:8001 app
docker compose run -d --rm --no-deps --name verify-s1-b -p 127.0.0.1:8002:80 $T app
```

Criterios 2 y 3, navegador:

```bash
ab() { agent-browser --session verify-s1b "$@"; }
ab open http://localhost:8001/ ; ab set viewport 390 844 ; ab open http://localhost:8001/register
ab find label "Email" fill "verify-a@example.com"
ab find label "Password" fill "correct-horse-battery"
ab find label "Repeat password" fill "correct-horse-battery"
ab press Enter ; ab wait --text "Check your email"
for p in "/" "/?verified=1" "/login" "/register"; do ab open "http://localhost:8001$p"; ab get url; done
id=$(curl -s 'http://localhost:8025/api/v1/search?query=to%3Averify-a%40example.com' | grep -oE '"ID":"[^"]+"' | head -1 | cut -d'"' -f4)
link=$(curl -s "http://localhost:8025/api/v1/message/$id" | sed 's/\\u0026/\&/g' | grep -oE 'http://localhost:8001/email/verify/[0-9]+/[0-9a-f]+\?expires=[0-9]+&signature=[0-9a-f]+' | head -1)
ab open "${link}0" ; ab snapshot ; ab open "$link" ; ab snapshot ; ab open "$link" ; ab get url
# Zona simulada, en la pantalla de registro y antes de enviar el formulario:
ab eval "(async()=>{const o=Intl.DateTimeFormat.prototype.resolvedOptions; Intl.DateTimeFormat.prototype.resolvedOptions=function(){return {...o.call(this),timeZone:'Asia/Tokyo'}}; document.querySelector('[data-timezone]').value=''; await import('/js/forms.js?probe=1'); return document.querySelector('[data-timezone]').value})()"
```

Criterios 3, 4 y 5 por HTTP: guardar en una variable o pasar por heredoc a `docker exec -i verify-s1-b php`.

```php
<?php
function client(array $headers = []): Closure {
    $h = curl_init();
    curl_setopt_array($h, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '']);
    return function (string $path, ?array $post = null, array $extra = []) use ($h, $headers): array {
        curl_setopt($h, CURLOPT_URL, 'http://localhost'.$path);
        curl_setopt($h, CURLOPT_HTTPHEADER, array_merge($headers, $extra));
        if ($post === null) curl_setopt($h, CURLOPT_HTTPGET, true);
        else curl_setopt($h, CURLOPT_POSTFIELDS, http_build_query($post));
        $body = curl_exec($h);
        $to = (string) curl_getinfo($h, CURLINFO_REDIRECT_URL);
        return [curl_getinfo($h, CURLINFO_RESPONSE_CODE), $to === '' ? '' : (parse_url($to, PHP_URL_PATH) ?: '/'), $body];
    };
}
function token(Closure $c, string $page): string {
    preg_match('/name="_token" value="([^"]+)"/', $c($page)[2], $m);
    return $m[1] ?? '';
}
function reg(Closure $c, string $email, ?string $tz = 'Europe/Madrid'): array {
    $data = ['_token' => token($c, '/register'), 'email' => $email, 'password' => 'correct-horse-battery', 'password_confirmation' => 'correct-horse-battery'];
    if ($tz !== null) $data['timezone'] = $tz;
    return $c('/register', $data);
}
function login(Closure $c, string $email, string $pass, array $extra = []): string {
    [$code, $to] = $c('/login', ['_token' => token($c, '/login'), 'email' => $email, 'password' => $pass], $extra);
    preg_match('~class="(?:alert|error)"[^>]*>(.*?)</p>~s', $to === '/login' ? $c('/login')[2] : '', $m);
    return "$code $to ".trim($m[1] ?? '');
}
$run = bin2hex(random_bytes(3));

// C3
foreach ([null, '', 'Mars/Olympus', 'europe/madrid', '+02:00', 'CEST', 'Asia/Calcutta'] as $i => $tz) {
    $c = client();
    [$code, $to] = reg($c, "verify-tz$i-$run@example.com", $tz);
    preg_match('~class="alert"[^>]*>(.*?)</p>~s', $c('/register')[2], $m);
    echo var_export($tz, true), " : $code $to ", $m[1] ?? '', "\n";
}

// C4
$email = "verify-host-$run@example.com";
$a = client(['Host: evil.example', 'X-Forwarded-Host: evil.example', 'X-Forwarded-Proto: https', 'Forwarded: host=evil.example']);
reg($a, $email);
$a('/email/verification-notification', ['_token' => token($a, '/email/verify')]);
sleep(1);
foreach (json_decode(file_get_contents('http://mailpit:8025/api/v1/search?query='.urlencode("to:$email")), true)['messages'] as $msg) {
    $m = json_decode(file_get_contents('http://mailpit:8025/api/v1/message/'.$msg['ID']), true);
    preg_match('~href="([^"]*/email/verify/[^"]*)"~', $m['HTML'], $l);
    echo substr($l[1], 0, 50), str_contains($m['HTML'].$m['Text'], 'evil.example') ? ' CONTIENE evil' : ' sin evil', "\n";
}
$p = parse_url(html_entity_decode($l[1]));
$path = $p['path'].'?'.$p['query'];
$other = client(['Host: localhost:8000']);
reg($other, "verify-other-$run@example.com");
echo 'otra cuenta: ', $other($path)[0], "\n";
$own = client(['Host: localhost:8000']);
echo 'sin sesion: ', implode(' ', array_slice($own($path), 0, 2)), "\n";
echo 'entrar: ', login($own, $email, 'correct-horse-battery'), "\n";
echo 'enlace: ', implode(' ', array_slice($own($path), 0, 2)), "\n";

// C5
$rl = "verify-rl-$run@example.com";
$rl4 = "verify-rl4-$run@example.com";
reg(client(), $rl);
reg(client(), $rl4);
$c = client();
for ($i = 1; $i <= 5; $i++) echo "fallo $i: ", login($c, $rl, 'wrong-password'), "\n";
echo 'sexto: ', login($c, $rl, 'correct-horse-battery'), "\n";
echo 'otra sesion: ', login(client(), $rl, 'correct-horse-battery'), "\n";
echo 'mayusculas: ', login(client(), strtoupper($rl), 'correct-horse-battery'), "\n";
echo 'espacios: ', login(client(), "  $rl  ", 'correct-horse-battery'), "\n";
echo 'XFF: ', login(client(), $rl, 'correct-horse-battery', ['X-Forwarded-For: 9.9.9.9']), "\n";
$c4 = client();
for ($i = 1; $i <= 4; $i++) login($c4, $rl4, 'wrong-password');
echo 'quinto correcto: ', login($c4, $rl4, 'correct-horse-battery'), "\n";
sleep(61);
echo 'pasados 61 s: ', login(client(), $rl, 'correct-horse-battery'), "\n";
```

Criterio 6, base desechable (las órdenes destructivas solo se lanzan si el nombre del servidor es el esperado):

```bash
docker run -d --rm --name verify-s1-mysql --hostname verify-s1-mysql --network habit-tracker_default --tmpfs /var/lib/mysql -e MYSQL_DATABASE=habit_tracker -e MYSQL_USER=habit_tracker -e MYSQL_PASSWORD=desechable-verify -e MYSQL_RANDOM_ROOT_PASSWORD=yes mysql:9.7
# esperar a que responda: docker exec verify-s1-mysql mysqladmin ping -h 127.0.0.1 --silent
cat <<'SH' | docker compose run --rm -T --no-deps -e DB_URL= -e DB_HOST=verify-s1-mysql -e DB_DATABASE=habit_tracker -e DB_USERNAME=habit_tracker -e DB_PASSWORD=desechable-verify app sh
h=$(php artisan tinker --execute='echo DB::selectOne("select @@hostname h")->h;' </dev/null)
[ "$h" = "verify-s1-mysql" ] || { echo "ABORTO: no es la base desechable"; exit 99; }
php artisan tinker --execute='DB::statement("create table centinela (id int)");' </dev/null
for c in "migrate:fresh" "migrate:fresh --force" "db:wipe --force" "migrate:refresh --force" "migrate:reset --force" "migrate:rollback --force"; do
  php artisan $c --no-interaction </dev/null; echo "$c: exit $?"
done
php artisan tinker --execute='var_export(Schema::hasTable("centinela"));' </dev/null
SH
docker stop verify-s1-mysql
```

Los permisos del usuario de los tests se consultaron con `docker compose run --rm -T -e DB_USERNAME=habit_tracker_test -e DB_DATABASE=habit_tracker_test app php`, ejecutando `show grants` y las sentencias que aparecen en el criterio 6.

Criterio 7:

```bash
fail=0; for p in /.env /.git/config /composer.json; do r=$(curl -s --path-as-is -w '\n%{http_code}' "http://192.168.0.18:8000$p"); code=$(printf '%s' "$r" | tail -1); m=$(printf '%s' "$r" | grep -cE 'APP_KEY=|DB_PASSWORD=|\[core\]|"require"'); echo "$p $code marcas=$m"; { [ "$code" = 404 ] && [ "$m" = 0 ]; } || fail=1; done; echo "EXIT $fail"
```

Resultado: PASA
