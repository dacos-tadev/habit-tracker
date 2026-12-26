# Revisión del Sprint 1

Rango revisado: `fase-plan..HEAD` (tickets 01, 02 y 03). La revisión de código se hizo sobre `8a76602..337214b` y el hallazgo importante se corrigió después. Se pasaron `deslop`, `thermo-nuclear-code-quality-review` y `/code-review high`. Las reglas de denegación impiden revisar `.env.example`, que quedó fuera.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Important | `config/fortify.php:11` | Reenviar el correo y abrir el enlace compartían contador, y tras 6 reenvíos el enlace bueno respondía 429. | Corregido con un limitador por ruta y usuario, y un test que antes fallaba. |
| Bloqueante de calidad | `app/Providers/FortifyServiceProvider.php:34` | El origen fijo del enlace no se aplicaba si ya se había generado una ruta, y salía el `Host` de la petición. | Corregido con `setRequest` y un test que antes fallaba. |
| Bloqueante de calidad | `phpunit.xml` | La suite `Unit` apuntaba a una carpeta que Git no guardaba, y los tests fallarían en un clon limpio. | Añadido `tests/Unit/.gitkeep`. |
| Menor | `app/`, `routes/console.php`, `bootstrap/app.php` | Restos de la plantilla sin uso. | Borrados. |
| Menor | `config/` | Unas 500 líneas son copia de la configuración de Laravel. | Pendiente. Diego decidió anotarlo y corregirlo en una vuelta a BUILD del sprint 1. |
| Nit | `app/Actions/Fortify/CreateNewUser.php:30` | Si Mailpit no responde, el registro muestra un 500 pero la cuenta queda creada. | Pendiente, en la misma vuelta a BUILD. |
| Nit | `public/.htaccess:29` | Con una imagen construida antes de este sprint, la cabecera `Header` hace fallar todas las páginas. | Pendiente. En este ordenador la imagen ya está reconstruida. |
| Nit | `docs/PROJECT.md:127` | La primera instalación no dice cómo generar `APP_KEY` antes de `composer install`. | Pendiente, en la misma vuelta a BUILD. |
| Menor | `Dockerfile:20` | La configuración de Apache se escribe con un `printf` de una sola línea. | Pendiente, sin urgencia. |
| Menor | `tsconfig.json` | `tsc` no revisa `scripts/perf.js` ni `tests/js`. Incluirlos puede pedir `@types/node`, que tiene que aprobar Diego. | Pendiente. |
| Menor | `bootstrap/app.php:17` | Los casos por nombre de ruta del manejador de errores deberían ir a una clase propia si aparece un tercero. | Sin cambios por ahora. |

## Segunda vuelta de BUILD

Rango revisado: `fase-verify..HEAD`. Recoge los cuatro pendientes anotados tras VERIFY: el recorte de `config/`, el error 500 con el correo caído, la documentación de la instalación y dos tests. Se pasaron `deslop` (sin cambios), `thermo-nuclear-code-quality-review` (sin bloqueantes) y `/code-review high` sobre `7745ab7..3ffdf04`.

Los hallazgos de la primera tabla sobre `config/`, Mailpit caído y `APP_KEY` quedan corregidos en esta vuelta, igual que el de la imagen antigua, que ahora está documentado.

| Severidad | Fichero y línea | Hallazgo | Qué se hizo |
|---|---|---|---|
| Important (hallado al programar) | `config/logging.php` | Apache no podía escribir en `laravel.log`, creado como `root` por los tests, y anotar un error acababa en 500. | Corregido antes de la revisión, con un test que antes fallaba. |
| Menor | `tests/Feature/EmailVerificationTest.php` | Una llamada sin efecto y los datos del registro repetidos. | Corregido. |
| Menor | `.scratch/mvp/issues/01-laravel-en-docker.md` | La nota decía cuatro ficheros en `config/` y son cinco. | Corregido. |
| Nit | `docs/PROJECT.md:139` | Actualizar una copia antigua solo reconstruía la imagen. | Corregido. |
| Anterior al cambio | `app/Models/User.php:29` | Si el servidor de correo acepta la conexión y no responde, la petición espera hasta que venza el tiempo de PHP. | Pendiente. |
| Nit | `app/Models/User.php:33` | El aviso vive en la sesión; al volver a entrar, la pantalla dice que se envió un enlace. | Pendiente; anotado en el ticket 03. |
| Nit | `resources/views/auth/verify-email.blade.php:6` | Si falla un reenvío, el aviso no dice que un correo anterior puede haber llegado. | Pendiente. |
| Menor | `app/Models/User.php:26` | El modelo escribe en la sesión. El ticket 21 debe decidir un único sitio para «no se pudo enviar el correo», sin revelar qué direcciones tienen cuenta. | Pendiente hasta el ticket 21. |
| Menor | `config/logging.php` | El permiso `0666` evita el problema sin quitar la causa, que es ejecutar artisan como `root`. | Sin cambios: la aplicación solo corre en local. |

Important abiertos: 0
