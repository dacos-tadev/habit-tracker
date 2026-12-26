# Propuesta del arquitecto (ronda 1)

Idea central: el pasado se guarda como dos listas cortas de fechas (cuándo cambió la frecuencia y cuándo estuvo archivado el hábito), y todo lo demás se calcula con un único módulo puro, sin base de datos ni reloj. Marcar, listar Today, pintar el calendario y contar rachas usan ese mismo módulo, de modo que no pueden contradecirse.

Los datos sobre Laravel, Fortify y Socialite están comprobados en el código de las versiones 13.49.0, 1.45.0 y 5.33.0. Los marcados con «supuesto» no se han podido comprobar.

## 1. Esquema de tablas

**`users`**, a partir de la de Laravel, sin la columna `name`, porque ninguna pantalla la pide. Conserva `remember_token` y los timestamps.

| Columna | Tipo | Notas |
|---|---|---|
| `id` | BIGINT UNSIGNED, PK | |
| `email` | VARCHAR(255), collation `utf8mb4_bin`, UNIQUE | Siempre en minúsculas |
| `email_verified_at` | TIMESTAMP NULL | |
| `password` | VARCHAR(255) NULL | Vacía en los casos del ADR 0004 |
| `google_id` | VARCHAR(255) NULL, UNIQUE | El `sub` de Google |
| `timezone` | VARCHAR(64) | Identificador IANA |
| `theme` | VARCHAR(10), por defecto `system` | Enum de PHP |

La collation por defecto de Laravel (`utf8mb4_unicode_ci`) no distingue acentos, así que `josé@` y `jose@` serían el mismo email. Como el ADR 0004 vincula cuentas por email, la comparación debe ser exacta. Fortify pasa el email a minúsculas si se activa `lowercase_usernames`, y en la entrada con Google lo hace nuestro código.

**`habits`**

| Columna | Tipo | Notas |
|---|---|---|
| `id` | BIGINT UNSIGNED, PK | El orden por `id` es el orden de creación |
| `user_id` | FK a `users`, borrado en cascada | Su índice basta para listar por orden de creación |
| `name` | VARCHAR(100) | |
| `description` | VARCHAR(280) NULL | |
| `category`, `icon`, `color` | VARCHAR(20), VARCHAR(40), VARCHAR(20) | Enums de PHP; `other` por defecto |
| `weekly_goal`, `monthly_goal`, `yearly_goal` | TINYINT, TINYINT y SMALLINT UNSIGNED NULL | De 1 a 7, 31 y 366 |

La tabla lleva también los timestamps de Laravel. Las metas son tres columnas y no una tabla `goals`. La lista de periodos es cerrada, no se pide historial de metas y las columnas garantizan por sí solas el máximo de una meta por periodo. Descarto la tabla porque añade un join, un modelo y una clave única para guardar tres números.

**`habit_frequencies`**

| Columna | Tipo | Notas |
|---|---|---|
| `id`, `habit_id` | PK y FK con borrado en cascada | |
| `effective_from` | DATE | Primer día en que vale |
| `weekdays` | TINYINT UNSIGNED NULL | Máscara de bits con lunes = 1; `NULL` significa mensual |

UNIQUE (`habit_id`, `effective_from`) y CHECK (`weekdays` BETWEEN 1 AND 127), que deja pasar `NULL`. No hay columna `type`, porque permitiría combinaciones imposibles, como mensual con días o semanal sin ellos. El resto del código no ve el `NULL`: usa el objeto `Frequency`, con `isMonthly()` e `includes(date)`. Descarto siete columnas booleanas y un JSON porque los días nunca se consultan por SQL.

**`habit_archive_periods`**

| Columna | Tipo | Notas |
|---|---|---|
| `id`, `habit_id` | PK y FK con borrado en cascada | |
| `archived_from` | DATE | Primer día archivado |
| `restored_from` | DATE NULL | Primer día activo de nuevo; `NULL` si sigue archivado |

UNIQUE (`habit_id`, `archived_from`) y CHECK (`restored_from` >= `archived_from`). Un hábito está archivado si tiene un periodo con `restored_from` vacío. No añado `archived_at` a `habits`, porque sería el mismo dato en dos sitios. También descarto unir frecuencias y archivo en una sola tabla: se perdería el corte de racha al archivar y recuperar el mismo día.

