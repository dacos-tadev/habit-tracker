<?php

namespace App\Domain;

/**
 * La racha actual y la mejor. Sin base de datos ni reloj: recibe el día de hoy.
 */
final readonly class Streaks
{
    public function __construct(public int $current, public int $best) {}

    /**
     * Cuenta ocasiones seguidas: días programados si el hábito es semanal y meses si es mensual, y
     * solo desde que es de ese tipo.
     *
     * @param  list<string>  $doneDates  Fechas 'Y-m-d' con marca.
     */
    public static function of(Timeline $timeline, array $doneDates, string $today): self
    {
        $since = $timeline->typeSince($today);
        // Una ocasión es un día, 'Y-m-d', o un mes, 'Y-m'.
        $length = $timeline->frequencyOn($today)?->isMonthly() ? 7 : 10;

        $done = [];
        foreach ($doneDates as $date) {
            if ($date >= $since) {
                $done[substr($date, 0, $length)] = true;
            }
        }
        $occasions = [];
        foreach ($timeline->dueDates($today, $since) as $date) {
            $occasions[substr($date, 0, $length)] = true;
        }

        $current = $best = 0;
        foreach (array_keys($occasions) as $occasion) {
            if (isset($done[$occasion])) {
                $best = max($best, ++$current);
            } elseif ($occasion !== substr($today, 0, $length)) {
                // El día o el mes en curso no rompe la racha mientras no termine.
                $current = 0;
            }
        }

        return new self($current, $best);
    }
}
