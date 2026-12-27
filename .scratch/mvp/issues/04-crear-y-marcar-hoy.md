# 04: Crear un hábito y marcarlo hoy

**What to build:** Con el botón "+" y un nombre, Diego crea un hábito diario que aparece en Today como una tarjeta. Un toque lo marca y otro lo desmarca, sin recargar la página.

**Blocked by:** 03 (Verificar el email)

**Status:** resolved

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 18, 19, 20, 22, 23, 24, 25, 27, 29, 66, 67

- [x] Today sin hábitos invita a crear el primero.
- [x] El nombre es obligatorio y admite 100 caracteres. Los hábitos salen por orden de creación.
- [x] El hábito nace con una frecuencia semanal de todos los días, guardada ya en el historial de frecuencias desde el día local del usuario.
- [x] El botón cambia al instante. Si el servidor falla, vuelve a su estado y aparece un mensaje.
- [x] Repetir la misma petición de marcar o desmarcar no cambia el resultado.
- [x] El servidor rechaza cualquier fecha que no sea hoy en la zona del usuario, incluso cerca de medianoche.
- [x] Una petición sin token CSRF por la IP de la wifi responde 419, y la del módulo común funciona.
- [x] Si la sesión ha caducado al marcar, la página lleva a la entrada.
- [x] Marcar o ver un hábito de otro usuario responde 404.
- [x] Today hace como máximo 8 consultas, las mismas con 1 hábito que con 20.
- [x] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.

## Comments

**2026-12-27.** Resultados:

- Las tres tablas (`habits`, `habit_frequencies` y `completions`) se aplicaron a la base real después de copiarla en `~/habit-tracker-backups/antes-sprint-2.sql`. La migración solo añade.
- Contra un servidor temporal con la base de tests, por la IP de la wifi y a 390 px: crear, marcar, recargar, desmarcar con el teclado, un fallo simulado del guardado y una sesión sin cookies (lleva a `/login`).
- Una petición `PUT` sin token CSRF por la IP de la wifi responde 419.
- "Ver un hábito de otro usuario" todavía no tiene pantalla propia: hoy Today solo muestra los del usuario conectado. El 404 de la pantalla del hábito llega con el ticket 09.
- Si el navegador automatizado deja de responder tras entrar, es el aviso de Chrome por usar una contraseña filtrada como `password`.
