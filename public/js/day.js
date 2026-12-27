// Today abierta el día anterior: se recarga antes de que se marque el día equivocado.

/**
 * La fecha 'Y-m-d' de un instante en una zona horaria.
 *
 * @param {string} timeZone
 * @param {Date} instant
 */
export function dateIn(timeZone, instant) {
    const format = new Intl.DateTimeFormat('en-US', { timeZone, year: 'numeric', month: '2-digit', day: '2-digit' });
    const parts = Object.fromEntries(format.formatToParts(instant).map(({ type, value }) => [type, value]));

    return `${parts.year}-${parts.month}-${parts.day}`;
}

/**
 * @param {string} shown  La fecha que enseña la pantalla.
 * @param {string} timeZone  La de la cuenta.
 */
export function watchDay(shown, timeZone) {
    let reloading = false;
    const check = () => {
        if (reloading || dateIn(timeZone, new Date()) === shown) return;
        reloading = true;
        location.reload();
    };

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') check();
    });
    // Al volver con «atrás», el navegador puede enseñar la página tal como se quedó.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) check();
    });
    // También al cargar, por si salió de la caché. Nunca tras una recarga: así, con el reloj
    // del móvil adelantado, no hay bucle.
    const [navigation] = /** @type {PerformanceNavigationTiming[]} */ (performance.getEntriesByType('navigation'));
    if (navigation?.type !== 'reload') check();
}