**`completions`**

| Columna | Tipo | Notas |
|---|---|---|
| `id`, `habit_id` | PK y FK con borrado en cascada | |
| `completed_on` | DATE | Fecha local del usuario, según el ADR 0006 |

UNIQUE (`habit_id`, `completed_on`), que sirve además de índice para los rangos de fechas. No lleva timestamps, porque la aplicación no usa la hora.

Se añaden las tablas estándar `sessions`, `cache` y `password_reset_tokens`. Las sesiones y la caché van en MySQL porque los ficheros en `/mnt/c` son lentos y porque el ADR 0004 obliga a cerrar las sesiones de un usuario concreto. No hay tabla de trabajos: los correos se envían en la misma petición.

### Cambio de frecuencia

Una sola función decide la fecha efectiva: **hoy, o mañana si existe una completion con fecha de hoy**. La usan el cambio de frecuencia, el archivado y la recuperación. Todo ocurre en una transacción que bloquea la fila del hábito con `lockForUpdate`:

1. Se borran las filas de `habit_frequencies` con `effective_from` igual o posterior a la fecha efectiva.
2. Se inserta la nueva, salvo que sea igual a la que queda en vigor.

El paso 1 evita un error poco visible. Si Diego cambia la frecuencia con el hábito marcado (vale desde mañana), desmarca y la cambia otra vez (vale desde hoy), sin ese borrado la primera fila volvería a imponerse mañana. Además, deshacer un cambio el mismo día devuelve el historial a su estado original.

De aquí sale una invariante útil: **toda completion cae en un día que estaba programado**. La fecha efectiva nunca cubre un día marcado y marcar exige que el día toque. Las rachas no tienen que tratar marcas huérfanas.

Ejemplo con un hábito semanal creado el 1 de marzo:

| Qué ocurre | Filas resultantes (`effective_from`, `weekdays`) |
|---|---|
| Se crea con todos los días | (03-01, 127) |
| El martes 10, sin marcar, pasa a lunes y miércoles | (03-01, 127), (03-10, 5) |
| El miércoles 18, ya marcado, pasa a mensual | (03-01, 127), (03-10, 5), (03-19, NULL) |

La edición muestra la última fila, aunque valga desde mañana, y la vista Today usa la que está en vigor hoy.

### La unicidad de los hábitos mensuales

«Una vez al mes» no se puede expresar con una clave única sencilla, porque depende de la frecuencia de cada época. Se comprueba al marcar, dentro de la transacción con la fila del hábito bloqueada, lo que impide que dos dispositivos marquen días distintos del mismo mes. Descarto una columna generada con el mes, porque impediría conservar las marcas semanales tras un cambio.

## 2. Rachas y metas

### Dónde viven

En `app/Domain/`, tres clases sin Eloquent, sin consultas y sin reloj:

- **`Frequency`**: objeto de valor, mensual o con un conjunto de días que no puede estar vacío.
- **`Timeline`**: recibe las frecuencias y los periodos de archivo, y responde a `frequencyOn(date)`, `isScheduledOn(date)` y `occasions(today)`.
- **`Streaks`**: recibe la `Timeline`, las fechas hechas y `today`, y devuelve `current` y `best`.

El progreso de una meta es una función que cuenta las fechas hechas dentro de la semana, el mes o el año naturales de `today`. Cuenta todas las marcas del periodo, también las anteriores a un archivado o a un cambio de frecuencia, porque una meta mide veces y no continuidad.

`Habit` tiene los métodos que escriben: `mark`, `unmark`, `changeFrequency`, `archive` y `restore`. Los controladores validan con Form Requests, buscan el hábito a través del usuario y llaman a un método. No propongo repositorios, servicios ni interfaces: habría una sola implementación de cada cosa.

`User::today()` es el único punto que lee el reloj. Calcula la fecha en la zona del usuario y devuelve esa fecha como medianoche UTC. Toda la aritmética posterior es de fechas puras y no ve los cambios de hora.

### Cómo se calculan

Semanal y mensual comparten el algoritmo gracias al concepto de **ocasión**: un intervalo de fechas en el que el hábito toca una vez. En un hábito semanal es cada día programado; en uno mensual, cada mes.

