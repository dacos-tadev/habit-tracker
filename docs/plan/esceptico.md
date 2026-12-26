# Propuesta de `esceptico`: riesgos y seguridad

Criterio de prioridad: en una aplicación local de un solo usuario, el mayor daño posible es perder meses de hábitos o mostrar una racha falsa. Un atacante en la wifi de casa es menos probable, así que solo propongo medidas baratas contra él.

**Qué está comprobado y qué no.** He leído el código de `laravel/framework` 13.49.0, `laravel/fortify` 1.45.0 y `laravel/socialite` 5.33.0, y la documentación oficial de Laravel, PHPUnit, Docker, MySQL y Google. Docker Desktop estaba apagado, así que no he medido nada dentro de contenedores. Lo que se apoya en otra fuente lo digo en su sitio. `compose.yaml` y `Dockerfile` han aparecido en el repositorio mientras escribía, y la propuesta parte de esa versión.

## 1. Esquema de tablas

Todas las fechas del dominio son `DATE`, sin hora, y representan el día local del usuario. `app.timezone` se queda en `UTC`. Las claves ajenas borran en cascada.

| Tabla | Columnas | Claves e índices |
|---|---|---|
| `users` | `id`; `email` varchar(255); `email_verified_at` timestamp nulo; `password` varchar(255) **nulo**; `google_id` varchar(255) nulo; `timezone` varchar(64); `theme` varchar(6), por defecto `system`; `remember_token`; fechas de Laravel | Única en `email` y en `google_id` |
| `habits` | `id`; `user_id`; `name` varchar(80); `description` varchar(280) nula; `category` varchar(20), por defecto `other`; `icon` varchar(40); `color` varchar(20); fechas de Laravel | Índice en `user_id`, que en InnoDB ya incluye `id` y sirve para el orden de creación |
| `habit_frequencies` | `id`; `habit_id`; `type` varchar(7) (`weekly` o `monthly`); `weekdays` tinyint sin signo, nulo; `effective_from` date | Única en (`habit_id`, `effective_from`) |
| `habit_archives` | `id`; `habit_id`; `archived_on` date; `restored_on` date nula | Índice en (`habit_id`, `archived_on`) |
| `completions` | `id`; `habit_id`; `completed_on` date; `created_at` | Única en (`habit_id`, `completed_on`) |
| `goals` | `id`; `habit_id`; `period` varchar(5) (`week`, `month` o `year`); `target` smallint sin signo | Única en (`habit_id`, `period`) |

`sessions`, `password_reset_tokens` y `cache` son las de la plantilla. Quito `users.name`, porque el MVP no lo pide y es un dato personal sin uso.

- **Días de la semana.** `weekdays` es una máscara de 7 bits, con el lunes en el bit 0. Un `CHECK` exige un valor de 1 a 127 si el tipo es semanal y `NULL` si es mensual, de modo que no puede existir un hábito semanal sin días.
- **Una sola fuente de verdad.** No hay columna `archived_at` ni frecuencia "actual" en `habits`. Un hábito está archivado si tiene un periodo con `restored_on` nulo. Dos copias del mismo dato acaban siendo distintas.
- **Inicio del hábito.** Es el `effective_from` de su primera frecuencia, no `created_at`, que está en UTC. Los días anteriores no estaban programados y no se pueden marcar.
- **Periodos de archivo.** Los días archivados son los que cumplen `archived_on < día < restored_on`. Si se archiva y se recupera el mismo día, la fila se conserva, porque sigue cortando la racha.

**Cambio de frecuencia.** Se hace en una transacción que bloquea la fila del hábito (`lockForUpdate`). Marcar y desmarcar usan el mismo bloqueo, para que el móvil y el ordenador no se crucen.

