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

Important abiertos: 0
