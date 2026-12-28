/**
 * Lo que toggle() pinta al guardar: las rachas nuevas, dentro de `root`.
 *
 * @param {ParentNode} root
 */
export function showStreaks(root) {
    return (/** @type {{ current: number, best: number }} */ { current, best }) => {
        /** @type {HTMLElement} */ (root.querySelector('[data-current]')).textContent = String(current);
        /** @type {HTMLElement} */ (root.querySelector('[data-best]')).textContent = String(best);
    };
}

/**
 * Varios días escriben en la misma racha y las respuestas pueden llegar desordenadas. Devuelve null
 * si ya ha contestado una petición enviada después: su racha es más reciente.
 *
 * @param {(method: 'PUT' | 'DELETE', url: string) => Promise<{ current: number, best: number }>} send
 */
export function inOrder(send) {
    let sent = 0;
    let answered = 0;

    return async (/** @type {'PUT' | 'DELETE'} */ method, /** @type {string} */ url) => {
        const turn = ++sent;
        const streaks = await send(method, url);
        if (turn < answered) return null;
        answered = turn;

        return streaks;
    };
}

/**
 * Marca o desmarca un hábito. El botón cambia al instante y vuelve atrás si no se guarda.
 *
 * @param {HTMLElement} button
 * @param {(method: 'PUT' | 'DELETE', url: string) => Promise<{ current: number, best: number } | null>} send
 * @param {(message: string) => void} report
 * @param {(streaks: { current: number, best: number }) => void} show
 */
export async function toggle(button, send, report, show) {
    // Un doble toque con la wifi lenta no deshace la marca.
    if (button.getAttribute('aria-busy') === 'true') return;

    const before = button.getAttribute('aria-pressed') === 'true';
    button.setAttribute('aria-busy', 'true');
    button.setAttribute('aria-pressed', String(!before));
    report('');

    let streaks;
    try {
        streaks = await send(before ? 'DELETE' : 'PUT', /** @type {string} */ (button.dataset.url));
    } catch (error) {
        console.error(error);
        button.setAttribute('aria-pressed', String(before));
        report(/** @type {Error} */ (error).message);
        return;
    } finally {
        button.removeAttribute('aria-busy');
    }

    // Fuera del try: un fallo al pintar no deshace una marca que ya está guardada.
    if (streaks) show(streaks);
}
