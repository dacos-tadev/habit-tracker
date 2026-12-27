<?php

namespace App\Domain;

/**
 * La única definición de si un hábito toca un día. Las fechas son 'Y-m-d', sin hora.
 */
final class Timeline
{
    /** Cuántos días antes de hoy se pueden corregir. */
    private const CORRECTABLE_DAYS = 7;

    /**
     * @param  array<string, Frequency>  $frequencies  Primer día en que vale cada una.
     */
    public function __construct(private array $frequencies)
    {
        ksort($this->frequencies);
    }

    /**
     * La última frecuencia guardada, aunque empiece mañana: la que enseña el formulario.
     */
    public function latest(): ?Frequency
    {
        return $this->frequencies[array_key_last($this->frequencies)] ?? null;
    }

    /**
     * El día en que empieza el hábito: antes no existía.
     */
    public function firstDay(): ?string
    {
        return array_key_first($this->frequencies);
    }

    /**
     * Los días que tocaban entre $from y $until, los dos incluidos. Sin $from, desde el primero.
     *
     * @return iterable<string>
     */
    public function dueDates(string $until, ?string $from = null): iterable
    {
        $starts = array_keys($this->frequencies);

        foreach ($starts as $index => $start) {
            $frequency = $this->frequencies[$start];
            $next = $starts[$index + 1] ?? null;
            $first = $from === null ? $start : max($start, $from);

            // En UTC todos los días duran 24 horas: el cambio de hora no afecta a las fechas.
            for ($day = strtotime("$first UTC"); ; $day += 86400) {
                $date = gmdate('Y-m-d', $day);
                if ($date > $until || ($next !== null && $date >= $next)) {
                    break;
                }
                if ($frequency->includes((int) gmdate('N', $day))) {
                    yield $date;
                }
            }
        }
    }

    /**
     * Los días que se pueden marcar y desmarcar: hoy y los 7 anteriores, si tocaban. La usan el
     * calendario para ofrecerlos y la escritura para admitirlos. Al salir de un recorrido de días,
     * una fecha imposible nunca está.
     *
     * @return list<string>
     */
    public function markableDates(string $today): array
    {
        $from = gmdate('Y-m-d', strtotime("$today UTC") - self::CORRECTABLE_DAYS * 86400);

        return iterator_to_array($this->dueDates($today, $from), false);
    }

    public function isDue(string $date): bool
    {
        // Un día es un rango de un día: hay una sola forma de saber qué frecuencia vale.
        return iterator_to_array($this->dueDates($date, $date), false) !== [];
    }
}