1. Se toma el tramo desde el último cambio entre semanal y mensual que ya esté en vigor. Los cambios de días no abren un tramo.
2. El tramo se corta en cada fecha de archivo o de recuperación. Los días archivados no generan ocasiones.
3. Dentro de cada corte se recorren las ocasiones. Hecha: suma uno. Sin hacer y ya terminada: vuelve a cero. Sin hacer y en curso: no cambia nada.
4. `best` es el máximo de todos los cortes. `current` es la cuenta del último corte, o cero si el hábito está archivado o tiene un corte que empieza mañana.

Un primer mes incompleto no necesita una regla especial: si no se cumple, la racha ya era cero.

### Casos límite que se prueban

| Caso | Resultado esperado |
|---|---|
| Día sin terminar: 5 días hechos y hoy pendiente | Actual 5; mañana, si hoy no se marca, 0 |
| Cambio de días: lunes y miércoles; el jueves se añade el viernes | Los viernes anteriores no rompen la racha |
| Semanal a mensual sin marcar hoy | Actual 0 y mejor 0 hoy mismo; las marcas siguen en el calendario |
| Semanal a mensual con hoy marcado | Hoy se conserva la racha semanal; mañana empieza la mensual en 0 |
| Semanal a mensual y vuelta atrás el mismo día, sin marcar | El historial queda como estaba y la racha se conserva |
| Mensual hecho el 5 y convertido a semanal el 20 | La marca del 5 cuenta para la meta anual, no para la racha |
| Racha de 10 con hoy hecho, y se archiva | Actual 0 y mejor 10: el archivo empieza mañana y no pierde la marca de hoy |
| Archivar y recuperar el mismo día | Actual 0 y mejor conservada, gracias al periodo vacío `[día, día)` |
| Archivar, recuperar y volver a archivar el mismo día | Se reabre la misma fila; no falla la clave única |
| Mensual hecho el 5, archivado el 10 y recuperado el 12 | Sale como hecho este mes; la racha nueva empieza el mes siguiente |
| Corregir hace 3 días, el único hueco de 9 días | La racha pasa de 3 a 9 y la mejor se actualiza |
| Fechas límite | Hoy y hace 7 días se aceptan; hace 8 días y mañana se rechazan |
| Mensual hecho el 1 de febrero; el día 3 se marca el 30 de enero | Cuenta para enero, si no estaba hecho, y la racha pasa a 2 |
| 29 de febrero de 2028 y 31 de diciembre a 1 de enero | La racha diaria continúa; la meta anual vuelve a 0 |
| Semana del lunes 29-12-2025 al domingo 4-1-2026 | La meta semanal cruza el año sin partirse |
| Madrid, 28-3-2026 a las 23:30 UTC; 24 y 25-10-2026 a las 22:30 UTC | Hoy es 29 de marzo (día de 23 horas); las dos de octubre son el día 25 (de 25 horas) |
| Santiago de Chile, 6-9-2026 | Ese día no existe la medianoche; la racha no se rompe ni se duplica |

### Cómo se prueban

- **Unidad:** tests con tablas de datos sobre `Timeline` y `Streaks`, sin base de datos y con `today` como argumento. Es donde se cubren casi todos los casos anteriores.
- **Integración con MySQL:** cada método de `Habit` que escribe, con `travelTo()` para fijar la hora. Aquí se prueban la fecha efectiva, los límites de 7 días y las claves únicas.
- **HTTP:** una prueba por ruta para el caso normal, una para la validación y otra para el acceso de otro usuario, que recibe 404. El JavaScript se prueba con `node --test`, en módulos sin DOM.

Las rutas de marcado son `PUT` y `DELETE /habits/{habit}/completions/{date}`. Llevan la fecha escrita y se pueden repetir sin efecto, a diferencia de un `toggle`. Si el móvil quedó abierto desde ayer, se marca el día que muestra la pantalla y no otro.

## 3. Base de datos de los tests

**MySQL 9.7, en el mismo contenedor, con una segunda base `habit_tracker_testing` y un usuario propio que solo tiene permisos sobre ella.** Un script en `/docker-entrypoint-initdb.d` crea ambos. MySQL solo lo ejecuta con el volumen vacío, así que debe estar antes del primer arranque.

Descarto SQLite en memoria, que es lo que trae la plantilla, por tres diferencias que afectan a este esquema:

