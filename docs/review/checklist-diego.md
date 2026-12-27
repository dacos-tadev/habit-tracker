# Lo que tienes que probar tú: Sprint 2

Son unos veinte minutos con el móvil y el ordenador. Los fallos que ya conocemos están en [`REVIEW.md`](../REVIEW.md); aquí importa tu impresión. Apunta la respuesta debajo de cada pregunta.

Las pruebas marcadas con **(demo)** hazlas con `demo@example.com`, para no tocar tus hábitos: todavía no se pueden borrar, así que un hábito de prueba en tu cuenta se quedaría ahí hasta el Sprint 3. Si esa cuenta no existe, créala con `docker compose exec app php artisan db:seed`.

## 1. Primer uso sin documentación

- [ ] Abre una ventana privada en el ordenador y crea una cuenta con un correo inventado, sin mirar ningún documento. La cuenta se queda en tu base, porque el MVP no permite borrar cuentas. ¿En qué momento has dudado?
- [ ] La pantalla «Check your email» no dice que el correo está en `http://localhost:8025`. ¿Te basta con saberlo tú, o quien vea la demo se quedaría parado?
- [ ] Con la cuenta vacía, ¿queda claro qué hacer? ¿Se entiende que un hábito nuevo toca todos los días?

Notas:

## 2. Flujo principal

- [ ] **(demo)** En el móvil, crea un hábito, márcalo, desmárcalo y vuelve a marcarlo. ¿La racha hace lo que esperabas?
- [ ] Marca varios hábitos seguidos con el pulgar, con una sola mano. ¿Aciertas siempre con el botón?
- [ ] Deja Today abierta en el móvil por la noche y vuelve a ella al día siguiente. ¿Muestra el día nuevo?
- [ ] Marca un hábito en el móvil, abre otras aplicaciones un buen rato y vuelve. ¿Sigue marcado? Es el punto 5 de la revisión y en el móvil no se ha podido probar.

Notas:

## 3. Errores y estados vacíos

- [ ] **(demo)** Quita la wifi del móvil y marca un hábito. ¿Entiendes el mensaje? Vuelve a conectarla y repite: ¿se arregla solo con otro toque?
- [ ] **(demo)** Sin wifi, toca un hábito y después otro. ¿Sabrías decir cuáles no se han guardado?
- [ ] **(demo)** Intenta añadir un hábito con el nombre en blanco (solo espacios), cancela y vuelve a abrir el diálogo. El mensaje de error sigue ahí: ¿te molesta?
- [ ] Envía el registro con campos vacíos. Los avisos del navegador salen en su idioma, no en inglés. ¿Lo aceptas?
- [ ] Abre `http://localhost:8000/no-existe`. Solo dice «404 Not Found», sin enlace para volver. ¿Merece una página propia?

Notas:

## 4. Qué sobra y qué falta

- [ ] ¿Usas el número «Best» a diario, o distrae al lado de la racha actual?
- [ ] «Log out» ocupa el sitio más visible de la barra hasta que llegue el menú Settings. ¿Te estorba?
- [ ] ¿Echas en falta la fecha de hoy en la pantalla?
- [ ] ¿Qué has querido hacer esta semana y no has podido? Corregir días pasados, elegir los días y borrar un hábito llegan en el Sprint 3.

Notas:

## 5. Velocidad percibida

- [ ] En el móvil, ¿el botón cambia en el mismo momento en que lo tocas?
- [ ] Abre Today después de unas horas sin usarla. ¿Notas espera antes de ver los hábitos?
- [ ] Prueba también desde la habitación con peor wifi.

Notas:

## 6. Teclado y contraste

- [ ] **(demo)** En el ordenador, sin ratón: entra, crea un hábito, cancela otro con Escape y marca uno con la barra espaciadora. ¿Ves siempre dónde está el foco?
- [ ] Mira Today en claro y en oscuro, también con el brillo bajo y al sol. ¿Distingues de un vistazo lo hecho de lo pendiente?
- [ ] Sube el tamaño de letra del móvil al máximo. El botón de marcar baja a otra fila y queda a la izquierda. ¿Lo prefieres a la derecha?

Notas:

## 7. Nada sensible visible

- [ ] **(demo)** Cierra la sesión y pulsa «atrás». Hoy se siguen viendo los hábitos. ¿Te parece aceptable en un ordenador compartido?
- [ ] Abre el repositorio en GitHub sin haber iniciado sesión y revisa `docs/`, las capturas de `docs/verify/` y el historial. ¿Hay algo que no quieras público? La dirección de tu ordenador en la wifi (`192.168.0.18`) aparece en los informes; no se puede usar desde fuera de casa.
- [ ] Antes de enseñar la aplicación o hacer capturas, comprueba que estás en la cuenta de demostración y no en la tuya.

Notas:

## 8. Qué decisión del LOG revisarías

Lee las entradas del 27 de diciembre en [`LOG.md`](../learning/LOG.md) y elige una. Estas son las que más discutiría yo:

- [ ] **Timeline recorre los días en una sola operación.** Al hacerlo quedó una segunda búsqueda para un día suelto (punto 7 de la revisión). ¿Las unirías antes del Sprint 3?
- [ ] **Partir los nombres largos solo en la tarjeta.** ¿Volverías a hacerlo cuando haya más pantallas con nombres?
- [ ] **Filas flexibles en lugar de reglas por tamaño de pantalla.** Es lo que manda el botón a la izquierda con la letra grande.

La que revisaría y por qué:

## 9. ¿Lo enseñarías en tu portfolio?

- [ ] ¿Se lo enseñarías hoy a alguien que te entrevista? Sí, no o todavía no.
- [ ] ¿Qué enseñarías primero: la aplicación, los tests o las decisiones (ADR)?
- [ ] ¿Sabrías explicar sin mirar el código cómo se calcula una racha y por qué no se guarda en la base?
- [ ] ¿Qué es lo único que cambiarías antes de enseñarlo?

Respuesta:
