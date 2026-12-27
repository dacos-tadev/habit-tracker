# Sprints del MVP

Los sprints salen de [`SPEC.md`](./SPEC.md), y su orden se explica en el [ADR 0007](./adr/0007-orden-de-los-sprints.md). Cada uno toca la base de datos, el servidor, la interfaz y los tests, y se puede enseñar al terminar. Los tickets están en `.scratch/mvp/issues/`.

Las líneas `aceptacion:` y `perf:` son los criterios de VERIFY. Los tiempos se miden según el [ADR 0010](./adr/0010-rendimiento-con-peticiones-espaciadas.md). En todos los sprints, además, los cuatro comandos de comprobación de [`PROJECT.md`](./PROJECT.md) terminan con código 0. Lo que pide una confirmación de Diego no se da por cumplido sin ella.

## Sprint 1

**Entrar desde el ordenador y el móvil.** Diego se registra, verifica su email y entra desde los dos dispositivos. Este sprint comprueba también lo que podría invalidar el plan: el acceso por la wifi y la lentitud de `/mnt/c`.

Tickets:

- [01: Laravel en Docker con las cuatro comprobaciones](../.scratch/mvp/issues/01-laravel-en-docker.md)
- [02: Registrarse, entrar y salir](../.scratch/mvp/issues/02-registro-entrada-y-salida.md)
- [03: Verificar el email](../.scratch/mvp/issues/03-verificar-el-email.md)

aceptacion: Los cuatro comandos de comprobación terminan con código 0, y la cobertura de PHP es del 80 % o más.

aceptacion: Un visitante se registra, recibe el correo en Mailpit, abre el enlace y llega a Today vacía. Antes de verificar, Today no se puede abrir.

aceptacion: La cuenta guarda la zona horaria del navegador, y un registro sin zona válida se rechaza con un mensaje.

aceptacion: Con una cabecera Host falsa en el registro, el enlace del correo empieza por `http://localhost:8000`.

aceptacion: El sexto intento de entrada en un minuto, tras cinco fallos, se rechaza aunque la contraseña sea correcta.

aceptacion: El usuario de MySQL de los tests recibe un error de permisos al leer la base real, y `php artisan migrate:fresh` se niega a ejecutarse contra ella.

aceptacion: Por la IP de la wifi, `/.env`, `/.git/config` y `/composer.json` no devuelven su contenido.

aceptacion: Diego confirma que entra y sale desde su móvil por la wifi.

perf: La pantalla de entrada responde con un p95 de 800 ms o menos. Se mide con el comando de rendimiento: contenedores arrancados y 20 peticiones separadas 3 segundos, contra `http://localhost` dentro de `app`.

perf: `docker compose run --rm app npm run test` tarda 60 segundos o menos con MySQL ya arrancado, medido con `time`.

## Sprint 2

**Marcar cada día.** Diego crea hábitos diarios, los marca y ve su racha. Desde aquí la usa a diario y hay datos reales que proteger.

Tickets:

- [04: Crear un hábito y marcarlo hoy](../.scratch/mvp/issues/04-crear-y-marcar-hoy.md)
- [05: Ver la racha en la tarjeta](../.scratch/mvp/issues/05-racha-en-la-tarjeta.md)
- [06: Usuario de demostración](../.scratch/mvp/issues/06-usuario-de-demostracion.md)
- [07: Copiar y restaurar la base de datos](../.scratch/mvp/issues/07-copiar-y-restaurar.md)
- [08: Actualizar la pestaña de ayer](../.scratch/mvp/issues/08-pestana-de-ayer.md)

aceptacion: Con el botón "+" y solo un nombre se crea un hábito que aparece en Today sin marcar y con racha 0.

aceptacion: Un toque marca el hábito y sube la racha sin recargar la página; otro lo desmarca y la baja.

aceptacion: Si el servidor falla al marcar, el botón vuelve a su estado y aparece un mensaje.

aceptacion: Con 5 días seguidos hechos y hoy pendiente, la racha actual es 5. Al día siguiente sin marcar es 0, y la mejor sigue en 5.

aceptacion: Marcar un hábito de otro usuario responde 404 y no guarda nada.

aceptacion: Una petición de marcar sin token CSRF, enviada por la IP de la wifi, responde 419. Desde la interfaz, por la misma IP, funciona.

aceptacion: Una pestaña abierta el día anterior se recarga una sola vez al volver a ella y muestra el día de hoy.

aceptacion: El comando de datos de ejemplo crea el usuario de demostración, no duplica nada al repetirlo y se niega a funcionar fuera del entorno local.

aceptacion: Una copia de la base de datos se restaura en otra base y contiene los mismos hábitos y marcas.

aceptacion: Diego confirma que crea y marca un hábito desde su móvil.

perf: Today y la acción de marcar responden con un p95 de 800 ms o menos cada una, con el usuario de medida (20 hábitos). Se mide con el comando de rendimiento: 20 peticiones separadas 3 segundos por cada una.

perf: Today hace 8 consultas o menos, y las mismas con 1 hábito que con 20, comprobado con un test.

## Sprint 3