1. `desde` es hoy si no hay Completion con fecha de hoy, y mañana si la hay.
2. Se borran las filas con `effective_from` posterior a `desde`: la última decisión sustituye a la que estaba pendiente.
3. Si la frecuencia vigente justo antes de `desde` es igual a la nueva, se borra la fila de `desde`, si existe. Así, deshacer el cambio el mismo día recupera la racha.
4. En otro caso, se inserta o se actualiza la fila de `desde`.

Ejemplo: un hábito de lunes está marcado el lunes 21 de diciembre y se cambia a martes. Se guarda una fila con `effective_from = 2026-12-22`. El 21 se sigue evaluando como lunes, y el 22 ya toca.

**Alternativa descartada:** guardar `effective_from` y `effective_to`. Permite huecos y solapamientos que habría que vigilar, y el final siempre se deduce de la fila siguiente.

## 2. Rachas y metas

**Dónde.** En clases PHP puras de `app/Domain`, sin Eloquent, sin base de datos y sin reloj propio. Descarto hacerlo en SQL, porque las reglas de archivo y cambio de tipo serían difíciles de leer y de probar, y en JavaScript, porque duplicaría las reglas.

- `Schedule`: recibe las frecuencias y los periodos de archivo. Responde si un día estaba programado. La usan la validación al marcar, la pantalla Today, el calendario y las rachas, para que nunca se contradigan.
- `StreakCalculator`: recibe el `Schedule`, las fechas hechas y el día de hoy. Devuelve `current` y `best`.
- `GoalProgress`: recibe el tipo de periodo, el objetivo, las fechas hechas y el día de hoy. Devuelve lo hecho, el objetivo y las fechas de inicio y fin.
- `today` se calcula en un único sitio: `CarbonImmutable::now($user->timezone)->toDateString()`.

**Cómo cuenta.** Las fechas se convierten en números de día en UTC y se recorren como enteros. Así no interviene el cambio de hora y se evita crear miles de objetos Carbon. El historial se divide en tramos: un cambio entre semanal y mensual descarta todo lo anterior, y un archivo cierra el tramo en `archived_on` y abre otro en `restored_on`. La actual sale del último tramo, y la mejor es el máximo de todos. Hoy, o el mes en curso, suma si está hecho y no rompe si falta.

**Pruebas.** Un test unitario con proveedor de datos, sin base de datos, con estos casos y un `today` explícito:

| Caso | Entrada | Resultado esperado |
|---|---|---|
| Día sin terminar | Lunes, miércoles y viernes desde el 21-12-2026; hechos el 21 y el 23 | El viernes 25 sin marcar: actual 2. Marcado: 3. El sábado 26 sin haberlo marcado: actual 0, mejor 2 |
| Cambio de días | Lunes y miércoles desde el 7-12; hechos 7, 9, 14 y 16; el viernes 18 se añade el viernes | El 18 sin marcar: 4. El 19: actual 0, mejor 4. El viernes 11 nunca se evalúa |
| Deshacer el mismo día | De semanal a mensual y otra vez a semanal, sin marcar hoy | La racha queda como estaba |
| De semanal a mensual | Diario, hecho del 1 al 19-12; cambia el 20 | Actual 0, mejor 0. Al marcar el 20: 1 y 1 |
| Archivar y recuperar | Diario, hecho del 1 al 10-12; archivado el 10 y recuperado el 15 | Actual 0, mejor 10. Al marcar el 15: actual 1. Los días 11 a 14 no se pueden marcar |
| Archivar y recuperar el mismo día | Diario, con 10 días hechos, hoy incluido | Actual 1, porque hoy está hecho; mejor 10 |
| Corregir el pasado | Diario, hecho del 10 al 19-12 menos el 15; hoy es 19 | Actual 4, mejor 5. Al marcar el 15: 10 y 10. Marcar el 11 se rechaza, porque son 8 días |
| Cambio de mes y de año | Mensual desde octubre; hechos el 5-10 y el 30-11; hoy es 3-1-2027 | Actual 0, mejor 2. Al marcar el 28-12: actual 3 |
| Meta en cambio de año | Hechos el 31-12-2026 y el 1-1-2027 | Semana del 28-12 al 3-1: 2. Mes de enero: 1. Año 2027: 1 |
| Cambio de hora | `Europe/Madrid` | `2026-10-25T22:30Z` es el día 25 y `23:30Z` es el 26. `2026-03-29T21:30Z` es el 29 y `22:30Z` es el 30 |

