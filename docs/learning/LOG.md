# LOG de aprendizaje

Registro de lo que se decide y se aprende en cada fase. La skill `/cierre` añade una entrada al final con `>>`; las entradas de fases ya cerradas no se tocan.

Cada entrada lleva una cabecera de nivel 2 con la fecha, la fase y el ticket, y debajo estas líneas, en prosa completa:

- `D:` la decisión y la alternativa descartada.
- `C:` el concepto que hay detrás.
- `E:` el error y la lección.
- `R:` una o varias etiquetas de `~/.claude/workflow/roadmap.txt`.

## 2026-12-26 · define · Definición del proyecto
D: Usamos Laravel con Fortify y Socialite en lugar de PHP sin framework, porque el MVP incluye verificación del email, recuperación de contraseña y entrada con Google.
C: En OAuth, el proveedor devuelve al usuario a una URL registrada de antemano; Google exige HTTPS y rechaza las IP, salvo en localhost.
E: Git firmaba los commits con el Gmail personal y el repositorio iba a ser público; la lección es revisar la autoría antes de la primera subida.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-26 · plan · Plan del MVP
D: El primer sprint solo permite entrar desde el ordenador y el móvil, en lugar de marcar ya hábitos, porque así se mide pronto si el código en el disco de Windows responde a tiempo.
C: Linux asigna los grupos de un proceso cuando se abre la sesión, y los programas que nacen de él los heredan; añadir después al usuario a un grupo no cambia los que ya están en marcha.
E: Docker respondía con un error de permisos aunque la integración con WSL ya estaba activa, porque tmux se había abierto antes; la lección es comparar los grupos de la sesión con los del usuario antes de cambiar la configuración.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-26 · build · Sprint 1
D: El enlace de verificación se firma sobre una copia del generador de URL, en lugar de fijar el origen en toda la aplicación, para que el móvil conserve el suyo.
C: Clonar un objeto en PHP copia sus referencias internas sin duplicarlas, así que la copia puede seguir usando piezas que pertenecen al original.
E: El test con un Host falso pasaba aunque el origen fijo fallaba tras generar una ruta; la lección es probar también el estado previo que cambia el resultado.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-26 · verify · Sprint 1
D: Probamos la negativa de migrate:fresh contra un MySQL desechable llamado habit_tracker, en lugar de la base real, porque un fallo de la protección habría borrado los datos.
C: La firma de un enlace de Laravel incluye el origen, así que el mismo enlace abierto por otra dirección o por otro puerto deja de ser válido.
E: Con Mailpit caído el registro muestra un error 500 y deja la cuenta creada; la lección es probar también los fallos de los servicios externos.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-26 · build · Sprint 1, segunda vuelta
D: Recortamos config/ a lo que cambia respecto a Laravel, en lugar de conservar las copias completas, porque el framework las mezcla solo.
C: Un fichero lo puede escribir su dueño o quien tenga permiso; si root crea el log, Apache no puede añadir nada.
E: Los tests del correo caído pasaban y el servidor real daba 500; la lección es probar con el usuario que ejecuta la aplicación.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-26 · verify · Sprint 1, segunda pasada
D: Comparamos la configuración efectiva antes y después de recortar config/, en lugar de leer solo el diff, porque el framework añade valores propios.
C: Un dato guardado en la sesión desaparece al salir, así que no sirve para recordar algo que pertenece a la cuenta.
E: Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace; la lección es probar también salir y volver.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-27 · build · Sprint 2
D: Los días que tocaban los recorre Timeline en una sola operación, en lugar de preguntar día a día desde las rachas, para que rachas y datos de ejemplo compartan la regla.
C: El modo de colores forzados sustituye los colores de la página, así que ocultar un dibujo haciéndolo transparente deja de funcionar.
E: Se hizo un commit con un test inestable en rojo por encadenar órdenes con punto y coma; la lección es confirmar solo si la comprobación termina bien.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-27 · verify · Sprint 2
D: Probamos las pantallas contra un servidor temporal con la base de tests, en lugar de crear cuentas de prueba en la base real.
C: Un texto largo sin espacios no se parte solo en una línea, así que puede ensanchar la tarjeta y sacar el botón de la pantalla.
E: Un primer 404 salió de un hábito inexistente y no probaba nada; la lección es confirmar que el recurso ajeno existe antes de pedirlo.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-27 · build · Sprint 2, segunda vuelta
D: Partimos los nombres largos solo dentro de la tarjeta, en lugar de en toda la página, porque con letra grande trocearía los títulos.
C: La propiedad overflow-wrap con break-word parte la palabra al pintar, pero no reduce el ancho mínimo que calcula el diseño.
E: El script de comprobación podía seguir llegando a la base real por DB_URL; la lección es anular todas las vías de conexión.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-27 · build · Sprint 2, tercera vuelta
D: Repartimos la barra y la tarjeta en filas con flex-wrap, en lugar de añadir media queries para pantallas pequeñas.
C: Con flex-basis y flex-wrap, un elemento baja a otra fila cuando no cabe el ancho que pide.
E: Di por ajeno al ticket anterior un desbordamiento que en parte empeoraba; la lección es comparar antes y después cada elemento.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-27 · verify · Sprint 2, segunda pasada
D: Probamos la pestaña de ayer también cruzando una medianoche real en Karachi, en lugar de fiarnos solo del reloj simulado.
C: Laravel 13 no pide el token CSRF cuando el navegador declara el mismo origen, cosa que no hace por HTTP en la wifi.
E: Lancé un test que vacía la base de pruebas con el servidor temporal en uso; la lección es terminar antes las pruebas en vivo.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-27 · build · Sprint 3
D: Desplegamos la edición rápida con un botón y un panel, en lugar de details, para no meter el botón de marcar dentro.
C: Un atributo autofocus desplaza la página hasta el campo, así que un error lejano deja de pasar desapercibido.
E: Guardar solo el nombre adelantaba los días programados para mañana; la lección es probar el formulario sin cambiar nada.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-27 · build · Sprint 3, rendimiento
D: Sacamos las vistas compiladas de /mnt/c, en lugar de quitar la edición rápida de cada tarjeta.
C: Cada componente Blade comprueba su fichero compilado en cada petición, y en disco compartido es caro.
E: Reutilizar un componente por limpieza encareció Today; la lección es medir después de cada refactor.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-28 · verify · Sprint 3
D: Dimos el sprint por fallido por audit, aunque el aviso sea de hoy, en lugar de excusarlo.
C: En localhost el navegador declara el mismo origen y Laravel acepta esa cabecera en lugar del token.
E: Mi prueba sin token borró un hábito inventado de tests; la lección es probar CSRF por la wifi.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · build · Sprint 3, ticket 30
D: Actualizamos solo league/commonmark en composer.lock, en lugar de declararlo en composer.json o ignorar el aviso.
C: El fichero composer.lock fija versiones exactas, así que una dependencia indirecta se actualiza sin tocar composer.json.
E: No hubo errores al arreglarlo; queda el riesgo de que un aviso nuevo tumbe audit sin cambiar código.
R: PREREQ DEVELOPMENT-TOOLS

