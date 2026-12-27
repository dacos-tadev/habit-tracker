<?php

namespace App\Domain;

/**
 * Cómo se enseña un día en el calendario de un hábito.
 */
enum DayState: string
{
    case Done = 'done';
    case Missed = 'missed';
    case Off = 'off';
    /** Hoy, todavía sin marcar. */
    case Pending = 'pending';
    case Future = 'future';

    public function label(): string
    {
        return match ($this) {
            self::Done => 'Done',
            self::Missed => 'Not done',
            self::Off => 'Not scheduled',
            self::Pending => 'Still to do',
            self::Future => 'Upcoming',
        };
    }
}