Otros tests, con base de datos, comprueban que el servidor aplica las mismas reglas al marcar: rechaza mañana, hace 8 días, un día no programado, un hábito archivado y un hábito de otro usuario, que responde 404.

**Reglas ambiguas.** PROJECT.md no las resuelve. Propongo un valor para cada una, y conviene que Diego las confirme antes de BUILD:

1. **Desmarcar un hábito mensual antiguo.** Si se cumplió el día 3 y hoy es 20, ya no se puede corregir. El botón de "This month" se muestra hecho y bloqueado, con el texto "Done on Dec 3".
2. **Dos marcas en un mes.** Un hábito mensual admite una sola Completion por mes, para que la meta anual cuente meses. Tras recuperar el hábito o pasarlo a mensual, cuenta solo lo hecho desde ese día, así que puede haber otra marca ese mes.
3. **Archivar por error.** Recuperar el hábito el mismo día no devuelve la racha. La ventana de confirmación debe avisarlo.
4. **Meta anual al pasar a mensual.** Se conserva y cuenta todas las Completion del año. Si el objetivo es mayor que 12, el aviso previo lo dice.
5. **Metas y cambio pendiente.** Las metas semanal y mensual se quitan al confirmar, aunque la frecuencia empiece mañana, porque no hay ninguna tarea programada que lo haga a medianoche.

## 3. Base de datos de los tests

**MySQL 9.7, el mismo contenedor, con otra base de datos (`habit_tracker_test`) y otro usuario.** Los cálculos de rachas no usan base de datos, así que la mayoría de los casos siguen siendo rápidos.

Descarto SQLite, aunque es lo que trae la plantilla, porque da resultados distintos donde más importa. El cast `date` de Eloquent guarda `2026-12-26 00:00:00`; MySQL lo recorta a la fecha en una columna `DATE`, pero SQLite guarda el texto entero, y una búsqueda por `2026-12-26` no lo encuentra. Además, la clave única del email distingue mayúsculas en SQLite y no en MySQL con su collation habitual, y SQLite ignora `lockForUpdate`.

**El peligro de MySQL es borrar los datos reales.** `RefreshDatabase` ejecuta `migrate:fresh`, y la base de datos de desarrollo es la que Diego usa a diario. PHPUnit no pisa las variables de entorno que ya existen, salvo con `force="true"`. Si algún día `compose.yaml` define `DB_DATABASE` en el servicio `app`, cosa que hoy no hace, los tests ignorarán `phpunit.xml` y vaciarán los hábitos reales. Una configuración cacheada con `config:cache` causa lo mismo. Propongo tres defensas:

1. El usuario de MySQL de los tests solo tiene permisos sobre `habit_tracker_test`. Es la defensa principal, porque no depende de Laravel.
2. `phpunit.xml` fija la base de datos, el usuario y la contraseña de los tests con `force="true"`.
3. `DB::prohibitDestructiveCommands()` se activa siempre que el nombre de la base de datos no termine en `_test`. Bloquea `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `migrate:rollback` y `db:wipe`, también si los escribe una persona o un agente.

La base de datos y el usuario de los tests se crean con un `.sql` en `/docker-entrypoint-initdb.d`. Ese directorio solo se ejecuta con el volumen vacío, y el `compose.yaml` actual no lo incluye. Hay que añadirlo antes del primer arranque: la contraseña de `root` es aleatoria y el usuario de la aplicación no puede crear otra base de datos.

## 4. Sprints

El orden pone antes lo que puede invalidar el plan: primero el entorno y el móvil, después el dominio y al final Google, que depende de credenciales externas y no hace falta para el uso diario. Las tablas `habit_frequencies` y `completions` nacen completas en el sprint 2, porque Diego ya tendrá datos reales y reconstruir después el historial sería imposible.

1. **Entrar desde el ordenador y el móvil.** Contenedores terminados y probados, `composer.json`, `package.json` y los cuatro scripts. Registro con zona horaria, verificación del email, entrada, salida y una pantalla Today vacía. Se enseña entrando desde el móvil. Incluye:
   - MySQL en el puerto 3307 del ordenador, porque XAMPP está instalado con su propio MySQL, que usa por defecto el 3306, el mismo que publica `compose.yaml`;
   - puerto de la aplicación en `127.0.0.1` por defecto y abierto a la wifi con una variable de `.env`, porque el repositorio es público y ahora se abre siempre;
   - `restart: unless-stopped`, para que la aplicación vuelva sola al reiniciar Docker Desktop;
   - `.gitattributes` con `* text=auto eol=lf`, porque Git tiene `core.autocrlf=true` y ya avisa de que convertirá ficheros a CRLF, lo que puede romper los scripts del contenedor y el lint;
   - las defensas de los tests y la lista de hosts.
2. **Crear y marcar hoy.** Botón "+" con solo el nombre, hábitos semanales con todos los días y marcado con `PUT` y `DELETE` sobre una fecha explícita. Aviso de pestaña antigua y comando de copia de seguridad con `mysqldump`, que ya está en la imagen de MySQL. Desde aquí hay datos que perder.
3. **Rachas e historial.** `Schedule`, `StreakCalculator`, racha en la tarjeta, pantalla Habit con el calendario, corrección de 7 días y usuario de demostración, que también sirve para medir.
4. **Frecuencias.** Elección de días, hábitos mensuales, sección "This month", cambio de frecuencia con avisos y edición rápida.
5. **Gestión.** Pantalla Habits, descripción, categoría, icono, color, filtro, archivar, recuperar y borrar.
6. **Metas.** Alta, edición, borrado, progreso y retirada al pasar a mensual.
7. **Cuenta y ayuda.** Recuperar y cambiar la contraseña, menú Settings, tema y Help.
8. **Google.** Entrada, vinculación, cuenta sin contraseña y botón visible solo en `localhost`.

`PUT` y `DELETE` son repetibles sin efectos raros. Descarto un botón que alterne el estado, porque un doble toque con la wifi lenta dejaría el hábito como estaba. También descarto un sprint inicial solo de infraestructura, porque no demostraría que el móvil funciona.

## 5. Umbrales de rendimiento

**El problema está en el disco, no en el cálculo.** En este ordenador, leer 886 ficheros de `/mnt/c/Windows/System32` desde WSL2 costó unos 22 ms por fichero, frente a 0,5 ms en el disco de Linux. Consultar sus datos costó 4,2 ms frente a 0,02 ms. Es una medida orientativa, en frío y con ficheros distintos, pero coincide con el consejo de Docker de no montar código desde `/mnt/c`. Laravel carga cientos de ficheros de `vendor`, así que propongo:

- Mantener `vendor`, `node_modules` y los datos de MySQL en volúmenes de Docker, como ya hace `compose.yaml`. A cambio, el editor de Windows no ve `vendor`.
- Comprobar que OPcache está activo en Apache. Según varios informes, en PHP 8.5 viene incluido e instalarlo aparte falla, así que el `Dockerfile` hace bien en no hacerlo.
- `Cache-Control: no-cache` para el CSS y el JavaScript, que obliga al móvil a preguntar si han cambiado. Sin compilación no hay nombres con hash, y el móvil podría usar una versión antigua.

**Medición.** Con los contenedores arrancados y el usuario de demostración: 5 peticiones de calentamiento y 30 medidas con `curl -o /dev/null -s -w '%{time_total}\n'` dentro de `app`, contra `http://localhost`. Se ordenan y se toma la 29.ª, que es el p95. `curl` mantiene la sesión con un fichero de cookies y pasa el control CSRF con la cabecera `Sec-Fetch-Site: same-origin`. Las consultas se cuentan en PHPUnit con `expectsDatabaseQueryCount`.

