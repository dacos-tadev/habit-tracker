# Propuesta de plan: enfoque MVP (`pragmatico`)

El criterio es que Diego use la aplicación cuanto antes y que cada sprint añada algo que note al usarla. Nada del MVP de `PROJECT.md` queda fuera.

## 1. Esquema de tablas

Todas las tablas llevan `id` entero autoincremental. Las claves foráneas borran en cascada, de modo que borrar un Habit elimina todo su historial sin código extra.

**`users`**
- `email` varchar(255), único. Se guarda en minúsculas.
- `email_verified_at` timestamp, admite nulo.
- `password` varchar(255), admite nulo (ADR 0004).
- `google_id` varchar(255), admite nulo, único.
- `timezone` varchar(64), obligatorio.
- `theme` varchar(6), por defecto `system`.
- `remember_token`, `created_at`, `updated_at`.

No hay columna `name`: el MVP registra con email y contraseña, así que se quita de la plantilla de Laravel. `password_reset_tokens`, `sessions` y `cache` son las de la plantilla. Las colas no se usan y los correos se envían en la misma petición.

**`habits`**
- `user_id`, `name` varchar(100), `description` varchar(280) nulo.
- `category` varchar(20), por defecto `other`; `icon` varchar(40); `color` varchar(20).
- `created_at`, `updated_at`.
- Índice `(user_id, id)`, que además da el orden de creación.

**`habit_frequencies`**
- `habit_id`, `type` varchar(7) (`weekly` o `monthly`), `weekdays` tinyint sin signo, `effective_from` date.
- Único `(habit_id, effective_from)`.
- `weekdays` es una máscara de bits: lunes 1, martes 2, hasta domingo 64. En `monthly` vale 0.

**`habit_archives`**
- `habit_id`, `archived_on` date, `restored_on` date nulo.
- Índice `(habit_id, archived_on)`.
- Un Archived Habit es el que tiene un periodo abierto. No hay columna duplicada en `habits`.

**`completions`**
- `habit_id`, `date` date.
- Único `(habit_id, date)`, que sirve también para leer por rango. Marcar dos veces no duplica.

**`goals`**
- `habit_id`, `period` varchar(5) (`week`, `month`, `year`), `target` smallint sin signo.
- Único `(habit_id, period)`.

Las categorías, iconos y colores son enums o listas de PHP validadas en la petición, no tablas.

**Cómo se representa un cambio de Frequency.** La fecha efectiva es mañana si existe una Completion con la fecha de hoy, y hoy en caso contrario. En una transacción se hace lo siguiente:

1. Se borran las filas con `effective_from` igual o posterior a la fecha efectiva, y también cualquier fila pendiente de mañana.
2. Se inserta la nueva fila, salvo que sea idéntica a la que ya estaba vigente antes.

Así, ir de semanal a mensual y volver el mismo día no rompe nada. El formulario muestra la última fila, aunque todavía esté pendiente, y Today usa la vigente hoy. Si se pasa a `monthly`, en la misma transacción se borran las Goals de semana y mes.

La alternativa descartada es un par `effective_from` y `effective_to` por fila, porque obliga a mantener dos fechas coherentes sin aportar información.

## 2. Cálculo de Streaks y Goals

Dos clases de PHP sin Eloquent ni reloj, `App\Support\Streaks` y `App\Support\Goals`. Descarto calcularlo en SQL (difícil de leer y de probar) y en JavaScript (duplicaría las reglas).

- **`Streaks`** recibe las frecuencias, los periodos de archivo, el conjunto de fechas cumplidas y `today`. Devuelve `current` y `best`. Ofrece además `isScheduled(fecha)`, que usan Today, el calendario y la validación al marcar. Hay una sola definición de "toca".
- **`Goals`** recibe el periodo, el objetivo, las fechas cumplidas y `today`. Devuelve `done` y `target`.

`today` se calcula una vez, en el borde, con la zona de la cuenta: `now($user->timezone)->toDateString()`. Desde ahí todo son fechas sin hora operadas en UTC, por lo que el cambio de hora no puede mover un día.

