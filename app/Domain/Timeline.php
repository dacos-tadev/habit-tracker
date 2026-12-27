<?php

namespace App\Domain;

/**
 * La única definición de si un hábito toca un día. Las fechas son 'Y-m-d', sin hora.
 */
final class Timeline
{
    /**
     * @param  array<string, Frequency>  $frequencies  Primer día en que vale cada una.
     */
    public function __construct(private array $frequencies)
    {
        ksort($this->frequencies);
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

    public function isDue(string $date): bool
    {
        // Un día es un rango de un día: hay una sola forma de saber qué frecuencia vale.
        return iterator_to_array($this->dueDates($date, $date), false) !== [];
    }
}
