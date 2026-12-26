/**
 * Mediana y percentil 95 (rango más cercano: con 20 medidas, la segunda peor).
 *
 * @param {number[]} times
 * @returns {{ median: number, p95: number }}
 */
export function summarize(times) {
    const sorted = [...times].sort((a, b) => a - b);
    const middle = Math.floor(sorted.length / 2);
    const median = sorted.length % 2 ? sorted[middle] : (sorted[middle - 1] + sorted[middle]) / 2;

    return { median, p95: sorted[Math.ceil(sorted.length * 0.95) - 1] };
}
