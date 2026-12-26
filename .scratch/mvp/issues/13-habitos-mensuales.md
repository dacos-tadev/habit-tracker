# 13: Hábitos mensuales y sección This month

**What to build:** Desde "More options", Diego abre el formulario completo y crea un hábito mensual. Aparece en "This month", debajo de los hábitos de hoy, y queda hecho hasta que acaba el mes.

**Blocked by:** 10 (Corregir los últimos 7 días), 11 (Elegir los días y edición rápida)

**Status:** ready-for-agent

**Sprint:** 4

**Historias de `docs/SPEC.md`:** 21, 43, 44, 45, 46

- [ ] El formulario completo permite elegir entre semanal y mensual.
- [ ] "This month" es más discreta por tamaño y posición, no por transparencia, y no aparece si no hay hábitos mensuales.
- [ ] Un hábito mensual admite una sola marca por mes, también con dos peticiones simultáneas en días distintos.
- [ ] Marcar el 30 de enero estando a 3 de febrero cuenta para enero.
- [ ] Si se cumplió hace más de 7 días, el botón aparece hecho y desactivado, con la fecha.
- [ ] La racha cuenta meses seguidos, y el mes en curso no la rompe.
- [ ] El usuario de demostración y el de medida incluyen hábitos mensuales.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
