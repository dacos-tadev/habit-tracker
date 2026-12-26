# Laravel en lugar de PHP sin framework

La idea inicial era usar PHP sin framework para repasar lo visto en clase. Al incluir en el MVP la verificación del email, la recuperación de la contraseña y la entrada con Google, decidimos usar Laravel 13 con Fortify y Socialite, porque es la forma en que se suelen resolver estas funciones en proyectos reales y evita escribir a mano código de seguridad delicado.

## Opciones consideradas

- **PHP sin framework, con PDO y un router propio:** se practica más la base del lenguaje, pero hay que escribir y probar toda la seguridad de las cuentas.
- **Laravel con un kit de inicio:** trae hechas las pantallas de cuenta, pero los kits web incluyen React, Vue, Svelte o Livewire, además de Tailwind, y eso contradice el [ADR 0002](./0002-blade-y-javascript-sin-compilar.md).

## Consecuencias

- Se practica menos PHP y SQL a mano.
- Fortify aporta la lógica de las cuentas, y las pantallas se escriben en el proyecto.
- Laravel 13 exige PHP 8.3 o superior. El PHP 8.2 instalado en el ordenador no sirve, así que PHP y Composer se ejecutan siempre dentro de Docker.
