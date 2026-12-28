import assert from 'node:assert/strict';
import { mock, test } from 'node:test';
import { dateIn, watchDay } from '../../public/js/day.js';

// El dispositivo del test está en Tokio: la fecha tiene que salir de la zona de la cuenta.
process.env.TZ = 'Asia/Tokyo';

test('the date is the one of the account time zone, not the one of the device', () => {
    const instant = new Date('2026-03-10T23:30:00Z'); // en Tokio ya es día 11

    assert.equal(dateIn('America/New_York', instant), '2026-03-10');
    assert.equal(dateIn('Europe/Madrid', instant), '2026-03-11');
    assert.equal(dateIn('Europe/Madrid', new Date('2026-01-05T12:00:00Z')), '2026-01-05');
});

/**
 * Una página de Today abierta el 10 de marzo en Madrid.
 *
 * @param {{ at: string, loadedBy?: string }} options
 */
function open({ at, loadedBy = 'navigate' }) {
    mock.timers.reset();
    mock.timers.enable({ apis: ['Date'], now: new Date(at) });
    const page = { reloads: 0, dayChanged: () => false, visibility: 'visible', listeners: /** @type {Record<string, (event: any) => void>} */ ({}) };
    const listen = (/** @type {string} */ name, /** @type {(event: any) => void} */ listener) => (page.listeners[name] = listener);
    globalThis.document = /** @type {any} */ ({
        addEventListener: listen,
        get visibilityState() {
            return page.visibility;
        },
    });
    globalThis.window = /** @type {any} */ ({ addEventListener: listen });
    globalThis.location = /** @type {any} */ ({ reload: () => page.reloads++ });
    mock.method(performance, 'getEntriesByType', () => [{ type: loadedBy }]);

    page.dayChanged = watchDay('2026-03-10', 'Europe/Madrid');

    return page;
}

const sameDay = '2026-03-10T12:00:00Z';
const nextDay = '2026-03-11T08:00:00Z';

test('coming back the same day does not reload', () => {
    const page = open({ at: sameDay });

    page.listeners.visibilitychange({});

    assert.equal(page.reloads, 0);
});

test('coming back the next day reloads only once', () => {
    const page = open({ at: sameDay });
    mock.timers.setTime(new Date(nextDay).getTime());

    page.visibility = 'hidden';
    page.listeners.visibilitychange({});
    assert.equal(page.reloads, 0);

    page.visibility = 'visible';
    page.listeners.visibilitychange({});
    page.listeners.pageshow({ persisted: true });
    assert.equal(page.reloads, 1);
});

test('a page restored by the back button is checked too', () => {
    const page = open({ at: sameDay });
    mock.timers.setTime(new Date(nextDay).getTime());

    page.listeners.pageshow({ persisted: true });

    assert.equal(page.reloads, 1);
});

test('a page restored by the back button reloads even on the same day, and only once', () => {
    const page = open({ at: sameDay });

    page.listeners.pageshow({ persisted: false });
    assert.equal(page.reloads, 0);

    page.listeners.pageshow({ persisted: true });
    page.listeners.pageshow({ persisted: true });

    assert.equal(page.reloads, 1);
});

test('a page loaded from the cache with an old date reloads', () => {
    assert.equal(open({ at: nextDay, loadedBy: 'back_forward' }).reloads, 1);
});

test('if the date still differs after reloading, it does not loop', () => {
    assert.equal(open({ at: nextDay, loadedBy: 'reload' }).reloads, 0);
});

test('before sending, a page left open past midnight reloads instead', () => {
    const page = open({ at: '2026-03-10T22:59:00Z' }); // 23:59 en Madrid

    assert.equal(page.dayChanged(), false);
    mock.timers.setTime(new Date('2026-03-10T23:01:00Z').getTime());

    assert.equal(page.dayChanged(), true);
    assert.equal(page.reloads, 1);
});

test('with the clock of the device ahead, the page can still be used', () => {
    const page = open({ at: nextDay, loadedBy: 'reload' });

    assert.equal(page.dayChanged(), false);
    assert.equal(page.reloads, 0);
});
