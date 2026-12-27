const FAILED = 'Could not save. Check your connection and try again.';

/**
 * Marca o desmarca un hábito. El botón cambia al instante y vuelve atrás si no se guarda.
 *
 * @param {HTMLElement} button
 * @param {(method: 'PUT' | 'DELETE', url: string) => Promise<Response>} send
 * @param {(message: string) => void} report
 * @param {(streaks: { current: number, best: number }) => void} [show]
 */
export async function toggle(button, send, report, show = () => {}) {
    // Un doble toque con la wifi lenta no deshace la marca.
    if (button.getAttribute('aria-busy') === 'true') return;

    const before = button.getAttribute('aria-pressed') === 'true';
    button.setAttribute('aria-busy', 'true');
    button.setAttribute('aria-pressed', String(!before));
    report('');

    let message = FAILED;
    try {
        const response = await send(before ? 'DELETE' : 'PUT', /** @type {string} */ (button.dataset.url));
        if (response.ok) {
            show(await response.json());
            button.removeAttribute('aria-busy');
            return;
        }
        if (response.status === 422) message = (await response.json()).message;
    } catch (error) {
        console.error(error);
    }

    button.setAttribute('aria-pressed', String(before));
    report(message);
    button.removeAttribute('aria-busy');
}
