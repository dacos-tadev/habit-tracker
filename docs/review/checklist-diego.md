# Lo que tienes que probar tú: Sprint 3

Son unos veinticinco minutos con el móvil y el ordenador. Los fallos que ya conocemos están en [`REVIEW.md`](../REVIEW.md); aquí importa tu impresión. Apunta la respuesta debajo de cada apartado.

Las pruebas marcadas con **(demo)** hazlas con `demo@example.com`, para no tocar tus hábitos. Si esa cuenta no existe, créala con `docker compose exec app php artisan db:seed`. Ahora ya puedes borrar los hábitos de prueba al terminar.

La checklist del Sprint 2 quedó sin rellenar. Lo que sigue teniendo sentido de ella está recogido aquí, así que no hace falta volver a la anterior.

## 1. Primer uso sin documentación

- [x] **(demo)** Sin leer nada, cambia los días de un hábito, corrige el día de ayer y borra un hábito. ¿Has encontrado las tres cosas a la primera?
- [x] En Today, ¿se entiende que al tocar el nombre se abre la edición? La única pista es la flecha pequeña.
- [x] Al historial se llega abriendo la tarjeta y pulsando «History», o desde el icono de lista. ¿Lo habrías buscado ahí?
- [ ] Crea una cuenta en una ventana privada con un correo inventado. «Check your email» no dice que el correo está en `http://localhost:8025`. ¿Se quedaría parado alguien que vea la demo? La cuenta se queda en tu base, porque el MVP no permite borrar cuentas.

Notas: Alguien que vea la demo si que se quedaría parado al no saber dónde verificarlo; lo normal sería que fuesen a su cuenta de correo normal y no viesen nada.

## 2. Flujo principal

- [x] **(demo)** En el móvil, corrige un día de la semana pasada y vuelve a Today con «atrás». ¿Aparece la racha nueva? En el navegador del móvil no se ha probado.
- [x] **(demo)** Con el pulgar, toca varios días seguidos del calendario. En una pantalla de 320 px cada día mide 39 px de ancho. ¿Aciertas siempre?
- [x] **(demo)** Marca un hábito hoy y después quítale el día de hoy. El cambio empieza mañana, pero ninguna pantalla lo dice. ¿Lo entiendes?
- [x] **(demo)** Con un hábito sin marcar, quítale el día de hoy y guarda. La tarjeta desaparece de Today sin ningún mensaje. ¿Sabes dónde ha ido?
- [x] Deja Today abierta en el móvil por la noche y vuelve a ella al día siguiente. ¿Muestra el día nuevo?

Notas:

## 3. Errores y estados vacíos

- [x] **(demo)** Quita la wifi del móvil y marca dos hábitos. ¿Sabes cuáles no se han guardado y qué hacer después?
- [x] **(demo)** Sin wifi, edita un nombre y pulsa Save. Al contrario que al marcar, sale la página de error del navegador. ¿Recuperas lo que habías escrito al volver? ¿Te molesta? 
- [x] **(demo)** Intenta guardar un hábito sin ningún día y otro con el nombre en blanco. ¿Ves el aviso sin tener que buscarlo? -> El aviso de cuando intento guardar un hábito sin ningún día está bien hecho, pero el de nombre en blanco no me gusta que se use avisos del navegador; quiero que se gestione desde el propio DOM
- [x] Borra todos los hábitos de una cuenta de prueba y mira Today y Habits vacías. ¿Queda claro cuál es el siguiente paso?
- [x] Mira el calendario de un hábito recién creado. Los días anteriores salen como «Not scheduled». ¿Lo entiendes, o esperabas poder marcarlos? -> Está bien
- [x] Si la sesión caduca, al marcar vuelves a la entrada sin ninguna explicación y esa marca no se guarda. ¿Te parece bien?
- [x] Abre `http://localhost:8000/no-existe`. Solo dice «404 Not Found», sin enlace para volver. ¿Merece una página propia? -> No hace falta una página propia, está bien así.

Notas:

## 4. Qué sobra y qué falta

