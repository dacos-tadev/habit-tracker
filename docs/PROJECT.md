# Habit Tracker

Los términos del dominio (Habit, Completion, Streak, Goal...) están definidos en [`GLOSSARY.md`](../GLOSSARY.md). El porqué de las decisiones importantes está en [`docs/adr/`](./adr/).

## Objetivo

Habit Tracker es una aplicación web sencilla para seguir hábitos personales a lo largo del tiempo. Está diseñada para cualquier persona que quiera organizar su vida. No registra nada de forma automática: es el usuario quien marca sus hábitos, y la aplicación hace que ese seguimiento sea cómodo.

En el MVP la usa solo Diego, a diario, y sirve además como proyecto de portfolio. Todavía no hay usuarios externos, porque la aplicación corre en local con Docker y se abre desde el móvil por la wifi de casa. Lo más importante es la experiencia de uso: una interfaz moderna y minimalista, pensada primero para el móvil y adaptada a escritorio. La interfaz está en inglés.

## MVP

### Cuentas

- El usuario se registra con email y contraseña, y debe verificar el email antes de usar la aplicación.
- Puede recuperar la contraseña olvidada y cambiarla con la sesión iniciada.
- Puede entrar con Google desde el ordenador. Si ya tenía una cuenta con ese email, ambas se vinculan según el [ADR 0004](./adr/0004-vincular-cuentas-con-el-mismo-email.md).
- Quien se registró con Google puede crear una contraseña con "Forgot password" para entrar desde el móvil.
- La zona horaria se detecta en el navegador al crear la cuenta y se guarda en ella. El día cambia a medianoche en esa zona.
- Cada usuario ve y modifica solo sus propios datos.

### Hábitos

- Un hábito tiene nombre, descripción, categoría, icono, color y frecuencia. Solo el nombre es obligatorio.
- La descripción es opcional y admite un máximo de 280 caracteres.
- La categoría se elige de una lista cerrada: Health, Fitness, Learning, Work, Home, Mindfulness, Social y Other. La categoría por defecto es Other.
- La categoría propone un icono y un color, que el usuario puede cambiar. Hay unos 24 iconos y una paleta cerrada de 8 colores.
- Los hábitos aparecen por orden de creación.
- Archivar retira un hábito de la vista diaria y conserva su historial. Borrar elimina también el historial y pide confirmación.

### Frecuencia

- Un hábito semanal toca en los días de la semana elegidos. Por defecto están marcados todos.
- Un hábito mensual toca una vez al mes, en cualquier día.
- Un cambio de frecuencia vale desde hoy, o desde mañana si el hábito ya está marcado hoy. Los días anteriores se siguen evaluando con la frecuencia que tenían.
- Cambiar los días de un hábito semanal conserva la racha.
- Cambiar de semanal a mensual, o al revés, conserva el historial, pero pone a cero la racha actual y la mejor. Al pasar a mensual también se quitan las metas semanal y mensual, y la anual si es mayor que 12. La aplicación avisa de estas consecuencias antes de confirmar.

### Marcar un hábito

- Un hábito está hecho o no hecho, sin cantidades.
- Se puede marcar y desmarcar hoy y los 7 días anteriores.
- No se pueden marcar fechas futuras ni días en los que el hábito no estaba programado.
- Un hábito mensual cumplido hace más de 7 días aparece hecho y con el botón desactivado, porque ya no se puede desmarcar.

### Rachas

- Cada hábito muestra su racha actual y la mejor.
- La racha semanal cuenta los días programados cumplidos seguidos. Los días no programados ni suman ni rompen la racha.
- La racha mensual cuenta los meses cumplidos seguidos.
- El día o el mes en curso no rompe la racha mientras no termine.
- Al archivar un hábito, la racha actual vuelve a cero. La mejor racha y el historial se conservan al recuperarlo.

### Metas

- Una meta es el número de veces que se quiere cumplir un hábito en una semana, un mes o un año.
- El progreso se calcula solo y vuelve a cero al empezar cada periodo. La semana empieza en lunes.
- Cada hábito admite como máximo una meta por tipo de periodo. Los hábitos mensuales solo admiten la meta anual.

### Pantallas

- **Today** es la pantalla principal y se inspira en las aplicaciones de alarmas del móvil.
  - Muestra la sección "Today", con los hábitos de hoy, y debajo la sección "This month", más discreta por tamaño y posición, no por transparencia. Un hábito mensual cumplido aparece como hecho hasta que acaba el mes.
  - Cada tarjeta tiene siempre visible el botón para marcar el hábito y muestra su racha.
  - Al tocar la tarjeta se despliega una edición rápida con el nombre, los días y un botón Save, más enlaces al historial y a la edición completa.
  - El botón "+" crea un hábito pidiendo solo el nombre. El enlace "More options" abre el formulario completo.
