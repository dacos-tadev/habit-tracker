<?php

namespace App\Domain;

/**
 * La racha actual y la mejor. Sin base de datos ni reloj: recibe el día de hoy.
 */
final readonly class Streaks
{
    public function __construct(public int $current, public int $best) {}

    /**
     * @param  list<string>  $doneDates  Fechas 'Y-m-d' con marca.
     */
    public static function of(Timeline $timeline, array $doneDates, string $today): self
    {
        $start = $timeline->start();
        if ($start === null) {
            return new self(0, 0);
        }

        $done = array_fill_keys($doneDates, true);
        $current = $best = 0;

        // En UTC todos los días duran 24 horas: el cambio de hora no afecta a las fechas.
        $end = strtotime("$today UTC");
        for ($day = strtotime("$start UTC"); $day <= $end; $day += 86400) {
            $date = gmdate('Y-m-d', $day);

            if (! $timeline->isDue($date)) {
                continue;
            }

            if (isset($done[$date])) {
                $best = max($best, ++$current);
            } elseif ($date !== $today) {
                // El día en curso no rompe la racha mientras no termine.
                $current = 0;
            }
        }

        return new self($current, $best);
    }
}
