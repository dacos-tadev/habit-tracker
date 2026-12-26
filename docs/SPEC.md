# Especificación del MVP

**Status:** ready-for-agent

El alcance está en [`PROJECT.md`](./PROJECT.md), los términos en [`GLOSSARY.md`](../GLOSSARY.md) y el porqué de las decisiones en [`adr/`](./adr/). Este documento añade el detalle necesario para construir y probar. Si algo se contradice, manda `PROJECT.md`.

## Problema

Diego quiere mantener varios hábitos y no tiene un sitio cómodo donde ver qué toca hoy, marcarlo en un segundo desde el móvil y saber si está siendo constante. Las aplicaciones que conoce añaden cantidades, notificaciones o estadísticas que no necesita. Además, casi todos los hábitos cambian con el tiempo, y un cambio de días no debería estropear el historial.

## Solución

Una aplicación web para el móvil, con una pantalla principal parecida a la de las alarmas. Cada hábito es una tarjeta con un botón para marcarlo y su racha. Un hábito toca unos días de la semana o una vez al mes. Diego puede corregir los últimos 7 días, ponerse metas, cambiar la frecuencia sin reescribir el pasado y archivar lo que ya no sigue. La aplicación corre en su ordenador y se abre desde el móvil por la wifi de casa.

## Historias de usuario

### Cuentas

1. Como visitante, quiero registrarme con email y contraseña, para tener mis hábitos en una cuenta propia.
2. Como visitante, quiero que la zona horaria se detecte sola al registrarme, para que el día cambie a mi medianoche sin configurar nada.
3. Como usuario nuevo, quiero verificar mi email antes de usar la aplicación, para demostrar que la dirección es mía.
4. Como usuario nuevo, quiero pedir otro correo de verificación, para no quedarme bloqueado si no encuentro el primero.
5. Como usuario, quiero entrar con email y contraseña desde el móvil y desde el ordenador, para usar la misma cuenta en los dos.
6. Como usuario, quiero que la sesión dure semanas, para no escribir la contraseña cada día.
7. Como usuario, quiero cerrar la sesión, para que nadie use mi cuenta en ese dispositivo.
8. Como usuario, quiero que los intentos de entrada fallidos se limiten, para que nadie adivine mi contraseña probando.
9. Como usuario, quiero recuperar la contraseña olvidada por correo, para no perder mi cuenta.
10. Como usuario con sesión iniciada, quiero que el enlace de recuperación me explique que debo cerrarla, para no acabar en Today sin entender qué ha pasado.
11. Como usuario, quiero cambiar mi contraseña con la sesión iniciada, para renovarla cuando quiera.
12. Como visitante en el ordenador, quiero entrar con Google, para no crear otra contraseña.
13. Como usuario con cuenta local, quiero que entrar con Google use la misma cuenta si el email coincide, para no repartir mis hábitos en dos.
14. Como dueño de un email, quiero que quien registró antes mi email sin verificarlo pierda el acceso cuando yo entre con Google, para que nadie comparta mi cuenta.
15. Como usuario que solo tiene Google, quiero crear una contraseña con "Forgot password", para entrar desde el móvil.
16. Como usuario que solo tiene Google, quiero que "Change password" me explique cómo crear una, para no encontrar un formulario que pide una contraseña que no existe.
17. Como visitante en el móvil, quiero no ver el botón de Google, para no intentar algo que no funciona allí.
18. Como usuario, quiero que nadie más vea ni cambie mis hábitos, para que mis datos sean privados.

### Crear y marcar

19. Como usuario nuevo, quiero que Today vacía me invite a crear el primer hábito, para saber por dónde empezar.
20. Como usuario, quiero crear un hábito escribiendo solo su nombre, para empezar en segundos.
21. Como usuario, quiero que "More options" abra el formulario completo, para rellenar todos los datos cuando me interese.
22. Como usuario, quiero marcar un hábito de hoy con un toque, para que registrarlo no cueste esfuerzo.
23. Como usuario, quiero desmarcarlo con otro toque, para corregir un error.
24. Como usuario, quiero que el botón cambie al instante, para no esperar al servidor.
25. Como usuario, quiero que el botón vuelva a su estado y aparezca un mensaje si falla el guardado, para no creer que está marcado cuando no lo está.
26. Como usuario, quiero ver en la tarjeta la racha actual, para motivarme.
27. Como usuario, quiero ver los hábitos en orden de creación, para encontrarlos siempre en el mismo sitio.
28. Como usuario que abre la pestaña de ayer, quiero que Today se actualice al día de hoy, para no marcar el día equivocado.
29. Como usuario, quiero que un doble toque no deshaga la marca por accidente cuando la wifi va lenta, para fiarme de lo que veo.