**Corregir y elegir días.** Diego revisa el historial, arregla olvidos, elige qué días toca cada hábito y borra los que sobran. Antes se corrigen los fallos que encontró la [revisión del Sprint 2](./REVIEW.md). Los tickets se hacen en el orden de la lista, que no es el de su número.

Tickets:

- [26: Restaurar aunque la base esté dañada](../.scratch/mvp/issues/26-restaurar-base-danada.md)
- [27: Today no engaña cuando algo falla](../.scratch/mvp/issues/27-avisos-y-copias-antiguas.md)
- [28: Una sola búsqueda de los días que tocan](../.scratch/mvp/issues/28-una-sola-busqueda-de-dias.md)
- [09: Ver el historial en un calendario mensual](../.scratch/mvp/issues/09-calendario-mensual.md)
- [10: Corregir los últimos 7 días](../.scratch/mvp/issues/10-corregir-siete-dias.md)
- [29: Lista mínima de Habits](../.scratch/mvp/issues/29-lista-minima-de-habits.md)
- [11: Elegir los días y edición rápida](../.scratch/mvp/issues/11-elegir-dias-y-edicion-rapida.md)
- [12: Borrar un hábito con confirmación](../.scratch/mvp/issues/12-borrar-un-habito.md)

aceptacion: En un MySQL desechable, `db-restore` restaura una copia aunque la base no exista, tras una segunda confirmación. Si la importación falla, dice cómo volver a la copia anterior.

aceptacion: Con dos hábitos que no se guardan, los dos avisos siguen visibles. Tras 10 segundos sin respuesta, el mensaje no afirma que no se guardó.

aceptacion: Después de cerrar la sesión, el botón «atrás» no enseña los hábitos. Después de corregir un día, «atrás» enseña en Today la racha nueva.

aceptacion: El calendario de un hábito muestra los días hechos, no hechos y no programados del mes, y permite ver los meses anteriores.

aceptacion: Se pueden marcar hoy y los 7 días anteriores. El servidor rechaza mañana, hace 8 días y un día no programado.

aceptacion: Con 9 días y un único hueco hace 3 días, corregirlo deja la racha actual en 9.

aceptacion: Un hábito de lunes y miércoles no aparece en Today el martes, y ese martes ni suma ni rompe la racha.

aceptacion: Añadir el viernes a un hábito de lunes y miércoles conserva la racha y no cuenta los viernes anteriores como fallos.

aceptacion: Si hoy está marcado, el cambio de días empieza mañana y la marca de hoy se conserva.

aceptacion: Cambiar los días y deshacerlo el mismo día deja la racha como estaba.

aceptacion: Un hábito que hoy no toca se alcanza desde Habits y se puede editar.

aceptacion: Borrar un hábito pide confirmación y elimina también su historial.

aceptacion: Diego confirma que corrige un día y cambia los días de un hábito desde su móvil.

perf: La pantalla de un hábito con 3 años de historial responde con un p95 de 800 ms o menos, medido con el comando de rendimiento, y hace 8 consultas o menos, comprobado con un test.

perf: El cálculo de las rachas de 20 hábitos con 3 años de historial tarda 100 ms o menos, medido en un test con `hrtime`, sin contar la base de datos.

## Sprint 4

**Hábitos mensuales.** Diego sigue lo que hace una vez al mes y puede cambiar un hábito de tipo sabiendo qué pierde.

Tickets:

- [13: Hábitos mensuales y sección This month](../.scratch/mvp/issues/13-habitos-mensuales.md)
- [14: Cambiar entre semanal y mensual con aviso](../.scratch/mvp/issues/14-cambiar-de-tipo.md)

aceptacion: "More options" abre el formulario completo, y un hábito mensual creado ahí aparece en "This month", debajo de los hábitos de hoy.

aceptacion: Un hábito mensual marcado sigue hecho hasta el último día del mes y aparece pendiente el día 1 del siguiente.

aceptacion: Dos marcas en días distintos del mismo mes, enviadas a la vez, dejan una sola guardada.

aceptacion: Un hábito mensual cumplido hace más de 7 días muestra el botón hecho, desactivado y con la fecha.

aceptacion: Con tres meses seguidos cumplidos, la racha es 3 y no se rompe durante el mes en curso.

aceptacion: Cambiar entre semanal y mensual muestra un aviso antes de guardar. Al confirmar sin haber marcado hoy, las dos rachas quedan en 0 y las marcas siguen en el calendario.

aceptacion: Diego confirma que las dos secciones se distinguen bien en su móvil.

perf: Today responde con un p95 de 800 ms o menos y hace 8 consultas o menos con 20 hábitos, 5 de ellos mensuales, y 10 cambios de frecuencia por hábito. El tiempo se mide con el comando de rendimiento, y las consultas, con un test.

## Sprint 5

**Gestión y archivo.** Diego organiza todos sus hábitos en una pantalla, les da categoría y aspecto, y archiva los que ya no sigue.

Tickets:

