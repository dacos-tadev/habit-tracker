# 04: Crear un hábito y marcarlo hoy

**What to build:** Con el botón "+" y un nombre, Diego crea un hábito diario que aparece en Today como una tarjeta. Un toque lo marca y otro lo desmarca, sin recargar la página.

**Blocked by:** 03 (Verificar el email)

**Status:** ready-for-agent

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 18, 19, 20, 22, 23, 24, 25, 27, 29, 66, 67

- [ ] Today sin hábitos invita a crear el primero.
- [ ] El nombre es obligatorio y admite 100 caracteres. Los hábitos salen por orden de creación.
- [ ] El hábito nace con una frecuencia semanal de todos los días, guardada ya en el historial de frecuencias desde el día local del usuario.
- [ ] El botón cambia al instante. Si el servidor falla, vuelve a su estado y aparece un mensaje.
- [ ] Repetir la misma petición de marcar o desmarcar no cambia el resultado.
- [ ] El servidor rechaza cualquier fecha que no sea hoy en la zona del usuario, incluso cerca de medianoche.
- [ ] Una petición sin token CSRF por la IP de la wifi responde 419, y la del módulo común funciona.
- [ ] Si la sesión ha caducado al marcar, la página lleva a la entrada.
- [ ] Marcar o ver un hábito de otro usuario responde 404.
- [ ] Today hace como máximo 8 consultas, las mismas con 1 hábito que con 20.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
