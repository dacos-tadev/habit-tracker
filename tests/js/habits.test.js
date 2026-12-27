import assert from 'node:assert/strict';
import { test } from 'node:test';

test('the list of habits restored by the back button is loaded again', async () => {
    let reloads = 0;
    /** @type {(event: any) => void} */
    let onPageShow = () => {};
    globalThis.window = /** @type {any} */ ({ addEventListener: (/** @type {string} */ name, /** @type {any} */ listener) => (onPageShow = listener) });
    globalThis.location = /** @type {any} */ ({ reload: () => reloads++ });

    await import('../../public/js/habits.js');

    onPageShow({ persisted: false });
    assert.equal(reloads, 0);
    onPageShow({ persisted: true });
    assert.equal(reloads, 1);
});
