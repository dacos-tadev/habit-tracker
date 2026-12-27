<?php

namespace App\Domain;

/**
 * Cuándo toca un hábito. Los días de la semana van en un número, un bit por día
 * desde el lunes; vacío significa mensual (ADR 0012).
 */
final readonly class Frequency
{
    public const DAILY = 127;

    public function __construct(public ?int $weekdays) {}

    /**
     * @param  int  $isoWeekday  1 es lunes y 7, domingo.
     */
    public function includes(int $isoWeekday): bool
    {
        return ($this->weekdays & (1 << ($isoWeekday - 1))) !== 0;
    }
}