El algoritmo recorre día a día (o mes a mes) desde la primera Frequency hasta hoy. Con 30 Habits y 3 años son unas 33.000 iteraciones, así que no hace falta caché. Reglas:

- Un cambio de tipo pone `current` y `best` a cero y solo cuenta Completions desde su `effective_from`.
- Los días con `archived_on < d < restored_on` no existen para el cálculo, y cada archivo pone `current` a cero después de `archived_on`.
- El día o el mes en curso suma si está cumplido y no rompe si no lo está.

**Pruebas.** PHPUnit puro, sin base de datos, con un caso por fila y fechas fijas. Aparte, unos pocos tests de petición con `travelTo` comprueban que el controlador calcula bien `today`.

| Caso | Entrada | Resultado esperado |
|---|---|---|
| Día sin terminar | Diario, hechos del 21 al 25 de diciembre; hoy 26 sin marcar | `current` 5. El día 27, sin haber marcado el 26, `current` 0 y `best` 5 |
| Días no programados | Lunes y miércoles | El martes ni suma ni rompe |
| Cambio de días | Se añade el viernes hoy | Los viernes anteriores no rompen la racha |
| Cambio con hoy marcado | Hoy hecho y se quita el día de hoy | La fila vale desde mañana y hoy sigue sumando |
| Semanal a mensual | Cambio el 15 del mes | `current` y `best` 0; una Completion del día 3 no cumple ese mes; las Goals semanal y mensual desaparecen |
| Ida y vuelta el mismo día | Semanal, mensual, semanal | La racha no cambia |
| Archivar y recuperar | Racha 10, archivo 3 días, recupero | `current` 0, `best` 10; los días archivados no rompen |
| Archivar y recuperar el mismo día | Con hoy hecho | `current` 0, `best` intacta |
| Corregir el pasado | Se marca el hueco de hace 3 días | Las dos rachas se unen y `best` sube |
| Límites al marcar | Hoy, hoy-7, hoy-8, mañana, día no programado, día archivado | Solo se aceptan los dos primeros |
| Fin de año | Del 2026-12-28 al 2027-01-03 | La Streak sigue; la Goal semanal cuenta la semana entera; la anual y la mensual empiezan de cero el 1 de enero |
| Mensual entre años | Meses cumplidos de noviembre de 2026 a enero de 2027 | `current` 3 |
| Cambio de hora | `Europe/Madrid`, 2027-03-28 y 2027-10-31, a las 00:30 y 23:30 | Cada marca cae en su fecha local y no se salta ni se repite ningún día |

**Supuestos que Diego debe confirmar** (`PROJECT.md` no los cierra):

1. No se pueden marcar días anteriores a la creación del Habit, porque entonces no estaba programado.
2. Un Habit mensual admite una sola Completion por mes. Desmarcarlo desde Today borra la de ese mes solo si cae en los últimos 7 días; si es más antigua, el botón aparece hecho y deshabilitado.

## 3. Base de datos de los tests

**MySQL**, el mismo contenedor, con una base aparte `habit_tracker_test` creada por un script de inicialización. `RefreshDatabase` migra una vez y envuelve cada test en una transacción, y el volumen de MySQL no está en `/mnt/c`, así que el coste es bajo. La mayor parte de las reglas se prueba sin base de datos.

Descarto SQLite en memoria: es algo más rápido, pero difiere en intercalaciones, tipos de fecha y restricciones, y obligaría a sostener dos dialectos para una aplicación que solo correrá en MySQL.

## 4. Orden y alcance de los sprints

**Diego empieza a usarla a diario al terminar el Sprint 1.** Desde ese momento las migraciones son solo aditivas y no se ejecuta `migrate:fresh` sobre la base de desarrollo.

### Sprint 1: marcar hábitos desde el móvil

