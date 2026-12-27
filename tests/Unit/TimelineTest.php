<?php

namespace Tests\Unit;

use App\Domain\Frequency;
use App\Domain\Timeline;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class TimelineTest extends TestCase
{
    #[TestWith(['2026-03-08', false])] // antes de crearlo
    #[TestWith(['2026-03-09', true])] // lunes, el primer día
    #[TestWith(['2026-03-10', false])] // martes
    #[TestWith(['2026-03-11', true])] // miércoles
    #[TestWith(['2026-03-20', true])] // viernes, desde el cambio
    #[TestWith(['2026-03-13', false])] // viernes anterior al cambio
    public function test_each_day_is_due_according_to_the_frequency_it_had(string $date, bool $due): void
    {
        // Lunes y miércoles; desde el lunes 16, también viernes. Desordenadas a propósito.
        $timeline = new Timeline([
            '2026-03-16' => new Frequency(1 | 4 | 16),
            '2026-03-09' => new Frequency(1 | 4),
        ]);

        $this->assertSame($due, $timeline->isDue($date));
    }

    public function test_the_due_dates_are_listed_from_the_first_day(): void
    {
        $timeline = new Timeline([
            '2026-03-09' => new Frequency(1 | 4),
            '2026-03-16' => new Frequency(1 | 4 | 16),
        ]);

        $this->assertSame(
            ['2026-03-09', '2026-03-11', '2026-03-16', '2026-03-18', '2026-03-20'],
            iterator_to_array($timeline->dueDates('2026-03-20'), false),
        );
        $this->assertSame([], iterator_to_array($timeline->dueDates('2026-03-08'), false));
        $this->assertSame([], iterator_to_array((new Timeline([]))->dueDates('2026-03-20'), false));
    }
}
