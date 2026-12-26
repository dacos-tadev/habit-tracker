# Umbral de 800 ms medido con peticiones espaciadas

Las pantallas principales y la acción de marcar deben responder en 800 ms o menos en el percentil 95. Se mide con 20 peticiones separadas por 3 segundos, y el percentil 95 es el segundo peor valor. Van espaciadas porque OPcache solo comprueba los ficheros cada 2 segundos y una ráfaga oculta el coste de leer el código desde `/mnt/c`. El uso real es así: una petición suelta cada cierto tiempo.

El tiempo depende del ordenador, por lo que se completa con un máximo de consultas por pantalla, que se comprueba en los tests y da siempre el mismo resultado.

## Opciones consideradas

- **30 peticiones (los tres, en el debate):** el percentil 95 también sería el segundo peor valor, pero cada pantalla tardaría 90 segundos.
- **500 ms (`esceptico`, que lo retiró):** es más ambicioso, pero se propuso sin ninguna medida dentro de Docker.
- **Mediana de 5 peticiones seguidas (`pragmatico`):** es más rápida de medir, pero esconde los casos lentos y el coste del disco.

## Consecuencias

- Cada pantalla tarda un minuto en medirse, así que la medida va en un comando propio, fuera de `npm run test`. Las pantallas se miden de una en una: a la vez, se repartirían el coste de comprobar los ficheros.
- Si el primer sprint no cumple el umbral, el plan se detiene y Diego decide si mueve el repositorio al disco de Linux. La cifra no se relaja.