## 2026-12-28 · verify · Sprint 3, segundo ciclo
D: Volvimos a preguntar a Diego por el móvil, en lugar de reutilizar su respuesta sobre el commit anterior.
C: Un test que simula el vencimiento de una petición prueba el mensaje, pero no los diez segundos de espera.
E: Con la contraseña «password» los toques del navegador de prueba no llegaban; la lección es comprobar primero que el evento llega.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · review · Sprint 3
D: Pasamos al Sprint 4 los fallos de datos y la regla de frecuencias, en lugar de abrir otra vuelta del Sprint 3.
C: Si dos respuestas llegan desordenadas, la pantalla enseña la última que llega, aunque sea la más antigua.
E: Al admitir los siete días anteriores perdimos el rechazo que protegía Today a medianoche; la lección es revisar quién dependía de cada límite.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · build · Sprint 4
D: Guardamos las vistas compiladas en una carpeta por usuario, en lugar de una carpeta común de Apache.
C: Cambiar la fecha de un fichero con touch exige ser su dueño; tener permiso sobre la carpeta no basta.
E: El calendario mensual ofrecía días imposibles de marcar; la lección es probar también el mes ya cerrado por una marca antigua.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · verify · Sprint 4
D: Probamos las marcas simultáneas con peticiones HTTP paralelas, en lugar de fiarnos del test del bloqueo.
C: Una dependencia sin cambios puede empezar a fallar en audit porque los avisos se publican en cualquier momento.
E: La primera prueba de concurrencia usaba días anteriores al hábito y no medía nada; la lección es leer las respuestas antes de contar marcas.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · build · Sprint 4, ticket 36
D: Actualizamos solo egulias/email-validator en composer.lock, en lugar de ignorar los dos avisos de audit.
C: Una restricción como ^4.0 en el framework permite subir a un parche sin tocar composer.json.
E: No hubo errores; queda sin leer el cambio interno del paquete, confiando en los tests del registro.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · verify · Sprint 4, segundo ciclo
D: Cerramos el informe con FALLA, en lugar de repetir medidas hasta que alguna pasada cumpliera.
C: Un test con límite de tiempo puede pasar muchas veces y fallar cuando el ordenador va lento.
E: La suite pasó dos veces y falló después; la lección es repetir las pruebas que miden tiempos.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · build · Sprint 4, tickets 37 a 39
D: Medimos el tiempo de las rachas sin PCOV, como corren las páginas, en lugar de subir el límite.
C: La instrumentación que mide la cobertura ralentiza el código y puede falsear un test que mide tiempos.
E: Las medidas justo después de reiniciar Docker seguían lentas; la lección es esperar y volver a medir.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE

## 2026-12-28 · verify · Sprint 4, tercer ciclo
D: Probamos las marcas simultáneas con peticiones HTTP reales, en lugar de fiarnos del test del bloqueo.
C: Un test que comprueba un bloqueo de base de datos no demuestra cuántas filas quedan guardadas.
E: El guardián bloqueó el informe porque su texto nombraba un fichero protegido; conviene citarlo indirectamente.
R: PREREQ DEVELOPMENT-TOOLS CLAUDE-CODE EVALUATION