- **Habit** muestra la descripción, el historial en un calendario mensual, las rachas y las metas de un hábito. Aquí se corrigen los últimos 7 días.
- **Habits** es la pantalla de gestión: crear, editar todos los datos, archivar, recuperar, borrar y filtrar por categoría.
- **Help** es una página estática de preguntas frecuentes. Explica cómo cuenta la racha, por qué se ha roto, cómo corregir un día, cómo funcionan los hábitos mensuales, qué diferencia hay entre archivar y borrar, qué son las metas, qué pasa al cambiar la frecuencia y por qué Google no aparece en el móvil.
- El **menú Settings** es un desplegable disponible en todas las pantallas principales. Contiene el tema (System, Light o Dark, con System por defecto), Change password, Help y Log out. El tema se guarda en la cuenta.
- Las pantallas de cuenta cubren el registro, la entrada, la verificación del email y la recuperación y el cambio de contraseña.

Todas las pantallas cumplen los mínimos de accesibilidad de [`.claude/rules/ui.md`](../.claude/rules/ui.md) y contemplan los estados de carga, vacío y error.

### Datos de ejemplo

Un comando crea, solo en el entorno local, un usuario de demostración con varios meses de historial para enseñar la aplicación.

## OutOfScope

- Agente de IA que recomiende cómo mantener los hábitos.
- Publicación en internet, dominio propio y HTTPS.
- Envío de correo real. Los correos se capturan en local con Mailpit.
- Entrada con Google desde el móvil.
- Instalación como aplicación (PWA) y notificaciones.
- Cantidades, como páginas leídas o minutos de ejercicio.
- Comodines para proteger la racha y racha global del usuario.
- Hábitos en días fijos del mes, como el día 1 o el 15.
- Estadísticas globales y gráficos.
- Categorías creadas por el usuario y orden manual de los hábitos.
- Cambiar el email o la zona horaria, y borrar la cuenta.
- Varios idiomas.
- Accesibilidad más allá de los mínimos de `ui.md`, como una auditoría WCAG completa.

## Stack

Diego ha aprobado estas herramientas. Cualquier otra necesita su aprobación antes de instalarse.

### Contenedores

| Contenedor | Uso | Acceso |
|---|---|---|
| `php:8.5-apache` | Aplicación, con las extensiones que pida Laravel, PCOV para medir la cobertura, Composer y Node 24 para las comprobaciones | Ordenador y wifi de casa |
| `mysql:9.7` | Base de datos (versión LTS) | Solo el ordenador (`127.0.0.1`) |
| Mailpit | Captura de los correos | Solo el ordenador (`127.0.0.1`) |

### PHP

- **Aplicación:** `laravel/framework` 13, `laravel/fortify`, `laravel/socialite` y `laravel/tinker`. No se usa ningún kit de inicio.
- **Desarrollo:** los paquetes de la plantilla de Laravel, entre ellos Pint para el estilo y PHPUnit para los tests, y `larastan/larastan` para los tipos.

### Frontend

- Plantillas Blade, CSS y módulos JavaScript servidos directamente desde `public/`, sin Vite, Tailwind ni compilación.
- Iconos SVG de Lucide copiados en el proyecto junto con su licencia ISC.
- **Desarrollo:** `eslint`, `@eslint/js`, `globals` y `typescript`. TypeScript solo comprueba los tipos escritos con JSDoc. Los tests usan `node --test`, incluido en Node.
- **Comprobaciones en navegador:** `agent-browser`, instalado en el ordenador y no en el contenedor. Lo usa `sh tests/browser/long-name.sh`, que no forma parte de las cuatro comprobaciones.

### Seguridad del entorno

- La conexión entre el móvil y el ordenador es HTTP sin cifrar. La aplicación debe usarse solo en la wifi de casa y con una contraseña que no se use en otro sitio.
- Las credenciales de Google las crea Diego en Google Cloud y se guardan en `.env`, que no se sube al repositorio.

## Comandos

### Primera vez

1. Copiar `.env.example` a `.env` y rellenar `DB_PASSWORD` antes de arrancar MySQL. Sin ella, `docker compose` no ejecuta nada.
2. Generar la clave de la aplicación con el comando de abajo y pegar la línea que imprime, completa y con `base64:`, en `APP_KEY` dentro de `.env`. No se usa `php artisan key:generate`, porque en este punto Laravel aún no está instalado.

   ```
   docker compose run --rm --no-deps app php -r "echo 'base64:'.base64_encode(random_bytes(32)), PHP_EOL;"
   ```