### Historial y corrección

30. Como usuario, quiero ver el historial de un hábito en un calendario mensual, para saber qué días cumplí.
31. Como usuario, quiero moverme entre meses, para revisar el pasado.
32. Como usuario, quiero distinguir los días cumplidos, los fallados y los que no tocaban, para entender mi racha.
33. Como usuario, quiero marcar y desmarcar los 7 días anteriores, para arreglar un olvido.
34. Como usuario, quiero que no se puedan marcar fechas futuras, días más antiguos ni días que no tocaban, para que el historial sea honesto.
35. Como usuario, quiero que la racha se recalcule al corregir un día, para que refleje lo que hice.
36. Como usuario, quiero ver la mejor racha de cada hábito, para saber cuál es mi marca.

### Frecuencia

37. Como usuario, quiero elegir los días de la semana de un hábito, para que solo cuenten los días que toca.
38. Como usuario, quiero que los días no programados no rompan la racha, para no sentirme penalizado por descansar.
39. Como usuario, quiero cambiar el nombre y los días desde la propia tarjeta, para hacer ajustes rápidos.
40. Como usuario, quiero que cambiar los días no altere el pasado, para conservar mi racha.
41. Como usuario que ya ha marcado hoy, quiero que el cambio valga desde mañana, para no perder la marca de hoy.
42. Como usuario, quiero deshacer un cambio de frecuencia el mismo día sin perder la racha, para no pagar un error.
43. Como usuario, quiero crear hábitos mensuales, para lo que hago una vez al mes.
44. Como usuario, quiero ver los hábitos mensuales en una sección aparte y más discreta, para no confundirlos con los de hoy.
45. Como usuario, quiero que un hábito mensual cumplido aparezca como hecho hasta fin de mes, para saber que ya está.
46. Como usuario, quiero ver la fecha en que lo cumplí y el botón desactivado si pasaron más de 7 días, para entender por qué no puedo desmarcarlo.
47. Como usuario, quiero un aviso antes de cambiar entre semanal y mensual, para saber que pierdo las rachas y qué metas se quitan.

### Gestión

48. Como usuario, quiero una pantalla con todos mis hábitos, para organizarlos.
49. Como usuario, quiero editar todos los datos de un hábito, para mantenerlo al día.
50. Como usuario, quiero añadir una descripción de hasta 280 caracteres, para recordar por qué lo hago.
51. Como usuario, quiero elegir una categoría y que proponga icono y color, para no decidirlo todo.
52. Como usuario, quiero cambiar el icono y el color, para reconocer cada hábito de un vistazo.
53. Como usuario, quiero filtrar por categoría, para ver solo un ámbito de mi vida.
54. Como usuario, quiero archivar un hábito, para retirarlo de Today sin perder su historial.
55. Como usuario, quiero recuperar un hábito archivado con su mejor racha y su historial, para retomarlo.
56. Como usuario, quiero borrar un hábito con una confirmación, para eliminarlo sin accidentes.

### Metas

57. Como usuario, quiero fijar cuántas veces cumplir un hábito en una semana, un mes o un año, para tener un objetivo concreto.
58. Como usuario, quiero ver el progreso de cada meta, para saber cuánto me falta.
59. Como usuario, quiero que el progreso empiece de cero en cada periodo, para tener una oportunidad nueva.
60. Como usuario, quiero cambiar o quitar una meta, para ajustarla.
61. Como usuario con un hábito mensual, quiero ver solo la meta anual, para no fijar metas sin sentido.

### Ajustes, ayuda y entorno

62. Como usuario, quiero elegir el tema claro, oscuro o el del sistema, para leer cómodo.
63. Como usuario, quiero que el tema se guarde en mi cuenta, para verlo igual en todos mis dispositivos.
64. Como usuario, quiero un menú Settings en todas las pantallas principales, para llegar al tema, la contraseña, la ayuda y la salida.
65. Como usuario, quiero una página de ayuda, para entender las rachas, las metas y el archivo.
66. Como usuario de teclado, quiero hacerlo todo sin ratón y con el foco visible, para usar la aplicación en el ordenador.
67. Como usuario, quiero que cada pantalla explique cuándo está cargando, vacía o con error, para saber qué ocurre.
68. Como Diego, quiero un usuario de demostración con meses de historial, para enseñar la aplicación.
69. Como Diego, quiero que los tests no puedan tocar mis hábitos reales, para programar sin miedo.
70. Como Diego, quiero copiar la base de datos con un comando y saber restaurarla, para no perder mi historial.

