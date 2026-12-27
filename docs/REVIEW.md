# Revisión del Sprint 2

- **Rango:** `sprint-1.2..HEAD`, con `HEAD` en `5d05398` (22 commits, 57 ficheros, 38 de ellos nuevos).
- **Fecha:** 2026-12-27.
- **Resultado:** ningún P1 y diez P2. No se ha corregido nada: esta fase solo escribe en `docs/` y en `.workflow/STATE.md`.

Un **P1** pierde datos, abre un agujero de seguridad o impide el flujo principal, y se arregla antes de seguir. Un **P2** es un fallo en un caso concreto, o un problema de diseño que encarece los próximos tickets.

Los puntos 1 a 9 están repartidos en los tickets del Sprint 3 ([`SPRINTS.md`](./SPRINTS.md)). El 10 solo se aborda si el ticket 11 necesita más casos.

## P1

Ninguno.

## P2: comportamiento

### 1. No se puede restaurar la base real si no existe o está dañada

`docker/mysql-bin/db-restore:33`. El script hace siempre una copia de seguridad antes de restaurar. Si esa copia falla, termina sin restaurar, que es justo el caso en el que más falta hace.

**Reproducido** en un MySQL desechable, borrando antes la base: `Got error: 1049: Unknown database`, código 2, y la copia buena no se carga. La copia sigue en `backups/`, así que no se pierden datos.

**Arreglo:** si la copia previa falla, decirlo y pedir una segunda confirmación para seguir sin ella.

### 2. Una restauración que falla a mitad no explica cómo salir

`docker/mysql-bin/db-restore:46-47`. La base se borra antes de importar. Si la importación falla, queda a medias.

**Reproducido** con una copia defectuosa: de 8 tablas quedaron 2, sin `completions`, y el único mensaje fue el error de SQL. Al restaurar después una copia buena volvieron las 19.105 marcas.

Además, ni el script ni `docs/PROJECT.md` piden parar la aplicación. Una marca guardada entre la copia previa y el borrado no estaría en ninguna de las dos copias. Esta segunda parte sale de leer el script y no se ha reproducido.

**Arreglo:** si falla, mostrar el nombre de la copia previa y la orden para recuperarla. En las instrucciones, añadir `docker compose stop app` antes y `docker compose start app` después.

### 3. El aviso de que un hábito no se guardó desaparece al tocar otro

`public/js/completion.js:16`. Todas las tarjetas comparten un aviso, y cada toque lo vacía. El mensaje tampoco dice qué hábito falló.

**Reproducido:** falla el primer hábito y aparece el aviso; al tocar el segundo, el aviso se borra. Quien marca varios seguidos puede irse creyendo que están todos, que es lo que quiere evitar la historia 25 de `SPEC.md`.

**Arreglo:** poner el nombre del hábito en el mensaje y mantenerlo hasta que ese hábito se guarde.

### 4. Con el servidor lento, la pantalla dice lo contrario de lo guardado

`public/js/request.js:20`. A los 10 segundos la petición se abandona y el botón vuelve atrás, pero el servidor termina el cambio. Al desmarcar es peor: el botón vuelve a «hecho» y la marca ya no existe.

VERIFY lo reprodujo al marcar (`docs/verify/sprint-2.md`, criterio 3) y ya estaba pendiente de que Diego decidiera. El caso de desmarcar sigue el mismo camino en el código y no se ha probado.

**Arreglo:** el botón vuelve atrás, pero el mensaje dice que no hubo respuesta y que hay que recargar para comprobarlo. Diego lo eligió en lugar de recargar Today sola, porque sin wifi eso dejaría en el móvil la página de error del navegador.

### 5. El navegador puede enseñar una copia antigua de Today

`app/Http/Controllers/TodayController.php:24` y `public/js/day.js:23`. Today se envía sin `Cache-Control: no-store`, y al volver a la página solo se comprueba si ha cambiado la fecha. Tiene dos efectos, los dos **reproducidos**:

- **Después de cerrar la sesión**, el botón «atrás» enseña los hábitos y las rachas. Es solo lectura, pero contradice la historia 7 de `SPEC.md`.
- **El mismo día**, al volver con «atrás» sin la caché de páginas del navegador, un hábito recién marcado (racha 8) aparece sin marcar (racha 7) hasta que se recarga. Se probó desactivando esa caché; que pase con una pestaña descartada en el móvil es probable, pero no está probado.

El ticket 09 añade la ida y vuelta entre Today y la pantalla del hábito, así que el segundo caso será más frecuente.

**Arreglo:** enviar `no-store` en las páginas con sesión iniciada. No cubre una pestaña que sigue abierta mientras se marca desde otro dispositivo.

### 6. Si el navegador no conoce la zona horaria de la cuenta, Today deja de responder

`public/js/today.js:6`. La comprobación del día se ejecuta antes de conectar los botones. Si la zona no existe en ese navegador, lanza un error y no funciona ni marcar ni el botón «+», sin ningún mensaje.