- [15: Descripción, categoría, icono y color](../.scratch/mvp/issues/15-categoria-icono-y-color.md)
- [16: Pantalla Habits con filtro por categoría](../.scratch/mvp/issues/16-pantalla-habits.md)
- [17: Archivar y recuperar un hábito](../.scratch/mvp/issues/17-archivar-y-recuperar.md)

aceptacion: Un hábito se puede guardar con descripción de hasta 280 caracteres, categoría, icono y color. El servidor rechaza valores fuera de las listas.

aceptacion: Elegir una categoría propone icono y color, y no pisa los que el usuario ya ha cambiado.

aceptacion: Habits muestra todos los hábitos y los filtra por categoría. Una categoría sin hábitos muestra un mensaje propio.

aceptacion: Archivar un hábito con racha 10 lo quita de Today, deja la racha actual en 0 y la mejor en 10. Al recuperarlo conserva la mejor y el historial.

aceptacion: El servidor rechaza editar o marcar un hábito archivado, y los días archivados no rompen la racha.

aceptacion: Archivar, recuperar y archivar de nuevo el mismo día funciona sin errores.

aceptacion: Diego confirma que gestiona sus hábitos desde el móvil y desde el ordenador.

perf: Habits responde con un p95 de 800 ms o menos y hace 8 consultas o menos con 50 hábitos, 20 de ellos archivados. El tiempo se mide con el comando de rendimiento, y las consultas, con un test.

## Sprint 6

**Metas, tema y ayuda.** Diego se pone objetivos, elige el tema y tiene una página que explica las reglas.

Tickets:

- [18: Fijar metas y ver su progreso](../.scratch/mvp/issues/18-metas-y-progreso.md)
- [19: Menú Settings y tema](../.scratch/mvp/issues/19-settings-y-tema.md)
- [20: Página Help](../.scratch/mvp/issues/20-pagina-help.md)

aceptacion: Un hábito semanal admite una meta por semana, mes y año, y muestra el progreso de cada una. Se pueden cambiar y quitar.

aceptacion: Una marca del 31-12-2026 y otra del 1-1-2027 suman 2 en la semana, 1 en enero y 1 en 2027.

aceptacion: Un hábito mensual solo admite una meta anual de 1 a 12, también si la petición se envía a mano.

aceptacion: Al pasar a mensual un hábito con metas de 3 por semana, 12 por mes y 200 por año, el aviso lo explica y las tres desaparecen. Con una anual de 10, esa se conserva.

aceptacion: El tema elegido se guarda en la cuenta y aparece al entrar desde otro navegador. System sigue el tema del dispositivo.

aceptacion: El menú Settings está en todas las pantallas principales y se maneja solo con el teclado.

aceptacion: Help responde a las ocho preguntas que enumera `docs/PROJECT.md`.

aceptacion: Diego confirma que los dos temas se leen bien en su móvil.

perf: La pantalla de un hábito con tres metas hace las mismas consultas que sin metas, comprobado con un test.

perf: La primera carga de Today pesa 150 KB o menos entre HTML, CSS, JavaScript e iconos, sin comprimir y con el usuario de demostración. Se suma con `curl -w '%{size_download}'`.

## Sprint 7

**Contraseñas y Google.** Diego recupera y cambia su contraseña, y entra con Google desde el ordenador. Con este sprint se completa el MVP.

Tickets:

- [21: Recuperar la contraseña olvidada](../.scratch/mvp/issues/21-recuperar-la-contrasena.md)
- [22: Cambiar la contraseña](../.scratch/mvp/issues/22-cambiar-la-contrasena.md)
- [23: Entrar con Google y vincular la cuenta](../.scratch/mvp/issues/23-entrar-con-google.md)

aceptacion: "Forgot password" envía un correo cuyo enlace permite elegir otra contraseña. La anterior deja de servir, y el enlace no funciona dos veces.

aceptacion: Con una cabecera Host falsa, el enlace de recuperación empieza por `http://localhost:8000`.

aceptacion: Abrir el enlace con la sesión iniciada muestra la pantalla que pide salir. Al salir y abrirlo de nuevo, el cambio funciona. Se prueba en la aplicación real.

aceptacion: Change password pide la contraseña actual. En una cuenta sin contraseña muestra cómo crearla.

aceptacion: Entrar con Google, con la respuesta simulada en un test, usa la cuenta local verificada que tiene el mismo email y conserva sus hábitos y su contraseña.

aceptacion: Si la cuenta local no estaba verificada, tras entrar con Google no sirven su contraseña, sus sesiones ni su cookie de recuerdo.

aceptacion: Si Google indica que el email no está verificado, no se crea ni se vincula ninguna cuenta.

aceptacion: El botón de Google aparece en `localhost` y no aparece por la IP de la wifi, donde sus rutas responden 404.

aceptacion: Diego confirma una entrada real con su cuenta de Google y una entrada desde el móvil con la contraseña creada por correo.

perf: El envío del formulario de entrada responde con un p95 de 1.500 ms o menos, medido con el comando de rendimiento. El margen es mayor porque comprobar la contraseña es lento a propósito.

perf: El correo de recuperación aparece en Mailpit 5 segundos o menos después de pedirlo, medido con un script que consulta la API de Mailpit.