| Sprint | Umbral | Condiciones |
|---|---|---|
| 1 | `GET /login`: p95 ≤ 400 ms. `npm run test` completo: ≤ 60 s | Contenedores calientes; el tiempo de los tests con `time` |
| 2 | Today: p95 ≤ 500 ms y ≤ 8 consultas, las mismas con 1 hábito que con 20. Marcar: p95 ≤ 300 ms | 20 hábitos |
| 3 | Today con rachas: p95 ≤ 500 ms. Habit: p95 ≤ 500 ms. Cálculo de 20 hábitos: ≤ 100 ms | 20 hábitos diarios con 3 años de historial, unas 22.000 Completion. El cálculo, con `hrtime` en un test |
| 4 | Today: p95 ≤ 500 ms y ≤ 8 consultas | Los mismos datos, con 5 hábitos mensuales y 10 cambios de frecuencia en cada uno |
| 5 | Habits: p95 ≤ 500 ms y ≤ 8 consultas | 50 hábitos, 20 de ellos archivados |
| 6 | Habit con tres metas: p95 ≤ 500 ms, y como máximo una consulta más que en el sprint 3 | Los datos del sprint 3 |
| 7 | Help y Change password: p95 ≤ 400 ms. Today: ≤ 150 KB entre HTML, CSS, JavaScript e iconos | Tamaño sumado con `curl -w '%{size_download}'` |
| 8 | Vuelta de Google: ≤ 300 ms sin contar a Google | Test con `Socialite::fake` y `hrtime` |

La tarjeta cambia de estado al tocarla, sin esperar al servidor, y vuelve atrás con un mensaje si la petición falla. Se prueba con `node --test`, dejando la petición sin resolver. Si el sprint 1 no cumple su umbral con `vendor` en un volumen, el plan debe parar y tratar el aviso 1 del final, en lugar de ajustar la cifra. Descarto guardar rachas en caché, porque el ADR 0005 las calcula y 22.000 fechas son pocas.

## 6. Seguridad en la wifi

### Cabecera Host en los enlaces de los correos

- **Ataque.** Alguien en la wifi pide "Forgot password" con el email de Diego y una cabecera `Host` falsa. Laravel usa esa cabecera para construir el enlace, y si Diego lo abre en Mailpit entrega su token al atacante.
- **Trampa.** La medida que recomienda la documentación, `trustHosts()`, **no funciona aquí**. En Laravel 13.49.0, `TrustHosts::shouldSpecifyTrustedHosts()` devuelve falso si `APP_ENV` es `local` o si se ejecutan tests. No da ningún error: parece configurado y no protege.
- **Medida.** Una subclase que devuelve siempre verdadero en ese método. Se activa con `trustHosts()` y sustituye a la original con `$middleware->replace()`. La lista de hosts sale de `.env` y contiene `localhost` y la IP del ordenador. Conviene reservar esa IP en el router, porque si cambia el móvil recibirá un error 400.
- **Prueba.** Una petición a `/forgot-password` con `Host: evil.test` responde 400 y no envía correo. Con cada host permitido, el enlace apunta a ese host. Se repite con `curl` contra la aplicación real, porque el fallo depende de `APP_ENV`.
- **Descartado.** Forzar siempre `localhost` en los enlaces. La pantalla de restablecer es solo para invitados, y Diego, con la sesión abierta en `localhost`, acabaría en Today sin poder cambiar la contraseña.

### Cookies y navegador sin HTTPS

- **Fallo 1: cookie `Secure`.** Con `SESSION_SECURE_COOKIE=true`, el móvil descarta la cookie y vuelve siempre a la entrada, mientras que en `localhost` puede funcionar. **Medida:** dejar la variable sin definir, con `HttpOnly` y `SameSite=Lax`. `Strict` rompería la vuelta de Google. **Prueba:** la respuesta de `/login` por la IP trae la cookie sin `Secure` y con `HttpOnly` y `SameSite=Lax`.
- **Fallo 2: CSRF que solo falla en el móvil.** Laravel 13 acepta una petición si llega `Sec-Fetch-Site: same-origin`, y si no, exige el token. Según la especificación, el navegador no envía esa cabecera a una dirección HTTP que no sea de confianza, como la IP del ordenador. Un `fetch` sin token funciona en `localhost` y devuelve 419 en el móvil, y los tests de Laravel no lo ven porque desactivan ese control. **Medida:** una única función de JavaScript para todas las peticiones, que siempre envía `X-CSRF-TOKEN`, y no activar nunca `originOnly`. **Prueba:** `node --test` comprueba la cabecera, y un `curl` a la IP sin `Sec-Fetch-Site` da 419 sin token y éxito con él.
- **Fallo 3: ficheros privados a la vista.** Si Apache sirve la raíz del proyecto en lugar de `public/`, cualquiera en la wifi descarga `.env`, con `APP_KEY` y el secreto de Google. **Medida:** el `Dockerfile` ya apunta a `public/`, y la prueba evita que un cambio posterior lo estropee. **Prueba:** `/.env`, `/.git/config` y `/composer.json` responden 404 por la IP.
- **Riesgo aceptado.** Quien capture el tráfico de la wifi puede leer la contraseña y la cookie. Sin HTTPS no se puede evitar, y PROJECT.md ya lo asume.

### Límite de intentos

- **Ataque.** Otro dispositivo de la wifi prueba contraseñas de Diego sin parar.
- **Medida.** Dejar `fortify.limiters.login` en `null`. Fortify usa entonces su límite interno: 5 fallos por minuto para cada usuario e IP, con el error en el formulario y a cero al acertar. Descarto el limitador `login` con nombre, que trae la plantilla de Fortify, porque también cuenta las entradas correctas y muestra una página 429.
- **Límite real.** Varios informes de usuarios indican que Docker Desktop entrega todas las peticiones con la IP de su pasarela; no he encontrado confirmación oficial. Si es así, quien conozca el email puede bloquear a Diego durante un minuto. Lo acepto. El sprint 1 debe anotar qué IP llega desde el móvil. No hay que confiar en `X-Forwarded-For`, porque no hay proxy y el atacante podría inventarla.
- **Correos.** Fortify no limita la ruta "Forgot password", pero Laravel solo genera un enlace por usuario cada 60 segundos. Basta con Mailpit.
- **Prueba.** El sexto intento falla aunque la contraseña sea correcta, y 61 segundos después funciona. Un segundo "Forgot password" inmediato no envía otro correo.

### Vinculación con Google

- **Ataque.** El que describe el ADR 0004: alguien registra antes el email de Diego y mantiene su sesión abierta cuando Diego entra con Google.
- **Trampa.** Anular la contraseña **no cierra las sesiones**. `AuthenticateSession` no comprueba nada si el usuario no tiene contraseña, así que la sesión del atacante seguiría viva.
- **Medida.** En una transacción: poner `password` a nulo, cambiar `remember_token`, borrar las filas de `sessions` de ese usuario, guardar `google_id` y marcar el email como verificado. Exige `SESSION_DRIVER=database`. Se busca primero por `google_id` y después por email en minúsculas, y se rechaza si la cuenta ya tiene otro `google_id`. `email_verified` se lee de los datos originales de Google; si falta o es falso, no se vincula ni se crea nada.
- **Prueba.** Con `Socialite::fake` y sesiones en base de datos, el atacante se registra y Diego entra con Google. La siguiente petición con la cookie de sesión del atacante, y otra con su cookie de "recordarme", acaban en `/login`. Con `email_verified` falso no cambia nada. Una cuenta local ya verificada conserva su contraseña.