## Decisiones de implementación

### Módulos

- **Dominio puro.** Cuatro piezas de PHP sin base de datos, sin consultas y sin reloj propio:
  - *Frequency* dice si es mensual y si incluye un día de la semana.
  - *Timeline* recibe el historial de frecuencias y los periodos de archivo, y dice qué frecuencia vale un día y si el hábito tocaba.
  - *Streaks* recibe la Timeline, las fechas hechas y el día de hoy, y devuelve la racha actual y la mejor.
  - *Goals* recibe las metas, las fechas hechas y el día de hoy, y devuelve el progreso de cada periodo.
- **Una sola definición de "toca".** Today, el calendario, la validación al marcar y las rachas usan la misma Timeline, para que no se contradigan.
- **Escrituras en el hábito.** El modelo Habit ofrece marcar, desmarcar, cambiar la frecuencia, archivar y recuperar. Cada operación se hace en una transacción que bloquea la fila del hábito.
- **Hoy se calcula en un único sitio,** a partir de la zona horaria de la cuenta. Después solo se trabaja con fechas sin hora, por lo que el cambio de hora no influye.
- **Controladores finos.** Validan la petición, buscan el hábito a través del usuario conectado y llaman a una operación. No hay repositorios, eventos, colas ni una API aparte.
- **JavaScript en módulos pequeños.** Uno solo hace todas las peticiones y añade siempre el token CSRF. La lógica que no toca la página se separa para poder probarla.

### Esquema

- **Usuarios:** email único, fecha de verificación, contraseña que puede estar vacía, identificador de Google único, zona horaria y tema. No hay nombre, porque ninguna pantalla lo pide. El email se guarda en minúsculas y se compara de forma exacta, también en los acentos, porque de él depende la vinculación con Google.
- **Hábitos:** usuario, nombre de hasta 100 caracteres, descripción, categoría, icono, color y tres metas opcionales.
- **Frecuencias:** hábito, primer día en que vale y días de la semana. Los días vacíos significan mensual. Hay una fila como máximo por hábito y fecha.
- **Periodos de archivo:** hábito, primer día archivado y día de la recuperación, vacío mientras siga archivado. Hay uno como máximo por hábito y fecha de inicio. No se duplica el estado en el hábito.
- **Marcas (Completion):** hábito y fecha local, únicas juntas.
- Las sesiones y la caché se guardan en MySQL. Al borrar un hábito se borra todo lo suyo en cascada.

### Reglas que afectan a varias pantallas

- **Fecha efectiva.** Cambiar la frecuencia, archivar y recuperar vale desde hoy, o desde mañana si hoy está marcado. Al cambiar la frecuencia se borran antes las filas desde esa fecha, y no se guarda una frecuencia igual a la vigente. Así, deshacer un cambio el mismo día deja el historial como estaba.
- **Edición y Today.** El formulario muestra la última frecuencia guardada, aunque empiece mañana. Today usa la que vale hoy.
- **Primer día.** Un hábito empieza el día en que se crea. Los días anteriores no tocaban y no se pueden marcar.
- **Hábitos mensuales.** Admiten una sola marca por mes desde que son mensuales. Se comprueba dentro de la transacción. Las marcas anteriores al cambio de tipo se conservan en el calendario, pero no cumplen el mes ni cuentan para la racha.
- **Metas.** Cuentan todas las marcas del periodo, también las anteriores a un archivo o a un cambio de frecuencia. Los máximos son 7 por semana, 31 por mes y 366 por año, o 12 por año en los mensuales.
- **Archivados.** Son de solo lectura hasta que se recuperan: no se editan, no se marcan ni se corrigen.

### Contratos

- Marcar y desmarcar son dos peticiones distintas, `PUT` y `DELETE`, con la fecha escrita en la dirección. Repetirlas no cambia el resultado. La fecha es la que muestra la pantalla, y el servidor la valida. La respuesta trae las rachas nuevas.
- Un hábito de otro usuario responde 404, igual que uno que no existe.
- Si la sesión ha caducado al marcar, la página se recarga y lleva a la entrada.
- Al volver a una pestaña abierta, Today compara su fecha con la de hoy en la zona de la cuenta y se recarga una sola vez si no coinciden.

### Cuentas y seguridad