3. `docker compose run --rm app composer install`
4. `docker compose run --rm app npm ci`
5. `docker compose up -d` y `docker compose exec app php artisan migrate`
6. Para los datos de ejemplo, rellenar `DEMO_PASSWORD` y `PERF_PASSWORD` en `.env` y ejecutar `docker compose exec app php artisan db:seed`.

### Actualizar una copia antigua

Docker construye la imagen de `app` la primera vez y después la reutiliza. Si el `Dockerfile` ha cambiado desde entonces, hay que reconstruirla con `docker compose build app` y volver a arrancar con `docker compose up -d`. Con una imagen anterior al Sprint 1, a la que le falta el módulo `headers` de Apache, todas las páginas fallan.

Reconstruir la imagen no actualiza las dependencias ni la base de datos, que viven en volúmenes. Cuando llega código nuevo hay que ejecutar antes `docker compose up -d`, que recrea los contenedores si ha cambiado `compose.yaml`, y después `docker compose run --rm app composer install`, `docker compose run --rm app npm ci` y, después de hacer una copia de la base de datos (`docker compose exec mysql db-backup`), `docker compose exec app php artisan migrate`.

### Entorno

| Comando | Qué hace |
|---|---|
| `docker compose up -d` | Arranca la aplicación, MySQL y Mailpit |
| `docker compose down` | Detiene los contenedores y conserva los datos |
| `docker compose exec app php artisan migrate` | Aplica las migraciones |
| `docker compose exec app php artisan db:seed` | Crea las cuentas `demo@example.com` (para enseñar la aplicación) y `perf@example.com` (para medir), con las contraseñas de `.env`. Solo en local; una cuenta que ya existe no se toca |

El servicio de la aplicación se llama `app` en `docker compose`.

### Copia y restauración

| Comando | Qué hace |
|---|---|
| `docker compose exec mysql db-backup` | Guarda la base real en `backups/`, con la fecha y la hora UTC en el nombre |
| `docker compose exec mysql db-restore <copia.sql> habit_tracker_test` | Restaura una copia en la base de tests, para comprobarla sin tocar la real |
| `docker compose exec mysql db-restore <copia.sql> habit_tracker` | Sustituye la base real. Pide escribir su nombre y antes guarda otra copia |

Antes de restaurar la base real hay que parar la aplicación con `docker compose stop app`, para que no guarde nada entre la copia previa y la restauración, y arrancarla después con `docker compose start app`. Si la base no existe o está dañada y la copia previa falla, el comando lo dice y pide escribir `sin copia` para seguir sin ella. Si falla la importación, la base queda a medias y el comando muestra la orden para volver a la copia previa.

Haz una copia antes de cada migración, antes de traer código nuevo y antes de cualquier operación manual sobre la base. Después de restaurar una copia anterior a una migración hay que ejecutar otra vez `docker compose exec app php artisan migrate`. `backups/` está fuera de Git: si quieres conservar las copias aunque se pierda este ordenador, hay que llevarlas a otro sitio. La base de tests se vacía en la siguiente ejecución de `npm run test`.

### Comprobaciones

Son los comandos de `docs/checks.json`. Cada uno ejecuta un script de npm dentro de un contenedor `app` temporal, que revisa el PHP y el JavaScript. No hace falta tener Node ni PHP en el ordenador. Si MySQL no está arrancado, Docker lo arranca antes.

| Comando | PHP | JavaScript |
|---|---|---|
| `docker compose run --rm app npm run lint` | `pint --test` | `eslint` |
| `docker compose run --rm app npm run typecheck` | `phpstan analyse` | `tsc --noEmit` |
| `docker compose run --rm app npm run test` | `php artisan test --coverage --min=80`, y los tests de tiempo con `phpunit` sin PCOV (directo, porque `artisan test` no pasa `-d` a su proceso hijo) | `node --test` |
| `docker compose run --rm app npm run audit` | `composer audit` | `npm audit` |

La cobertura mínima del 80 % se aplica al código PHP.

### Rendimiento

`docker compose exec app npm run perf` entra con la cuenta de medida y mide Today, la pantalla de un hábito y la acción de marcar: 20 peticiones separadas 3 segundos por cada una, contra `http://localhost` dentro de `app`, con la mediana y el p95 ([ADR 0010](./adr/0010-rendimiento-con-peticiones-espaciadas.md)). Con `npm run perf -- /ruta` mide una página sin sesión. En Git Bash hay que anteponer `MSYS_NO_PATHCONV=1`, o la ruta se convierte en una de Windows.