- Contenedores `app`, `mysql` y Mailpit, con `vendor/` y `node_modules/` en volúmenes con nombre.
- `composer.json`, `package.json` y los scripts `lint`, `typecheck`, `test` y `audit`, con la cobertura del 80 %.
- Registro con zona horaria, verificación del email, entrada con "remember me" y salida.
- Tablas `users`, `habits`, `habit_frequencies` y `completions`.
- Today: crear con "+" solo el nombre, marcar y desmarcar hoy sin recargar, Streak actual y mejor.
- Frequency fija semanal con todos los días, ya guardada en el historial.
- Aislamiento entre usuarios, enlaces de correo seguros y prueba real desde el móvil.

### Sprint 2: corregir y elegir días

- Pantalla Habit: calendario mensual, corrección de los últimos 7 días y rachas.
- Elegir días de la semana, con la regla de "desde hoy o desde mañana".
- Edición rápida en la tarjeta: nombre, días, Save y enlace al historial.
- Borrar con confirmación, para limpiar los Habits de prueba del Sprint 1.
- Comando de datos de ejemplo (`db:seed`, solo en `local`), que sirve además para medir.

### Sprint 3: gestión completa y hábitos mensuales

- Formulario completo ("More options"): descripción, Category, icono y color.
- Frequency mensual, sección "This month" y cambio de tipo con su aviso.
- Pantalla Habits: editar, archivar, recuperar, borrar y filtrar. Tabla `habit_archives`.
- Menú Settings con enlace a Habits y salida.

### Sprint 4: Goals y tema

- Tabla `goals`, definición y progreso en la pantalla Habit, límites por periodo y solo anual en mensuales.
- El cambio a mensual quita las Goals semanal y mensual.
- Tema System, Light y Dark guardado en la cuenta, en el menú Settings.

### Sprint 5: cuentas completas y cierre

- "Forgot password" y "Change password".
- Entrada con Google en `localhost` y vinculación (ADR 0004).
- Página Help, que se escribe al final para describir lo que de verdad hace la aplicación.
- README de portfolio con los pasos de arranque.

Accesibilidad y estados de carga, vacío y error se exigen en cada pantalla dentro de su sprint. No hay sprint de pulido.

Descarto empezar por un sprint de cuentas completas con Google: es trabajo que Diego no usa a diario y retrasaría la primera marca.

## 5. Umbrales de rendimiento

El código montado desde `/mnt/c` es el factor dominante. Con `vendor/` en un volumen se evita leer miles de ficheros por el montaje.

**Condiciones comunes.** En el ordenador, contra `http://localhost`, con OPcache activo, `APP_DEBUG=false`, tras una petición de calentamiento, mediana de 5 peticiones. Se mide con `curl -w '%{time_total}'` y la cookie de sesión copiada del navegador, o con la pestaña Network de las herramientas del navegador. Las consultas se cuentan en un test de PHPUnit con `DB::enableQueryLog()`, que es determinista.

| Sprint | Umbral | Cómo se mide |
|---|---|---|
| 1 | Today con 10 Habits responde en menos de 800 ms; marcar, en menos de 800 ms; `npm run test` tarda menos de 120 s | `curl`; `time` sobre `docker compose run` |
| 1 | El botón cambia de aspecto en menos de 100 ms tras pulsarlo y se revierte si falla | Pestaña Performance del navegador |
| 2 | La pantalla Habit con 2 años de historial responde en menos de 1 s | `curl` sobre los datos de ejemplo |
| 3 | Today con 30 Habits y 3 años responde en menos de 1 s con 8 consultas o menos, igual que con 1 Habit | `curl` y test de consultas |
| 3 | `Streaks` procesa 30 Habits y 3 años en menos de 200 ms | Test unitario con `hrtime`, con PCOV cargado |
| 4 | Las Goals no añaden más de 1 consulta por pantalla | Test de consultas |
| 5 | El correo de recuperación aparece en Mailpit en menos de 5 s | Manual |

Si un umbral de tiempo falla, lo primero es comprobar OPcache y los volúmenes, no optimizar código.

## 6. Seguridad en la wifi

### Imprescindible en el Sprint 1

