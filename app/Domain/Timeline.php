<?php

namespace App\Domain;

use InvalidArgumentException;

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
        // Un hábito siempre tiene al menos la frecuencia con la que se creó.
        if ($frequencies === []) {
            throw new InvalidArgumentException('A timeline needs at least one frequency.');
        }
        ksort($this->frequencies);
    }

    /**
     * La última frecuencia guardada, aunque empiece mañana: la que enseña el formulario.
     */
    public function latest(): Frequency
    {
        return $this->frequencies[array_key_last($this->frequencies)];
    }

    /**
     * El día en que empieza el hábito: antes no existía.
     */
    public function firstDay(): string
    {
        return array_key_first($this->frequencies);
    }

    /**
     * Qué hay que guardar para que valga $new: se borra lo que empiece en `from` o después y, si
     * viene `frequency`, se añade en ese día. Vale desde hoy, o desde mañana si hoy está marcado, y
     * el pasado no se toca. No se guarda una igual a la anterior: así, deshacer un cambio el mismo
     * día deja el historial como estaba.
     *
     * `restarts` dice si las rachas vuelven a cero: cuando deja el tipo que tenía antes de ese día.
     * Deshacer el mismo día un cambio de tipo no las reinicia.
     *
     * @return ?array{from: string, frequency: ?Frequency, restarts: bool} null si no cambia nada.
     */
    public function change(Frequency $new, string $today, bool $doneToday): ?array
    {
        // El formulario reenvía la última guardada: cambiar solo el nombre no mueve un cambio que
        // empieza mañana.
        if ($new->equals($this->latest())) {
            return null;
        }

        $from = $doneToday ? gmdate('Y-m-d', strtotime("$today UTC") + 86400) : $today;
        $kept = array_filter($this->frequencies, fn (string $start) => $start < $from, ARRAY_FILTER_USE_KEY);
        $previous = $kept === [] ? null : $kept[array_key_last($kept)];

        return [
            'from' => $from,
            'frequency' => $previous !== null && $new->equals($previous) ? null : $new,
            // Un hábito creado hoy no tiene nada anterior: se compara con la que se borra.
            'restarts' => $new->isMonthly() !== ($previous ?? $this->latest())->isMonthly(),
        ];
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

    /**
     * El tramo en el que el hábito es semanal o mensual sin interrupción y en el que cae $date.
     * Cambiar los días no lo corta; cambiar de tipo, sí.
     *
     * @return array{monthly: bool, since: string, until: ?string} `until` es null si no tiene fin.
     */
    public function typeOn(string $date): array
    {
        $since = $this->firstDay();
        $monthly = $this->frequencies[$since]->isMonthly();

        foreach ($this->frequencies as $start => $frequency) {
            if ($frequency->isMonthly() === $monthly) {
                continue;
            }
            if ($start > $date) {
                return ['monthly' => $monthly, 'since' => $since, 'until' => gmdate('Y-m-d', strtotime("$start UTC") - 86400)];
            }
            $since = $start;
            $monthly = $frequency->isMonthly();
        }

        return ['monthly' => $monthly, 'since' => $since, 'until' => null];
    }

    /**
     * Los días que cumple una sola marca, con $date entre ellos: en un hábito semanal, ese día; en
     * uno mensual, el mes. El mes se recorta al tramo en que es mensual, porque lo marcado antes o
     * después del cambio de tipo no lo cumple.
     *
     * @return array{string, string} El primer y el último día.
     */
    public function occasionOf(string $date): array
    {
        ['monthly' => $monthly, 'since' => $since, 'until' => $until] = $this->typeOn($date);
        if (! $monthly) {
            return [$date, $date];
        }

        $end = gmdate('Y-m-t', strtotime("$date UTC"));

        return [max(substr($date, 0, 7).'-01', $since), $until === null ? $end : min($end, $until)];
    }

    public function isDue(string $date): bool
    {
        // Un día es un rango de un día: así isDue() y dueDates() no pueden discrepar.
        return iterator_to_array($this->dueDates($date, $date), false) !== [];
    }
}