- Eloquent escribe los campos `date` como `2026-01-05 00:00:00`. Una columna DATE de MySQL lo recorta, pero SQLite guarda el texto entero, y comparar con `2026-01-05` falla.
- En SQLite, `lockForUpdate` no genera SQL, así que la protección de la regla mensual no se probaría.
- La collation del email se comporta de otra forma.

El coste es bajo: las migraciones se aplican una vez y cada test se deshace con una transacción (`RefreshDatabase`).

El peligro es otro: los tests borran tablas y Diego tendrá datos reales en el mismo MySQL. Propongo tres barreras baratas en el primer sprint:

1. El usuario de MySQL de los tests no puede tocar la base real.
2. Las variables `DB_*` de `phpunit.xml` llevan `force="true"`. Sin ello, PHPUnit respeta las que ya existan en el contenedor.
3. `DB::prohibitDestructiveCommands()` se activa fuera de los tests y bloquea `migrate:fresh` y `db:wipe`.

No se usa `config:cache` en local, porque haría que Laravel ignorase `phpunit.xml`.

## 4. Orden y alcance de los sprints

Siete sprints. Desde el segundo, Diego puede usar la aplicación a diario, y las reglas difíciles llegan pronto. Las cuentas completas van al sexto porque Fortify ya las resuelve y Diego necesita tiempo para crear las credenciales de Google. Descarto empezar por todas las cuentas: serían dos sprints sin un solo hábito en pantalla.

- **S1. Entrar desde el ordenador y el móvil.** Contenedores (`compose.yaml` y `Dockerfile` ya existen y se ajustan), `composer.json`, `package.json` y los cuatro scripts; base de tests con sus barreras; `scripts/perf.mjs`. Registro con email, contraseña y zona horaria detectada; entrada, salida y límite de intentos. Diseño base con variables de color claras y oscuras, y Today vacía. *Se enseña:* Diego se registra y entra desde el móvil por la wifi, y las cuatro comprobaciones pasan.
- **S2. Marcar un hábito cada día.** Tablas `habits`, `habit_frequencies` y `completions`. Botón «+» que pide solo el nombre, tarjetas de Today, marcar y desmarcar hoy, racha actual y mejor. Primera versión del usuario de demostración, que hace falta para medir el rendimiento. *Se enseña:* crear un hábito, marcarlo en el móvil y ver subir la racha.
- **S3. Elegir y cambiar la frecuencia.** Días de la semana, hábitos mensuales, sección «This month», edición rápida, formulario completo con nombre y frecuencia, y aviso al cambiar de tipo. *Se enseña:* un cambio con el hábito marcado y otro sin marcar.
- **S4. Historial y metas.** Pantalla Habit con calendario mensual, corrección de los últimos 7 días y metas con su progreso. *Se enseña:* corregir un día de la semana pasada y ver cambiar la racha y la meta.
- **S5. Gestionar los hábitos.** Pantalla Habits, descripción, categoría, icono, color, filtro, archivar, recuperar y borrar con confirmación. Tabla `habit_archive_periods`. *Se enseña:* archivar un hábito y recuperarlo con su mejor racha.
- **S6. Cuentas completas.** Verificación del email, recuperación y cambio de contraseña, Google y vinculación. *Se enseña:* los correos en Mailpit y una cuenta vinculada en `localhost`.
- **S7. Ajustes, ayuda y acabado.** Tema guardado en la cuenta, página Help, usuario de demostración completo y revisión de los mínimos de `ui.md` en todas las pantallas. *Se enseña:* la aplicación entera con los datos de demostración.

La `Timeline` nace en S2 aceptando ya un historial de frecuencias, aunque solo tenga una fila. S3 y S5 añaden casos y no migran datos.

## 5. Umbrales de rendimiento

Medí el acceso a ficheros desde WSL el 2026-12-26, con 600 ficheros de la carpeta de desarrollo y 60 del repositorio:

| Operación | `/mnt/c` | Disco de Linux |
|---|---|---|
| `stat` por fichero | unos 6 ms en el repositorio, 8 ms en rutas más profundas | 0,01 ms |
| Leer un fichero pequeño | unos 10 ms | 0,03 ms |

