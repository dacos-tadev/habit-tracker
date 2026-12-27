<?php

namespace App\Domain;

use DateTimeImmutable;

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
     * Los días que tocaba, desde el primero hasta $until incluido.
     *
     * @return iterable<string>
     */
    public function dueDates(string $until): iterable
    {
        $starts = array_keys($this->frequencies);

        foreach ($starts as $index => $from) {
            $frequency = $this->frequencies[$from];
            $next = $starts[$index + 1] ?? null;

            // En UTC todos los días duran 24 horas: el cambio de hora no afecta a las fechas.
            for ($day = strtotime("$from UTC"); ; $day += 86400) {
                $date = gmdate('Y-m-d', $day);
                if ($date > $until || $date === $next) {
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
        $current = null;
        foreach ($this->frequencies as $from => $frequency) {
            if ($from > $date) {
                break;
            }
            $current = $frequency;
        }

        // Antes de la primera frecuencia el hábito no existía.
        return $current !== null && $current->includes((int) (new DateTimeImmutable($date))->format('N'));
    }
}