- **Fortify** aporta registro, entrada, verificación, recuperación y cambio de contraseña. Se desactivan el doble factor, las passkeys y la edición del perfil, que permitiría cambiar el email.
- **Intentos de entrada:** se usa el límite interno de Fortify, 5 fallos por minuto, que se activa al dejar sin nombre su limitador. Docker Desktop puede mostrar la misma IP para todos los dispositivos, y se acepta.
- **Zona horaria:** se valida admitiendo los nombres antiguos que envían algunos navegadores. Si falta o no es válida, el registro se rechaza con un mensaje, y nunca se usa UTC en silencio.
- **Correos:** los enlaces tienen origen fijo, según el [ADR 0009](./adr/0009-enlaces-de-correo-con-origen-fijo.md).
- **CSRF:** el navegador del móvil no envía por HTTP la cabecera que Laravel acepta en lugar del token. Una petición sin token funcionaría en `localhost` y fallaría solo en el móvil, así que el token se envía siempre.
- **Cookies:** `HttpOnly`, `SameSite=Lax` y sin `Secure`, porque el móvil entra por HTTP. La sesión dura 30 días.
- **Google:** solo se acepta un email verificado por Google. Se busca primero por el identificador de Google y después por el email. Se rechaza si la cuenta ya está vinculada a otro usuario de Google. Si la cuenta local no estaba verificada, se vacía la contraseña, se borran sus sesiones de forma explícita y se cambia el token de recuerdo, porque Laravel no cierra las sesiones de un usuario sin contraseña. La zona horaria se guarda en la sesión antes de ir a Google. Fuera de `localhost`, sus rutas responden 404.
- **Exposición:** solo se publica la carpeta pública, y la página de errores detallados está desactivada en el uso diario.

### Entorno

- La imagen de la aplicación lleva PHP, Composer y Node, y las cuatro comprobaciones se ejecutan dentro de ella.
- `vendor` y `node_modules` van en volúmenes de Docker para no leerlos desde `/mnt/c`. El editor de Windows no los ve.
- Los tests usan otra base de datos y otro usuario de MySQL, sin permisos sobre la real. La configuración de PHPUnit obliga a usarlos, y los comandos de Laravel que borran tablas quedan bloqueados si la base no es la de los tests. No se guarda la configuración de Laravel en caché.
- El CSS y el JavaScript se sirven pidiendo al navegador que compruebe si han cambiado, porque sin compilación los nombres no llevan versión.

## Decisiones de prueba

- **Qué es un buen test.** Comprueba lo que se ve desde fuera: la respuesta, lo que queda guardado al volver a consultarlo y el resultado de un cálculo. No comprueba qué método llama a cuál. Fija la fecha en lugar de depender del reloj.
- **HTTP con MySQL real.** Es el punto de prueba principal. Cubre cada ruta en su caso normal, sus errores de validación y el acceso de otro usuario, además de los límites de fechas, los correos y la vinculación con Google simulando la respuesta de Google. También fija el máximo de consultas por pantalla.
- **Unitarias de PHP.** Cubren Timeline, Streaks y Goals con tablas de casos: día sin terminar, cambio de días, cambio de tipo, deshacer el mismo día, archivar y recuperar, corrección del pasado, fin de mes y de año, 29 de febrero, y días de 23 y 25 horas.
- **Unitarias de JavaScript.** Cubren los módulos sin página: la petición con el token, la vuelta atrás si falla el guardado y la comparación de fechas de una pestaña antigua.
- **Lo que los tests de Laravel no ven.** El control CSRF, las cookies y la protección de ficheros privados se comprueban con peticiones reales a la aplicación arrancada, por `localhost` y por la IP de la wifi. Cada sprint termina con una prueba en el móvil de Diego.
- **Rendimiento.** Un comando aparte lo mide según el [ADR 0010](./adr/0010-rendimiento-con-peticiones-espaciadas.md).
- **Antecedentes.** No hay código previo, así que el primer test de cada tipo sirve de modelo para los siguientes.

## Fuera de alcance

Lo que indica el apartado OutOfScope de `PROJECT.md`. Además, estas ideas surgieron en el debate y se descartan para el MVP: historial de metas, avisos al cumplirlas, acciones sobre varios hábitos, búsqueda, desvincular Google y una pantalla para ver las sesiones abiertas.

## Notas

- Las propuestas y el debate están en [`plan/`](./plan/). Reflejan la primera ronda; si difieren de los ADR, valen los ADR.
- Los datos sobre Laravel 13.49.0, Fortify 1.45.0 y Socialite 5.33.0 los comprobó el equipo en su código. Los de Docker Desktop se comprueban en el primer sprint.
- El ordenador debe estar encendido para marcar desde el móvil. La corrección de 7 días lo compensa.
