# Pantallas en Blade con JavaScript sin compilar

PHP genera el HTML con plantillas Blade, y JavaScript mejora las partes interactivas, como marcar un hábito sin recargar la página, mediante `fetch`. El JavaScript y el CSS se sirven tal como se escriben, sin framework ni compilación, porque el proyecto sirve para repasar las bases de ambas partes y las pantallas son pocas.

## Opciones consideradas

- **SPA con una API JSON:** separa por completo las dos partes, pero obliga a escribir en el navegador un router y una gestión del estado que esta aplicación no necesita.
- **Vite y Tailwind, como en la plantilla de Laravel:** añaden dependencias y un paso de compilación sin una ventaja clara con este tamaño.

## Consecuencias

- La configuración de Vite y Tailwind que trae la plantilla de Laravel se elimina a propósito.
- TypeScript se usa solo para comprobar los tipos escritos con JSDoc y nunca genera código.
