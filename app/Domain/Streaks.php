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
        ['monthly' => $monthly, 'since' => $since] = $timeline->typeOn($today);
        // Una ocasión es un día, 'Y-m-d', o un mes, 'Y-m'. Timeline::occasionOf() la da como rango,
        // pero pedirlo día a día es caro: esto se repite con años de historial en cada Today. Solo
        // el mensual tiene que recortar las fechas.
        $month = fn (string $date) => substr($date, 0, 7);
        // Las marcas de antes de ser mensual no cumplen el mes en que cambió.
        $done = array_fill_keys(
            $monthly ? array_map($month, array_filter($doneDates, fn (string $date) => $date >= $since)) : $doneDates,
            true,
        );
        $ongoing = $monthly ? $month($today) : $today;

        $current = $best = 0;
        $previous = null;
        foreach ($timeline->dueDates($today, $since) as $date) {
            $occasion = $monthly ? $month($date) : $date;
            // Un mes tiene muchos días y cuenta una vez.
            if ($occasion === $previous) {
                continue;
            }
            $previous = $occasion;

            if (isset($done[$occasion])) {
                $best = max($best, ++$current);
            } elseif ($occasion !== $ongoing) {
                // El día o el mes en curso no rompe la racha mientras no termine.
                $current = 0;
            }
        }

        return new self($current, $best);
    }
}
