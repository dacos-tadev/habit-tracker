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
     * La frecuencia que vale un día, o null si el hábito todavía no existía.
     */
    public function frequencyOn(string $date): ?Frequency
    {
        $valid = null;
        foreach ($this->frequencies as $start => $frequency) {
            if ($start > $date) {
                break;
            }
            $valid = $frequency;
        }

        return $valid;
    }

    /**
     * Desde qué día el hábito es semanal o mensual sin interrupción, visto en $date. Cambiar los
     * días no corta el tramo; cambiar de tipo, sí.
     */
    public function typeSince(string $date): string
    {
        $since = $this->firstDay();
        $monthly = $this->frequencies[$since]->isMonthly();

        foreach ($this->frequencies as $start => $frequency) {
            if ($start > $date) {
                break;
            }
            if ($frequency->isMonthly() !== $monthly) {
                $since = $start;
                $monthly = $frequency->isMonthly();
            }
        }

        return $since;
    }

    /**
     * El mes de $date en un hábito mensual: en él cabe una sola marca. Se recorta a los días en que
     * es mensual, porque lo marcado antes o después del cambio de tipo no cumple el mes.
     *
     * @return ?array{string, string} El primer y el último día, o null si ese día no es mensual.
     */
    public function monthOf(string $date): ?array
    {
        if (! $this->frequencyOn($date)?->isMonthly()) {
            return null;
        }

        $from = max(substr($date, 0, 7).'-01', $this->typeSince($date));
        $to = gmdate('Y-m-t', strtotime("$date UTC"));
        foreach ($this->frequencies as $start => $frequency) {
            if ($start > $date && ! $frequency->isMonthly()) {
                $to = min($to, gmdate('Y-m-d', strtotime("$start UTC") - 86400));
                break;
            }
        }

        return [$from, $to];
    }

    public function isDue(string $date): bool
    {
        // Un día es un rango de un día: hay una sola forma de saber qué frecuencia vale.
        return iterator_to_array($this->dueDates($date, $date), false) !== [];
    }
}