Docker Desktop no estaba arrancado, así que falta medirlo dentro del contenedor. Si se comporta igual (supuesto), comprobar 600 ficheros de `vendor` costaría más de 3 segundos por petición. Por eso S1 debe incluir:

- `vendor` y `node_modules` en volúmenes con nombre, como ya hace `compose.yaml`. El coste es que el editor no los ve desde Windows.
- Vistas compiladas en `/tmp`, con `VIEW_COMPILED_PATH`, OPcache activo y PCOV desactivado en Apache.
- Las reglas de reescritura en la configuración de Apache, con `AllowOverride None`. El `Dockerfile` actual usa `AllowOverride All`, que obliga a buscar `.htaccess` en `/mnt/c` en cada petición.

### Cómo se mide

`scripts/perf.mjs` usa el `fetch` de Node 24, entra como usuario de demostración, hace 5 peticiones de calentamiento y 50 seguidas, e imprime la mediana y el percentil 95. Se lanza con `docker compose exec app npm run perf`, contra `http://localhost`, por lo que no incluye la wifi. Condiciones: ordenador de Diego, código en `/mnt/c` y `APP_DEBUG=false`. El número de consultas se comprueba en PHPUnit con `expectsDatabaseQueryCount`, que no depende de la máquina.

| Sprint | Umbral | Datos |
|---|---|---|
| S1 | `GET /login`: mediana ≤ 500 ms y p95 ≤ 800 ms. `npm run test` ≤ 60 s | Sin datos |
| S2 | Today: p95 ≤ 800 ms y 8 consultas como máximo, las mismas con 1 y con 20 hábitos. Marcar: p95 ≤ 800 ms | 20 hábitos y 12 meses |
| S3 | Los de S2. Cálculo de todas las rachas ≤ 50 ms, medido con `Benchmark` de Laravel desde `tinker` | 20 hábitos, 3 años y 5 cambios de frecuencia por hábito |
| S4 | Habit: p95 ≤ 800 ms y 8 consultas como máximo en cualquier mes | Un hábito con 3 años |
| S5 | Habits: p95 ≤ 800 ms y 6 consultas como máximo | 50 hábitos, 20 de ellos archivados |
| S6 | Entrar y pedir la recuperación, con el envío a Mailpit: p95 ≤ 1.500 ms | bcrypt con coste 12 |
| S7 | Today, primera carga: ≤ 150 KB de HTML, CSS, JavaScript e iconos sin comprimir, y ≤ 8 ficheros estáticos | Usuario de demostración |

Al marcar, la tarjeta cambia al instante y se corrige si el servidor falla, así que los 800 ms no se notan. Si S1 no cumple, la salida es mover el repositorio al disco de Linux, como recomienda Docker, y no relajar la cifra. Descarto usar solo tiempos: con un disco tan variable, el número de consultas es la señal más fiable de una regresión.

## 6. Seguridad en la wifi

**Cabecera Host en los correos.** Laravel construye los enlaces con el host de la petición, así que quien envíe un Host falso a «Forgot password» recibiría el token si Diego pulsa el enlace. `TrustHosts` no sirve: su código no hace nada con `APP_ENV=local`. La solución es fijar el origen con `ResetPassword::createUrlUsing` y `VerifyEmail::createUrlUsing`, a partir de `APP_URL=http://localhost:8000`. En la verificación, el origen se fija con `URL::useOrigin` antes de firmar y se restaura después, porque la firma incluye el host. Encaja con el uso real, ya que Mailpit solo se abre en el ordenador. No se fija el origen en toda la aplicación, porque rompería las redirecciones del móvil. Un test pide la recuperación con `Host: evil.test` y comprueba el enlace.

**Protección CSRF.** Laravel 13 acepta una petición si el navegador envía `Sec-Fetch-Site: same-origin`, pero esa cabecera no se manda por HTTP a una IP de la wifi. Un `fetch` sin token funcionaría en `localhost` y en los tests, que se saltan esta protección, y daría error 419 solo en el móvil. El token va siempre en `X-CSRF-TOKEN`, desde un único módulo de JavaScript con su test, y cada sprint se prueba también desde la IP de la wifi.

