# 11: Elegir los días y edición rápida

**What to build:** Al tocar una tarjeta se despliega una edición rápida con el nombre, los días de la semana y Save. Cambiar los días no altera el pasado.

**Blocked by:** 05 (Ver la racha en la tarjeta), 28 (Una sola búsqueda de los días que tocan), 29 (Lista mínima de Habits)

**Status:** ready-for-agent

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 37, 38, 39, 40, 41, 42

- [ ] Hay que elegir al menos un día. La base de datos tampoco admite una frecuencia semanal sin días.
- [ ] Un hábito que no toca hoy no aparece en Today.
- [ ] Sin marcar hoy, el cambio vale desde hoy. Con hoy marcado, vale desde mañana y la marca se conserva.
- [ ] Añadir el viernes a un hábito de lunes y miércoles no rompe la racha por los viernes anteriores.
- [ ] Cambiar los días y deshacerlo el mismo día deja la racha y el historial como estaban.
- [ ] Cambiar con hoy marcado, desmarcar y volver a cambiar deja vigente solo el último cambio.
- [ ] El formulario muestra la última frecuencia guardada, aunque empiece mañana.
- [ ] La tarjeta se despliega con el teclado, tiene un enlace al historial y el botón de marcar sigue siempre visible.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
- [ ] Una `Frequency` se construye con la lista de sus días, y rechaza una lista vacía o con días fuera de 1 a 7. Fuera de ella no se escriben bits, tampoco en los datos de ejemplo ni en los tests (P2 9 de `docs/REVIEW.md`).
- [ ] La misma edición está en la pantalla del hábito. Así se puede deshacer el mismo día un cambio que lo quitó de Today.
- [ ] `sh tests/browser/long-name.sh` sigue pasando con la tarjeta nueva. Si hacen falta más casos, su JavaScript pasa a un fichero propio (P2 10 de `docs/REVIEW.md`).