**Reproducido** simulando un navegador que no conoce `Europe/Madrid`. En la práctica solo pasaría con una zona de nombre reciente, como `Europe/Kyiv`, y un móvil antiguo. A la cuenta de Diego no le afecta.

**Arreglo:** conectar primero los botones y omitir la comprobación del día si la zona no se admite.

## P2: diseño

### 7. Hay dos búsquedas de la frecuencia que vale cada día

`app/Domain/Timeline.php:25-58`. `dueDates()` e `isDue()` averiguan por separado qué frecuencia corresponde. Hoy coinciden, pero los tickets 13 y 17 obligarían a cambiar las dos, y si se desvían, Today contradice a la racha.

**Arreglo:** un solo recorrido por rango de fechas, en el que un día es un rango de un día. El calendario del ticket 09 necesita ese rango. **Es el cambio que conviene hacer primero**, al empezar el Sprint 3.

### 8. Cada controlador prepara las marcas a su manera

`app/Http/Controllers/TodayController.php:19-22`, `app/Http/Controllers/CompletionController.php:36-39` y `app/Models/Habit.php:47`. `Habit::streaks()` solo reenvía la llamada, y quien la usa tiene que saber qué fechas traer. La pantalla del ticket 09 sería el tercer caso.

**Arreglo:** una sola consulta que devuelva las marcas agrupadas por hábito.

### 9. Los días de la semana se escriben como bits fuera de `Frequency`

`app/Domain/Frequency.php:11`, `database/seeders/DatabaseSeeder.php:30-37` y los tests unitarios. Aparecen valores como `1 | 4 | 16`, y el constructor acepta 0 o 200, que solo rechaza la base de datos.

**Arreglo:** construir la frecuencia a partir de los días y validarla ahí. El formulario del ticket 11 lo necesita.

### 10. La comprobación de navegador mezcla casos y nada la ejecuta sola

`tests/browser/long-name.sh:22-44` y `tests/browser/long-name.php`. Unas 17 líneas de JavaScript viven dentro de una cadena de shell, con condiciones que deciden qué se mide en cada caso. Los datos de la vista están copiados a mano de `TodayController`, y ninguna de las cuatro comprobaciones ejecuta el script.

**Arreglo:** llevar el JavaScript a su propio fichero y que cada caso declare lo que espera.

## Para tener en cuenta en el ticket 10

La regla de qué día se puede marcar es privada y solo se usa al escribir (`app/Models/Habit.php`, `writeIfMarkable`). El calendario necesitará la misma para distinguir los días corregibles. Conviene separar la decisión de la escritura para no repetir el límite de 7 días.

## Seguridad

No hay vulnerabilidades P1. El único hallazgo es el punto 5. Se comprobó:

- **Acceso:** los hábitos se buscan siempre desde el usuario conectado, y uno ajeno responde 404 (código y tests).
- **HTML:** un hábito llamado `<img src=x onerror=alert(1)>` se muestra como texto.
- **Base de datos:** no hay consultas con texto del usuario sin parámetros.
- **Repositorio:** en el rango no hay contraseñas, claves ni copias de la base. `.env.example` queda fuera de esa búsqueda.
- **Ficheros privados:** `/.env`, `/.git/config` y `/composer.json` responden 404, y `/storage/logs/laravel.log`, 403.

## Interfaz

Se recorrió registro, verificación, primer hábito, marcar, desmarcar, fallo de red, sesión caducada y salida, a 390 px, más una vista a 1280 px.

- **Accesibilidad:** la auditoría automática no encontró infracciones en la entrada, Today ni el diálogo, en claro y en oscuro. El contraste mínimo del texto es 5,9:1 y el de los bordes, 3,4:1.
- **Teclado:** el foco se ve siempre, el diálogo se cierra con Escape y devuelve el foco al botón «+».
- **Velocidad:** el botón cambia en menos de 1 ms y el servidor responde en 72 a 78 ms en seis toques. Es una medida informal, no la del ADR 0010.

## Cómo se ha revisado

| Paso | Resultado |
|---|---|
| `thermo-nuclear-code-quality-review` | Hecho. De ahí salen los puntos 7 a 10 y parte del 2. |
| `code-review xhigh` | Hecho. Siete hallazgos, recogidos en los puntos 1 a 6. |
| `security-review` | **No se ejecutó.** Falla porque no existe la referencia `origin/HEAD`; además, `origin/main` ya está en `HEAD` y no habría encontrado cambios. Se sustituyó por una revisión manual del rango. |
| `improve-codebase-architecture` | Hecho, sin subagente y sin la ronda de preguntas. Cinco propuestas: las principales son los puntos 7 y 8. El informe visual está en la carpeta temporal del ordenador, `architecture-review-20261227-sprint2.html`. |
| Flujo con `agent-browser` | Hecho contra una aplicación y una base desechables, ya eliminadas. No se tocó la base real ni la de tests. |

No se repitieron las cuatro comprobaciones: VERIFY las pasó sobre `081049b` y desde entonces solo han cambiado documentos. `.env.example` está en el rango y no se ha revisado, aunque una de las revisiones lo mostró por error al pedir el diff completo; las dos contraseñas estaban vacías.
