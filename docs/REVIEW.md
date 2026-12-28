# Revisión del Sprint 3

- **Rango:** `sprint-2.3..HEAD`, con `HEAD` en `2c2f37f` (23 commits, 80 ficheros, 36 de ellos nuevos).
- **Fecha:** 2026-12-28.
- **Resultado:** ningún P1 y quince P2, dos de ellos de la checklist de Diego. No se ha corregido nada: esta fase solo escribe en `docs/` y en `.workflow/STATE.md`.

Un **P1** pierde datos, abre un agujero de seguridad o impide el flujo principal, y se arregla antes de seguir. Un **P2** es un fallo en un caso concreto, o un problema de diseño que encarece los próximos tickets.

El punto 1 es el más urgente: guarda una marca en el día equivocado sin avisar, y antes de este sprint no pasaba. No es P1 porque exige dejar Today a la vista durante la medianoche y la marca se puede corregir durante 7 días.

La revisión anterior, la del Sprint 2, está en el commit `6048000`. Sus puntos 1 a 9 se repartieron en los tickets del Sprint 3. El 10 sigue abierto y es el punto 13 de esta.

## P1

Ninguno.

## P2: comportamiento

### 1. Today abierta durante la medianoche marca el día anterior sin avisar

`app/Models/Habit.php:106`, `public/js/today.js:11` y `public/js/day.js:27`. Today envía la fecha con la que se cargó. Antes el servidor solo admitía hoy y respondía 422; desde el ticket 10 admite también los 7 días anteriores. La pantalla solo comprueba la fecha al cargar o al volver a ella, así que una pestaña que no deja de verse nunca se entera del cambio.

**Reproducido** cambiando la cuenta a una zona horaria en la que ya era día 29, con Today abierta en el 28: el botón quedó en «hecho», sin aviso, y la marca se guardó el 28. Al recargar, el 29 salía sin marcar. Contradice la historia 28 de `SPEC.md`.

**Arreglo:** antes de enviar, Today compara su fecha con la de hoy en la zona de la cuenta y, si no coinciden, se recarga.

### 2. Cambiar el nombre desde una pantalla antigua deshace un cambio de días

`app/Http/Controllers/HabitController.php:62` y `app/Models/Habit.php:64`. El formulario envía siempre el nombre y los siete días tal como se cargaron, y el servidor los toma como una frecuencia nueva.

**Reproducido** con dos sesiones: una cargó la pantalla, la otra cambió los días a lunes, miércoles y viernes, y la primera guardó solo un nombre corregido. Los días volvieron a los antiguos, sin ningún mensaje. El caso real es tener la aplicación abierta en el móvil y en el ordenador.

**Arreglo:** enviar también los días con los que se cargó el formulario y no tocar la frecuencia si el usuario no los ha cambiado.

### 3. Dos correcciones seguidas pueden dejar una racha antigua en la pantalla

`public/js/habit.js:17`. Cada día espera su propia respuesta, pero todos escriben en la misma racha, y se queda la última respuesta que llega aunque sea la más antigua.

**Reproducido solo de forma forzada**, retrasando 600 ms la primera respuesta: la pantalla mostró «Streak 0» y la racha real era 4. En 40 intentos sin retraso no ocurrió, así que en la práctica depende de una wifi irregular. Las marcas se guardan bien y al recargar se corrige.

**Arreglo:** pintar solo las rachas de la última petición enviada.

### 4. Las vistas compiladas en `/tmp` pueden dejar la aplicación en error 500

`compose.yaml:9`. En `/tmp` cada usuario solo puede sustituir sus propios ficheros. Si `root` compila las vistas con una orden de artisan, Apache no puede actualizarlas después.

**Reproducido** en un contenedor aparte: tras `php artisan view:cache` y con una plantilla más reciente, la página de entrada respondió 500. Además, `php artisan view:clear` borró todo lo que había en `/tmp`, no solo las vistas. Hoy el contenedor real está bien, porque sus vistas son de Apache. Si ocurre, `docker compose exec app php artisan view:clear` lo arregla.

**Arreglo:** una carpeta propia para las vistas, creada en el `Dockerfile` y propiedad de `www-data`. Hay que volver a medir Today después.

### 5. Editar un hábito mientras se borra responde 500

`app/Models/Habit.php:97`. La edición bloquea la fila del hábito, pero no mira si todavía existe. Si otra petición lo acaba de borrar, intenta guardar una frecuencia sin hábito y la base la rechaza.

**Reproducido** al cambiar los días y también al cambiar solo el nombre. No se guarda nada incorrecto. Marcar en la misma situación responde 422, que es aceptable.

**Arreglo:** responder 404 si la fila ya no existe. Va junto con el punto 7.

### 6. Un nombre enviado en forma de lista rompe la página siguiente

`resources/views/components/habit-edit.blade.php:7`. El servidor rechaza bien el dato, pero la vista intenta volver a enseñar lo que se envió y falla.

**Reproducido** enviando `habit_name[]` a mano: la validación lo rechaza y la página siguiente responde 500. La interfaz nunca envía eso, y solo afecta a la sesión de quien lo hace. Es el menos importante de la lista.

**Arreglo:** enseñar el valor enviado solo si es texto.

## P2: diseño

### 7. La regla de los cambios de frecuencia fallará con los hábitos mensuales

`app/Models/Habit.php:64-84`, `app/Domain/Timeline.php:24-35` y `app/Domain/Calendar.php:35`. `Habit::edit` compara números guardados y no distingue «no hay frecuencia» de «frecuencia mensual», porque las dos serán un valor vacío ([ADR 0012](./adr/0012-frecuencia-mensual-sin-dias.md)).

Hoy no puede ocurrir. Si el ticket 13 conserva esa comparación, pasar a mensual un hábito creado hoy y sin marcar borraría su única frecuencia sin guardar la nueva: el hábito desaparecería de Today y su pantalla fallaría. Es una deducción a partir del código.

**Arreglo:** que `Timeline` decida qué cambia, compare frecuencias y calcule la fecha efectiva, y que no se pueda construir vacía. `Habit` solo guardaría el resultado. **Es el cambio que conviene hacer primero en el Sprint 4**; los tickets 14 y 17 necesitan la misma fecha efectiva.

### 8. Cada acción busca por su cuenta el hábito del usuario

`app/Http/Controllers/HabitController.php:25`, `:53` y `:70`, y `app/Http/Controllers/CompletionController.php:17` y `:25`. Las cinco lo hacen bien, pero que un hábito ajeno responda 404 depende de que cada acción nueva lo recuerde.

**Arreglo:** resolver el hábito una sola vez en la ruta, siempre entre los del usuario conectado. Ya estaba aplazado al Sprint 4.

### 9. Today repite el formulario de edición en cada tarjeta

`resources/views/today.blade.php:45`. Con 20 hábitos, los formularios son 46 de los 86 KB de la página (54 %). Por ese coste se copió a mano el componente de campo, y el formulario puede crecer con el ticket 13.

**Arreglo:** un solo formulario que se rellena con los datos de la tarjeta que se abre.

### 10. El calendario reparte mal el trabajo entre el dominio y la vista

`app/Domain/Calendar.php:32` y `resources/views/habit.blade.php:1-9`, `:58` y `:69`. La clase del dominio valida el mes tal como llega en la petición. La vista calcula las semanas y vuelve a decidir si un día está pendiente o fallado.

**Arreglo:** validar el mes en el controlador y que `Calendar` entregue semanas de días ya resueltos.

### 11. La recarga al volver a la página está repetida y depende del orden

`public/js/day.js:36`, `public/js/habits.js:3`, `public/js/today.js:32` y `public/js/habit.js:25`. `watchDay` tiene que ser lo último de cada pantalla, porque lanza un error si el navegador no conoce la zona horaria. Solo lo protege un comentario.

**Arreglo:** un único módulo que trate ese caso por dentro. Se puede hacer junto con el punto 1.

### 12. La división del CSS no corresponde a las pantallas

`public/css/habit.css:2` y `public/css/habits.css:34` y `:154`. `habit.css` contiene la cabecera que también usa Habits, `habits.css` contiene reglas globales y todas las páginas cargan las tres hojas. Los dos nombres se distinguen por una letra.

**Arreglo:** pasar lo compartido a `app.css` y nombrar las otras dos por su contenido, cuando se toque esa zona.

### 13. La comprobación de navegador sigue creciendo dentro de una cadena de shell

`tests/browser/long-name.sh:24-44` y `tests/browser/long-name.php:23-28`. Es el punto 10 de la revisión anterior: pasó de 5 a 11 selectores y ninguna de las cuatro comprobaciones la ejecuta.

**Arreglo:** llevar el JavaScript a su propio fichero la próxima vez que haga falta un caso.

## P2: hallazgos de Diego

Salen de [la checklist](./review/checklist-diego.md), que Diego rellenó el 2026-12-28.

### 14. Los campos vacíos se avisan con el mensaje del navegador

`resources/views/components/field.blade.php:11` y `resources/views/components/habit-edit.blade.php:28`. Con el nombre en blanco sale el aviso propio del navegador, en su idioma y con su aspecto. Diego quiere que lo muestre la página, como ya hace al guardar sin ningún día.

El servidor ya devuelve ese aviso y la página lo sabe enseñar: se comprobó enviando un nombre con solo espacios. El campo compartido también lo usan las pantallas de cuenta y el diálogo de crear un hábito.

**Arreglo:** añadir `novalidate` a los formularios. Se propone hacerlo en todos, para que los avisos sean iguales y estén en inglés. Hay que revisar que un correo mal escrito y una contraseña corta también se expliquen en la página.

### 15. Quien pruebe la demo no sabe dónde está el correo de verificación

`resources/views/auth/verify-email.blade.php:14`. La pantalla dice que se ha enviado un enlace, pero los correos no salen del ordenador. Según Diego, cualquiera lo buscaría en su correo normal y no encontraría nada.

**Arreglo:** en el entorno local, indicar en esa pantalla que el correo está en `http://localhost:8025` y que solo se abre desde el ordenador.

## Orden propuesto

1. Puntos 1 y 2: guardan datos que el usuario no quería.
2. Puntos 5, 7 y 8, en un ticket previo al 13.
3. Puntos 3, 4, 6, 9, 14 y 15, durante el Sprint 4.
4. Puntos 10 a 13, cuando se toque cada zona.

Diego aprobó este reparto el 2026-12-28: un ticket para los puntos 1 y 2, otro previo al 13 para los puntos 5, 7 y 8, y los del tercer grupo durante el Sprint 4. Los tickets aún no están escritos.

## Respuestas de Diego

- **Se queda como está:** guardar sin mensaje de confirmación, la página 404, los días anteriores a crear el hábito como «Not scheduled», el límite de 7 días, «Best», la lista de Habits sin rachas, el botón de marcar a la izquierda con la letra grande y las dos formas de abrir la edición.
- **Velocidad:** no nota esperas, tampoco con la peor wifi.
- **Aviso nuevo de `audit`:** lo deja a criterio de la IA. Se mantiene la regla actual: un aviso detiene el sprint hasta que se resuelve.
- **Portfolio:** todavía no lo enseñaría. El `README.md` se escribe con la primera versión completa. Antes de enseñarlo quiere cambiar los ficheros del flujo de trabajo y de Claude que no son parte del proyecto. Qué hacer con ellos se decide al terminar el MVP.
- **Cambiar de mes:** al principio no supo cómo hacerlo. La flecha solo aparece si el hábito ya existía el mes anterior. Con esa explicación, Diego lo deja como está.

## Seguridad

No hay vulnerabilidades en lo revisado. Se comprobó con dos cuentas contra una aplicación desechable:

- **Acceso:** ver, editar, borrar, marcar y desmarcar un hábito ajeno responde 404 en los diez intentos.
- **CSRF:** editar y borrar sin token responde 419.
- **HTML:** un hábito llamado `<img src=x onerror=alert(1)>` se muestra como texto en Today, Habits y su pantalla, también en la confirmación de borrado.
- **Base de datos:** el código del rango no compone consultas con texto del usuario.
- **Caché:** las tres pantallas con sesión envían `no-store`. Tras salir, «atrás» lleva a la entrada.
- **Ficheros privados:** `/.env`, `/.git/config` y `/composer.json` responden 404, y `/storage/logs/laravel.log`, 403.
- **Repositorio:** no hay contraseñas reales, claves ni copias de la base en el rango. La única contraseña que aparece es la de un MySQL desechable de pruebas. `.env.example` no está en el rango.

## Interfaz

Se recorrió registro, correo de verificación, primer hábito, marcar, historial, corregir un día, editar, borrar, listas vacías, fallo de red, sesión caducada y salida. Se hizo a 390 px, más vistas a 320 y 1280 px.

- **Accesibilidad:** la auditoría automática no encontró infracciones en ninguna pantalla revisada. Today, Habits y la pantalla del hábito se auditaron en claro y en oscuro; las de cuenta y las listas vacías, solo en claro.
- **Tamaño:** a 320 px no hay desplazamiento lateral, tampoco en el calendario con la letra al doble. Cada día mide 39 por 48 px, y el domingo del formulario baja solo a otra fila.
- **Teclado:** el foco se ve siempre, un día se corrige con la barra espaciadora y la confirmación de borrado empieza en Cancel.
- **Velocidad:** el botón cambia en menos de 1 ms y el servidor responde en 58 a 90 ms en seis toques. Es una medida informal, no la del ADR 0010.

Se le preguntó a Diego por cuatro detalles en [la checklist](./review/checklist-diego.md), y no pidió cambiar ninguno: guardar no muestra confirmación, un hábito que deja de tocar hoy desaparece sin mensaje, sin red el formulario acaba en la página de error del navegador y una sesión caducada vuelve a la entrada sin explicación.

## Cómo se ha revisado

| Paso | Resultado |
|---|---|
| `thermo-nuclear-code-quality-review` | Hecho. De ahí salen el punto 5 y los puntos 7 a 13. |
| `code-review xhigh` | Hecho. Cuatro hallazgos, los puntos 1 a 4, comprobados después uno a uno. |
| `security-review` | **No se ejecutó.** El remoto `origin` existe, pero la skill falla porque no hay referencia `origin/HEAD`. Además, `origin/main` ya está en `HEAD` y no habría encontrado cambios. Se sustituyó por una revisión manual del rango, de la que sale el punto 6. |
| `improve-codebase-architecture` | Hecho, sin subagente y sin la ronda de preguntas. Cinco propuestas, que coinciden con los puntos 7 a 11. El informe visual está en la carpeta temporal del ordenador, `architecture-review-20261228-sprint3.html`. |
| Flujo con `agent-browser` | Hecho contra una aplicación y una base desechables, ya eliminadas. No se tocó la base real ni la de tests. |

No se repitieron las cuatro comprobaciones ni la medida del ADR 0010: VERIFY las pasó sobre `2491ff0` y desde entonces solo han cambiado documentos.
