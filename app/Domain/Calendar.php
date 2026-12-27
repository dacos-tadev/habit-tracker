<?php

namespace App\Domain;

/**
 * Un mes del historial de un hábito. Sin base de datos ni reloj: recibe el día de hoy.
 */
final readonly class Calendar
{
    /**
     * @param  string  $month  'Y-m'.
     * @param  array<string, DayState>  $days  Todos los días del mes, en orden.
     * @param  ?string  $previous  El mes anterior, si se puede ver.
     * @param  ?string  $next  El siguiente, si se puede ver.
     * @param  list<string>  $markable  Los días de este mes que se pueden corregir.
     */
    private function __construct(
        public string $month,
        public array $days,
        public ?string $previous,
        public ?string $next,
        public array $markable,
    ) {}

    /**
     * Se ven los meses desde el primero del hábito hasta el de hoy. Si el pedido no es uno de
     * ellos, o no es un mes, se enseña el de hoy.
     *
     * @param  list<string>  $doneDates  Fechas 'Y-m-d' con marca.
     * @param  mixed  $asked  El mes pedido, tal como llega en la petición.
     */
    public static function of(Timeline $timeline, array $doneDates, string $today, mixed $asked): self
    {
        $current = substr($today, 0, 7);
        $first = substr($timeline->firstDay() ?? $today, 0, 7);
        $month = is_string($asked) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $asked) === 1
            && $asked >= $first && $asked <= $current ? $asked : $current;

        $start = strtotime("$month-01 UTC");
        $end = "$month-".gmdate('t', $start);
        $done = array_fill_keys($doneDates, true);
        $due = array_fill_keys(iterator_to_array($timeline->dueDates($end, "$month-01"), false), true);

        $days = [];
        for ($day = $start, $date = "$month-01"; $date <= $end; $day += 86400, $date = gmdate('Y-m-d', $day)) {
            $days[$date] = match (true) {
                $date > $today => DayState::Future,
                isset($done[$date]) => DayState::Done,
                ! isset($due[$date]) => DayState::Off,
                $date === $today => DayState::Pending,
                default => DayState::Missed,
            };
        }

        return new self(
            $month,
            $days,
            $month > $first ? gmdate('Y-m', strtotime('-1 month', $start)) : null,
            $month < $current ? gmdate('Y-m', strtotime('+1 month', $start)) : null,
            array_values(array_intersect(array_keys($days), $timeline->markableDates($today))),
        );
    }
}
