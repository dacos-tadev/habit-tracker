import assert from 'node:assert/strict';
import { test } from 'node:test';
import { summarize } from '../../scripts/stats.js';

test('with 20 measures the p95 is the second worst', () => {
    const times = [20, 1, 19, 2, 18, 3, 17, 4, 16, 5, 15, 6, 14, 7, 13, 8, 12, 9, 11, 10];

    assert.deepEqual(summarize(times), { median: 10.5, p95: 19 });
});

test('with an odd number of measures the median is the middle one', () => {
    assert.equal(summarize([300, 100, 200]).median, 200);
});
