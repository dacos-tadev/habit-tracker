// Comando de rendimiento (ADR 0010). Se ejecuta dentro de `app`:
// docker compose exec app npm run perf -- /ruta
import { setTimeout as wait } from 'node:timers/promises';
import { summarize } from './stats.js';

const url = new URL(process.argv[2] ?? '/', 'http://localhost');
const times = [];

for (let request = 0; request < 20; request++) {
    if (request > 0) await wait(3000);

    const start = performance.now();
    const response = await fetch(url, { redirect: 'manual' });
    await response.arrayBuffer();
    times.push(performance.now() - start);

    if (response.status !== 200) {
        throw new Error(`${url} respondió ${response.status}: solo se mide una respuesta 200.`);
    }
}

const { median, p95 } = summarize(times);
console.log(`${url}  mediana ${median.toFixed(0)} ms  p95 ${p95.toFixed(0)} ms`);
