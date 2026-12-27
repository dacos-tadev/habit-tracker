import assert from 'node:assert/strict';
import { test } from 'node:test';
import { send } from '../../public/js/request.js';

const FAILED = 'Could not save. Check your connection and try again.';

/**
 * @param {number} status
 * @param {unknown} [body]
 */
function page(status, body = {}) {
    const seen = { url: '', method: '', headers: /** @type {Record<string, string>} */ ({}), reloads: 0 };
    globalThis.document = /** @type {any} */ ({ querySelector: () => ({ getAttribute: () => 'the-token' }) });
    globalThis.location = /** @type {any} */ ({ reload: () => seen.reloads++ });
    globalThis.fetch = /** @type {any} */ (
        async (/** @type {string} */ url, /** @type {any} */ options) => {
            Object.assign(seen, { url, method: options.method, headers: options.headers });

            return { status, ok: status < 300, json: async () => body };
        }
    );

    return seen;
}

test('every request carries the CSRF token and returns the answer', async () => {
    const seen = page(200, { current: 2, best: 3 });

    const answer = await send('PUT', '/habits/1/completions/2026-03-10');

    assert.deepEqual(answer, { current: 2, best: 3 });
    assert.equal(seen.method, 'PUT');
    assert.equal(seen.headers['X-CSRF-TOKEN'], 'the-token');
    assert.equal(seen.headers.Accept, 'application/json');
    assert.equal(seen.reloads, 0);
});

for (const status of [401, 419]) {
    test(`an expired session (${status}) reloads the page, which leads to the login`, async () => {
        const seen = page(status);

        await assert.rejects(send('PUT', '/x'), { message: FAILED });

        assert.equal(seen.reloads, 1);
    });
}

test('a server error asks to try again', async () => {
    page(500);

    await assert.rejects(send('PUT', '/x'), { message: FAILED });
});

test('without connection, it asks to try again', async () => {
    page(200);
    globalThis.fetch = () => Promise.reject(new TypeError('Failed to fetch'));

    await assert.rejects(send('PUT', '/x'), { message: FAILED });
});

test('with no answer in time, it does not claim that nothing was saved', async () => {
    page(200);
    // Lo que lanza fetch cuando vence AbortSignal.timeout.
    globalThis.fetch = () => Promise.reject(new DOMException('timed out', 'TimeoutError'));

    await assert.rejects(send('DELETE', '/x'), {
        message: 'The server did not respond. Reload the page to check if the change was saved.',
    });
});

test('a day that is no longer admitted shows the reason given by the server', async () => {
    page(422, { message: 'This day can no longer be marked. Reload the page.' });

    await assert.rejects(send('PUT', '/x'), { message: 'This day can no longer be marked. Reload the page.' });
});