- **Cabecera Host en los enlaces.** Laravel genera los enlaces de los correos a partir de la petición, y `trustHosts` **no actúa en el entorno `local` ni en los tests** (método `shouldSpecifyTrustedHosts` del middleware `TrustHosts` en 13.49.0). No sirve como defensa aquí. La solución es construir los enlaces de `VerifyEmail` y `ResetPassword` siempre desde `APP_URL` (`http://localhost:<puerto>`), con `createUrlUsing`. En la verificación, el origen debe fijarse al firmar para que la firma sea válida. Los correos solo se leen en el ordenador, así que `localhost` es el destino correcto aunque la petición venga del móvil. Un test envía la petición con un `Host` falso y revisa el enlace. No se fuerza el origen en toda la aplicación, porque rompería las páginas servidas al móvil.
- **`APP_DEBUG=false`** en el `.env` de uso diario: la página de depuración se vería desde toda la wifi.
- **Cookies sin HTTPS.** `SESSION_SECURE_COOKIE=false`, `HttpOnly` y `SameSite=lax` por defecto, `SESSION_DOMAIN` sin definir. CSRF activo y el `fetch` envía el token.
- **Límite de intentos.** El de Fortify, 5 por minuto por email e IP, sin cambios, y el de reenvío de verificación. Con Docker Desktop todas las peticiones pueden llegar con la misma IP; para un solo usuario es aceptable.
- **Aislamiento.** Toda consulta parte de `$request->user()->habits()`, y el acceso a un Habit ajeno devuelve 404. Cada ruta tiene su test.
- MySQL y Mailpit solo en `127.0.0.1`, y Apache sirviendo únicamente `public/`.

### En el Sprint 5, con Google

- Solo se vincula si Google devuelve `email_verified` verdadero. Se busca primero por `google_id` y después por email.
- Si la cuenta local no estaba verificada, se anula la contraseña, se borran sus sesiones y se cambia `remember_token`.
- La URL de retorno sale de la configuración, nunca de la petición. No se usa `stateless()`.
- El botón se muestra solo si el host es `localhost`. Es comodidad, no seguridad.
- En el registro con Google, la zona horaria se guarda en la sesión antes de ir a Google.

### Puede esperar

HTTPS, `trustHosts`, cabeceras como CSP, doble factor, passkeys y límite en el registro. Las funciones de Fortify que el MVP no pide se desactivan.

## 7. Riesgos y qué dejar fuera

1. **Lentitud de `/mnt/c`.** Haría incómodo tanto el desarrollo como el uso. Se ataca en el Sprint 1 con volúmenes y OPcache, y se mide antes de seguir. Si no basta, mover el repositorio al sistema de ficheros de WSL es decisión de Diego.
2. **Reglas de Streak con historial mal interpretadas.** Los errores aparecen semanas después y minan la confianza. Se ataca con la tabla de casos escrita antes que el código y confirmando los dos supuestos del apartado 2.
3. **El Sprint 1 se alarga y Diego no empieza a usarla.** Junta entorno, cuentas y primera pantalla, y el móvil puede fallar por el cortafuegos de Windows o por un cambio de IP. Se ataca limitándolo a la lista anterior y probando el móvil en cuanto responda una página.

| Sprint | Queda fuera |
|---|---|
| 1 | Edición, borrado, elegir días, Category, icono, color, calendario, recuperación de contraseña, Google, tema |
| 2 | Mensual, archivo, pantalla Habits, formulario completo, Goals |
| 3 | Goals, tema, Google, Help |
| 4 | Google, recuperación y cambio de contraseña, Help |
| 5 | Todo lo del OutOfScope. Nada nuevo entra para cerrar el MVP |

En ningún sprint hay capa de repositorios, eventos, colas, caché de Streaks, API JSON aparte ni librería de componentes.

## Avisos para Diego

- **Los comandos de comprobación no coinciden.** `PROJECT.md` dice que `npm run ...` revisa el PHP dentro de Docker y el JavaScript en el ordenador, y `docs/checks.json` llama a `npm run ...` desde el ordenador. Lo decidido ahora es `docker compose run --rm app npm run ...`, con Node dentro de la imagen. Hay que actualizar los dos ficheros en el Sprint 1. No afecta a ningún ADR.
- No he encontrado ningún problema que obligue a reabrir los ADR ni el OutOfScope.