**Cookies.** `HttpOnly`, `SameSite=lax` y `SESSION_SECURE_COOKIE` sin definir: con `true`, el móvil no podría entrar, y con `strict` fallaría la vuelta de Google. La sesión dura 30 días y no hay casilla «Remember me», para no pedir la contraseña cada día. Quien escuche la wifi puede robar la cookie; PROJECT.md ya acepta ese riesgo. Si la sesión caduca, el JavaScript recarga la página en lugar de fallar en silencio.

**Límite de intentos.** El de Fortify es de 5 por minuto por email e IP, y hay que activarlo en su configuración, porque por defecto está vacío. Según varios informes de usuarios, Docker Desktop muestra al contenedor la misma IP para todos los clientes (supuesto que se comprueba en S1). El límite será por email: 5 por minuto y 30 por hora. Las rutas de registro y de recuperación de Fortify no llevan límite propio, así que se añade uno de 10 por minuto en total.

**Vinculación con Google.** Un único método, en una transacción, con este orden:

1. Rechaza la entrada si `email_verified` no es verdadero.
2. Busca por `google_id`. Si existe, entra.
3. Busca por email. Si esa cuenta ya tiene otro `google_id`, rechaza la entrada.
4. Si la cuenta estaba verificada, guarda el `google_id`.
5. Si no lo estaba, además deja la contraseña vacía, borra sus filas de `sessions`, cambia el `remember_token` y marca el email como verificado.
6. Si no hay cuenta, la crea con la zona horaria que el navegador envió antes de ir a Google.

El borrado de sesiones debe ser explícito. El middleware `AuthenticateSession`, que cierra las demás sesiones al cambiar la contraseña, se salta a los usuarios sin contraseña, justo este caso. El `remember_token` se cambia aunque no haya casilla, porque cualquiera puede enviar ese campo a mano. Las rutas de Google responden 404 si el host no es `localhost`; no basta con ocultar el botón.

**Configuración.** `APP_DEBUG=false` por defecto, porque la página de errores de Laravel mostraría datos internos a toda la wifi. En Fortify se desactivan los dos factores, las passkeys y la edición del perfil, que vienen activos; esta última permitiría cambiar el email, que está en el OutOfScope. La zona horaria se valida con `timezone:all_with_bc`, porque algunos navegadores envían nombres antiguos como `Asia/Calcutta`.

## 7. Los tres riesgos mayores y qué queda fuera

1. **La lentitud de `/mnt/c` hace incómoda la aplicación y el desarrollo.** Se mide en S1, antes de escribir pantallas, y tiene una salida preparada.
2. **Las reglas del pasado se aplican de forma distinta en cada pantalla.** Se evita con una sola `Timeline`, una sola función de fecha efectiva y la tabla de casos de la pregunta 2 escrita antes que el código.
3. **Se pierden los datos reales de Diego,** que usará a diario la misma base con la que se desarrolla. Las barreras de la pregunta 3 cubren los tests. Antes de aplicar las migraciones de cada sprint se hace una copia con `mysqldump`, incluido en la imagen de MySQL.

| Sprint | Fuera |
|---|---|
| S1 | Verificación, recuperación, Google, tema elegible y cualquier tabla de hábitos |
| S2 | Elegir días, mensuales, editar, borrar y corregir días pasados |
| S3 | Categoría, icono, color, descripción, metas y calendario |
| S4 | Gráficos, estadísticas e historial de metas |
| S5 | Orden manual, búsqueda y acciones sobre varios hábitos |
| S6 | Dos factores, passkeys, cambio de email y desvincular Google |
| S7 | Funciones nuevas y auditoría WCAG |

## Avisos para Diego

Ninguno reabre un ADR. Los tres primeros son reglas que faltan y llevan una propuesta.

1. **Meta anual al pasar a mensual.** Una meta de 200 veces al año se conserva, pero un hábito mensual solo puede llegar a 12. Propongo que el formulario obligue a corregirla antes de guardar.
2. **Hábito mensual cumplido hace más de 7 días.** Sigue apareciendo como hecho, pero ya no se puede desmarcar. Propongo mostrar el botón desactivado con la fecha.
3. **Hábitos archivados.** Propongo que sean de solo lectura hasta recuperarlos: ni se editan ni se corrigen sus días.
4. **Usuarios que solo tienen Google.** «Change password» pide la contraseña actual, que no existe, y «Forgot password» no se abre con la sesión iniciada. La pantalla debe explicar que hay que salir antes.
