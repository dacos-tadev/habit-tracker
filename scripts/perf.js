// Comando de rendimiento (ADR 0010). Se ejecuta dentro de `app`:
//   docker compose exec app npm run perf             Today, un hábito y marcar, con la cuenta de medida
//   docker compose exec app npm run perf -- /ruta    una página sin sesión
import { setTimeout as wait } from 'node:timers/promises';
import { summarize } from './stats.js';

const ORIGIN = 'http://localhost';

/** @type {Map<string, string>} */
const cookies = new Map();

/** Una petición que guarda y devuelve las cookies, como un navegador. */
async function request(path, { headers = {}, ...options } = {}) {
    const response = await fetch(new URL(path, ORIGIN), {
        redirect: 'manual',
        ...options,
        headers: { ...headers, Cookie: [...cookies].map(([name, value]) => `${name}=${value}`).join('; ') },
    });

    for (const cookie of response.headers.getSetCookie()) {
        const [pair] = cookie.split(';');
        const separator = pair.indexOf('=');
        cookies.set(pair.slice(0, separator), pair.slice(separator + 1));
    }

    return { status: response.status, location: response.headers.get('location'), body: await response.text() };
}

/** Lo que sigue a un atributo en el HTML de una página. */
function attribute(html, before) {
    const value = html.split(before)[1]?.split('"')[0];
    if (!value) throw new Error(`La página no tiene ${before}`);

    return value;
}

/** 20 peticiones separadas 3 segundos; la función recibe el número de cada una. */
async function measure(label, send) {
    const times = [];

    for (let number = 0; number < 20; number++) {
        if (number > 0) await wait(3000);

        const start = performance.now();
        const { status } = await send(number);
        times.push(performance.now() - start);

        if (status !== 200) throw new Error(`${label} respondió ${status}: solo se mide una respuesta 200.`);
    }

    const { median, p95 } = summarize(times);
    console.log(`${label}  mediana ${median.toFixed(0)} ms  p95 ${p95.toFixed(0)} ms`);
}

/** Entra con la cuenta de medida (`php artisan db:seed`) y mide Today, un hábito y la acción de marcar. */
async function measureAccount() {
    process.loadEnvFile('.env');
    const password = process.env.PERF_PASSWORD;
    if (!password) throw new Error('Falta PERF_PASSWORD en .env.');

    const login = await request('/login');
    const answer = await request('/login', {
        method: 'POST',
        body: new URLSearchParams({
            _token: attribute(login.body, 'name="csrf-token" content="'),
            email: 'perf@example.com',
            password,
        }),
    });
    if (!answer.location || answer.location.endsWith('/login')) {
        throw new Error(
            'No se pudo entrar con perf@example.com. Ejecuta `php artisan db:seed`; si la cuenta ya existía, ' +
                'PERF_PASSWORD en .env tiene que ser la contraseña con la que se creó.',
        );
    }

    const today = await request('/');
    const token = attribute(today.body, 'name="csrf-token" content="');
    const completion = attribute(today.body, 'data-url="');

    // El primer hábito de la cuenta de medida: tres años de historial.
    const habit = `/habits/${attribute(today.body, 'href="/habits/')}`;

    await measure(`${ORIGIN}/`, () => request('/'));
    await measure(`${ORIGIN}${habit}`, () => request(habit));
    // Marcar y desmarcar por turnos: cada petición escribe, y el hábito acaba sin marca.
    await measure(`${ORIGIN}${completion}`, (number) =>
        request(completion, {
            method: number % 2 === 0 ? 'PUT' : 'DELETE',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token },
        }),
    );
}

const path = process.argv[2];
if (path) {
    await measure(`${ORIGIN}${path}`, () => request(path));
} else {
    await measureAccount();
}
