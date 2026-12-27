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
     * El primer día del hábito.
     */
    public function start(): ?string
    {
        return array_key_first($this->frequencies);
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