**Tres fallos funcionales de la misma zona:**

- **Zona horaria.** Google también crea cuentas, y la zona no se puede cambiar después. El botón la envía y se guarda en la sesión antes de salir hacia Google. Si falta o no es válida, se rechaza con un mensaje; nunca se usa UTC en silencio. La regla debe ser `timezone:all_with_bc`, porque algunos navegadores devuelven nombres antiguos.
- **Cuenta sin contraseña.** "Change password" pide la actual, que no existe, y "Forgot password" es solo para invitados. La pantalla debe explicarlo y ofrecer cerrar la sesión para pedir el enlace.
- **Funciones de más en Fortify.** Su configuración inicial activa el doble factor, las passkeys y la edición del perfil, que permite cambiar el email y está fuera del MVP. Se dejan solo registro, verificación, recuperación y cambio de contraseña. **Prueba:** `PUT /user/profile-information` responde 404.

## 7. Riesgos mayores y qué queda fuera

1. **Perder los datos reales.** Es el más dañino y bastante probable, porque los tests, los agentes y el uso diario comparten MySQL, y `docker compose down -v` borra el volumen. Se reduce con las tres defensas de la pregunta 3, la copia del sprint 2 y una restauración probada. La carpeta de copias va en `.gitignore`, porque el repositorio es público.
2. **Marcar el día equivocado o mostrar una racha falsa.** Es muy probable: el móvil conserva la pestaña de ayer y Diego marca por la mañana. La petición lleva siempre la fecha que muestra la pantalla. Al volver a la pestaña, JavaScript compara esa fecha con la de hoy en la zona de la cuenta y recarga una sola vez. Si aún no coinciden, avisa de que el reloj del ordenador puede estar mal, algo que podría ocurrir en WSL2 tras suspenderlo.
3. **"En mi ordenador funciona, en el móvil no".** Es casi seguro en algún sprint: el firewall de Windows o el perfil de red "Público", la IP que cambia, la cookie `Secure`, el CSRF, la caché del JavaScript y las funciones que exigen HTTPS, como `crypto.randomUUID`. Por eso cada sprint incluye un criterio de aceptación probado desde el móvil real, que debe confirmar Diego.

**Qué dejaría fuera de cada sprint:**

| Sprint | Fuera |
|---|---|
| 1 | Recuperar la contraseña, tema, Google y cualquier tabla de hábitos |
| 2 | Rachas, elección de días, edición, borrado y formulario "More options" |
| 3 | Hábitos mensuales, archivo, metas y cambio de frecuencia |
| 4 | Categorías, iconos, colores y archivo |
| 5 | Metas, borrado múltiple, búsqueda y orden manual |
| 6 | Historial de metas pasadas, avisos al cumplirlas y gráficos |
| 7 | Comprobar contraseñas filtradas en servicios externos y pantalla para ver o cerrar sesiones |
| 8 | Desvincular Google, foto de perfil y actualizar el email si cambia en Google |

## Avisos para Diego

1. **Ubicación del código.** Docker recomienda guardar el código en el disco de Linux y no en `/mnt/c`. Si el sprint 1 no cumple su umbral, la solución de fondo es mover el repositorio, no optimizar PHP.
2. **`.claude/rules/ui.md` no se activa con JavaScript.** Sus rutas ya incluyen Blade, pero no `*.js`, donde estarán el teclado, el foco y los estados de carga y error.
3. **El ordenador debe estar encendido.** Si se apaga por la noche, el móvil no puede marcar. La corrección de 7 días lo compensa, pero puede afectar al uso diario que el MVP quiere comprobar.
4. **Versión de PHPUnit.** La plantilla de Laravel 13 pide `^12.5.12`. El framework y Collision admiten la 13, así que hay que cambiarla a mano en `composer.json`.
