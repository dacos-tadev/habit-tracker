import assert from 'node:assert/strict';
import { test } from 'node:test';
import { inOrder, showStreaks, toggle } from '../../public/js/completion.js';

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

/** Lo que devuelve un guardado correcto. */
const saved = (current = 1, best = 1) => ({ current, best });
const ignore = () => {};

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

    const done = toggle(target, server.send, ignore, ignore);

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    server.respond(saved());
    await done;
    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.deepEqual(server.methods, ['PUT']);
});

test('a second tap while saving does not undo the first one', async () => {
    const target = button();
    const server = pending();

    const first = toggle(target, server.send, ignore, ignore);
    await toggle(target, server.send, ignore, ignore);
    server.respond(saved());
    await first;

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.deepEqual(server.methods, ['PUT']);
});

test('the new streaks are handed to the card once saved', async () => {
    /** @type {unknown[]} */
    const shown = [];

    await toggle(button(), async () => saved(6, 9), ignore, (streaks) => shown.push(streaks));

    assert.deepEqual(shown, [{ current: 6, best: 9 }]);
});

test('a marked habit is unmarked with a DELETE', async () => {
    const target = button('true');
    const server = pending();

    const done = toggle(target, server.send, ignore, ignore);
    server.respond(saved());
    await done;

    assert.equal(target.getAttribute('aria-pressed'), 'false');
    assert.deepEqual(server.methods, ['DELETE']);
});

test('if it is not saved, the button goes back and the reason appears', async () => {
    const target = button('true');
    let message = '';
    const refuse = () => Promise.reject(new Error('Could not save.'));

    await toggle(target, refuse, (text) => (message = text), () => assert.fail('nada que pintar'));

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.equal(target.getAttribute('aria-busy'), null);
    assert.equal(message, 'Could not save.');
});

test('a failure while painting the streaks does not undo a saved completion', async () => {
    const target = button();
    const broken = () => {
        throw new TypeError('no card');
    };

    await assert.rejects(toggle(target, async () => saved(), ignore, broken), TypeError);

    assert.equal(target.getAttribute('aria-pressed'), 'true');
    assert.equal(target.getAttribute('aria-busy'), null);
});

test('the new streaks are written where the page shows them', () => {
    const current = { textContent: '1' };
    const best = { textContent: '2' };
    const root = /** @type {any} */ ({ querySelector: (/** @type {string} */ selector) => (selector === '[data-current]' ? current : best) });

    showStreaks(root)({ current: 9, best: 12 });

    assert.deepEqual([current.textContent, best.textContent], ['9', '12']);
});

test('an answer older than the one already shown is not painted', async () => {
    /** @type {((response: any) => void)[]} */
    const answers = [];
    const send = inOrder(() => new Promise((resolve) => answers.push(resolve)));
    /** @type {unknown[]} */
    const shown = [];
    const tap = () => toggle(button(), send, ignore, (streaks) => shown.push(streaks));

    const first = tap();
    const second = tap();
    answers[1](saved(4, 4));
    await second;
    answers[0](saved(0, 4));
    await first;

    assert.deepEqual(shown, [saved(4, 4)]);
});

test('if the last request fails, the answer of the one before is still painted', async () => {
    /** @type {{ resolve: (response: any) => void, reject: (error: Error) => void }[]} */
    const answers = [];
    const send = inOrder(() => new Promise((resolve, reject) => answers.push({ resolve, reject })));
    /** @type {unknown[]} */
    const shown = [];
    const tap = () => toggle(button(), send, ignore, (streaks) => shown.push(streaks));

    const first = tap();
    const second = tap();
    answers[1].reject(new Error('Could not save.'));
    await second;
    answers[0].resolve(saved(2, 4));
    await first;

    assert.deepEqual(shown, [saved(2, 4)]);
});
