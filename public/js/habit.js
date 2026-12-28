import { inOrder, showStreaks, toggle } from './completion.js';
import { watchDay } from './day.js';
import './dialogs.js';
import { send } from './request.js';

const show = showStreaks(document);
const sendInOrder = inOrder(send);

for (const button of /** @type {NodeListOf<HTMLElement>} */ (document.querySelectorAll('button[data-day]'))) {
    // Cada día con su aviso, que dice cuál es: tocar otro no borra el fallo.
    const alert = /** @type {HTMLElement} */ (document.querySelector(`[data-alert="${button.dataset.day}"]`));
    button.addEventListener('click', () =>
        toggle(
            button,
            sendInOrder,
            (message) => (alert.textContent = message && `${alert.dataset.label}: ${message}`),
            (streaks) => {
                show(streaks);
                // Con algo guardado, «Nothing marked yet» ya no es cierto.
                document.querySelector('[data-nothing]')?.remove();
            },
        ),
    );
}

// Lo último: con una zona horaria que el navegador no conoce, lanza un error.
const { today, timezone } = /** @type {HTMLElement} */ (document.querySelector('main')).dataset;
watchDay(/** @type {string} */ (today), /** @type {string} */ (timezone));