- [x] Después de pulsar Save la tarjeta se cierra y nada confirma que se ha guardado. ¿Lo echas en falta? -> No, está bien así
- [x] ¿Necesitas la leyenda del calendario después del primer día, o ya ocupa sitio? No entiendo a qué te refieres
- [x] ¿Usas el número «Best» a diario? Está bien como está
- [x] En Habits solo salen los nombres. ¿Te falta la racha o los días de cada hábito? -> No hace falta la racha en Habits
- [x] ¿Siete días hacia atrás te bastan para corregir olvidos? -> Si
- [x] ¿Qué has querido hacer esta semana y no has podido? Los hábitos mensuales llegan en el Sprint 4, y archivar, en el 5. -> Leer un libro al mes por ejemplo; solo he podido crear hábitos diarios/semanales.

Notas:

## 5. Velocidad percibida

- [x] En el móvil, ¿el día del calendario cambia en el mismo momento en que lo tocas? -> Si
- [x] Abre Today después de unas horas sin usarla. ¿Notas espera antes de ver los hábitos? Es el riesgo que sigue abierto en `STATE.md`. -> No noto nada
- [x] Cambia de mes varias veces seguidas. Cada cambio carga la página entera. ¿Se hace pesado? -> No sé como cambiar de mes
- [x] Prueba también desde la habitación con peor wifi. -> Va todo bien

Notas:

## 6. Teclado y contraste

- [x] **(demo)** En el ordenador, sin ratón: abre una tarjeta, cambia un día, guarda, entra en History y corrige un día con la barra espaciadora. ¿Ves siempre dónde está el foco?
- [x] **(demo)** Abre «Delete habit…» y pulsa Enter sin mirar. El foco empieza en Cancel, así que no debería borrar nada. -> Está bien.
- [x] Mira el calendario en claro y en oscuro, con el brillo bajo y al sol. ¿Distingues de un vistazo hecho, no hecho y no programado? -> Está bien
- [x] Sube el tamaño de letra del móvil al máximo. En Today, el botón de marcar baja a otra fila y queda a la izquierda. ¿Lo prefieres a la derecha? -> Está bien.

Notas:

## 7. Nada sensible visible

- [x] **(demo)** Cierra la sesión en el móvil y pulsa «atrás». No debería verse ningún hábito. En el ordenador está comprobado; en el móvil, no.
- [x] Abre el repositorio en GitHub sin haber iniciado sesión y revisa `docs/` y las capturas de `docs/verify/`. ¿Hay algo que no quieras público? La dirección de tu ordenador en la wifi (`192.168.0.18`) aparece en los informes; no se puede usar desde fuera de casa. -> Está bien
- [x] Antes de enseñar la aplicación o hacer capturas, comprueba que estás en la cuenta de demostración y no en la tuya.

Notas:

## 8. Qué decisión del LOG revisarías

Lee las entradas del Sprint 3 en [`LOG.md`](../learning/LOG.md), del 27 y el 28 de diciembre, y elige una. Estas son las que más discutiría yo:

- [x] **Sacar las vistas compiladas de `/mnt/c` en lugar de quitar la edición rápida de cada tarjeta.** Arregló la velocidad, pero el formulario sigue repetido en cada tarjeta y es más de la mitad de la página (punto 9 de la revisión). ¿Lo dejarías así antes de que el Sprint 4 lo haga crecer?
- [x] **Dar el sprint por fallido por un aviso de `audit` publicado ese mismo día.** ¿Quieres que un aviso nuevo, sin cambios en tu código, detenga siempre un sprint? -> Lo que consideres
- [x] **Desplegar la edición con un botón y un panel propios en lugar de `details`.** La pantalla del hábito sí usa `details`. ¿Te convence tener dos formas de abrir lo mismo? -> Si

La que revisaría y por qué:

## 9. ¿Lo enseñarías en tu portfolio?

- [x] ¿Se lo enseñarías hoy a alguien que te entrevista? Sí, no o todavía no. -> Todavía no, cuando esté listo
- [x] El repositorio es público y no tiene `README.md`: quien llegue a GitHub no sabrá qué es ni cómo arrancarlo. ¿Lo quieres antes de enseñarlo? -> El README.md lo creamos cuando esté lista nuestra primera versión completa.
- [x] ¿Qué enseñarías primero: el calendario, los tests o las decisiones (ADR)? -> El calendario
- [x] ¿Sabrías explicar sin mirar el código por qué añadir el viernes a un hábito no rompe la racha? -> Si
- [x] ¿Y por qué borrar un hábito elimina también sus marcas sin que el código las borre una a una?
- [x] ¿Qué es lo único que cambiarías antes de enseñarlo? -> Todos los archivos relacionados con el workflow y claude, que no sean parte del proyecto en sí.

Respuesta:
