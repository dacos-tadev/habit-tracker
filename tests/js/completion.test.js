import assert from 'node:assert/strict';
import { test } from 'node:test';
import { toggle } from '../../public/js/completion.js';

/** Lo que completion.js usa de un botón. */
function button(pressed = 'false') {
    const attributes = new Map([['aria-pressed', pressed]]);

    return /** @type {any} */ ({
        dataset: { url: '/habits/1/completions/2026-03-10' },
        getAttribute: (/** @type {string} */ name) => attributes.get(name) ?? null,
        setAttribute: (/** @type {string} */ name, /** @type {string} */ value) => attributes.set(name, value),
        removeAttribute: (/** @type {string} */ name) => attributes.delete(name),
    });
}

/** La respuesta a un guardado correcto. */
const saved = (current = 1, best = 1) => ({ ok: true, json: async () => ({ current, best }) });

/** Una petición que no responde hasta que el test quiera. */
function pending() {
    /** @type {string[]} */
    const methods = [];
    /** @type {(response: any) => void} */
    let respond = () => {};
    const send = (/** @type {string} */ method) => {
        methods.push(method);

        return /** @type {Promise<any>} */ (new Promise((resolve) => (respond = resolve)));
    };

    return { methods, send, respond: (/** @type {any} */ response) => respond(response) };
}

test('the button changes before the server answers', async () => {
    const target = button();
    const server = pending();

    const done = toggle(target, server.send, () => {});

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    server.respond(saved());
    await done;
    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.deepEqual(server.methods, ['PUT']);
});

test('a second tap while saving does not undo the first one', async () => {
    const target = button();
    const server = pending();

    const first = toggle(target, server.send, () => {});
    await toggle(target, server.send, () => {});
    server.respond(saved());
    await first;

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.deepEqual(server.methods, ['PUT']);
});

test('the new streaks are handed to the card once saved', async () => {
    /** @type {unknown[]} */
    const shown = [];

    await toggle(button(), async () => /** @type {any} */ (saved(6, 9)), () => {}, (streaks) => shown.push(streaks));

    assert.deepEqual(shown, [{ current: 6, best: 9 }]);
});

test('a marked habit is unmarked with a DELETE', async () => {
    const target = button('true');
    const server = pending();

    const done = toggle(target, server.send, () => {});
    server.respond(saved());
    await done;

    assert.equal(target.getAttribute('aria-pressed'), 'false');
    assert.deepEqual(server.methods, ['DELETE']);
});

test('if the server fails, the button goes back and a message appears', async () => {
    const target = button();
    let message = '';

    await toggle(target, async () => /** @type {any} */ ({ ok: false, status: 500 }), (text) => (message = text));

    assert.equal(target.getAttribute('aria-pressed'), 'false');
    assert.equal(target.getAttribute('aria-busy'), null);
    assert.equal(message, 'Could not save. Check your connection and try again.');
});

test('without connection, the button goes back and a message appears', async () => {
    const target = button('true');
    let message = '';

    await toggle(target, () => Promise.reject(new TypeError('Failed to fetch')), (text) => (message = text));

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.equal(message, 'Could not save. Check your connection and try again.');
});

test('a day that is no longer admitted shows the reason given by the server', async () => {
    let message = '';
    const response = { ok: false, status: 422, json: async () => ({ message: 'This day can no longer be marked. Reload the page.' }) };

    await toggle(button(), async () => /** @type {any} */ (response), (text) => (message = text));

    assert.equal(message, 'This day can no longer be marked. Reload the page.');
});
