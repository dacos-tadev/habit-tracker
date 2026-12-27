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
            '2026-03-16' => new Frequency([1, 3, 5]),
            '2026-03-09' => new Frequency([1, 3]),
        ]);

        $this->assertSame($due, $timeline->isDue($date));
    }

    public function test_the_due_dates_are_listed_from_the_first_day(): void
    {
        $timeline = new Timeline([
            '2026-03-09' => new Frequency([1, 3]),
            '2026-03-16' => new Frequency([1, 3, 5]),
        ]);

        $this->assertSame(
            ['2026-03-09', '2026-03-11', '2026-03-16', '2026-03-18', '2026-03-20'],
            iterator_to_array($timeline->dueDates('2026-03-20'), false),
        );
        $this->assertSame([], iterator_to_array($timeline->dueDates('2026-03-08'), false));
        $this->assertSame([], iterator_to_array((new Timeline([]))->dueDates('2026-03-20'), false));
    }

    /**
     * @param  list<string>  $due
     */
    #[TestWith(['2026-03-01', '2026-03-11', ['2026-03-09', '2026-03-11']])] // empieza antes del primer día
    #[TestWith(['2026-03-16', '2026-03-20', ['2026-03-16', '2026-03-18', '2026-03-20']])] // justo en el cambio
    #[TestWith(['2026-03-17', '2026-03-23', ['2026-03-18', '2026-03-20', '2026-03-23']])] // después del cambio
    #[TestWith(['2026-03-11', '2026-03-16', ['2026-03-11', '2026-03-16']])] // lo cruza
    #[TestWith(['2026-03-01', '2026-03-08', []])] // todo antes del primer día
    #[TestWith(['2026-03-20', '2026-03-09', []])] // al revés
    public function test_the_due_dates_of_a_range(string $from, string $until, array $due): void
    {
        $timeline = new Timeline([
            '2026-03-09' => new Frequency([1, 3]),
            '2026-03-16' => new Frequency([1, 3, 5]),
        ]);

        $this->assertSame($due, iterator_to_array($timeline->dueDates($until, $from), false));
    }

    public function test_today_and_the_7_days_before_can_be_marked_if_they_were_due(): void
    {
        $timeline = new Timeline(['2026-03-02' => new Frequency([1, 3])]); // lunes y miércoles

        // Lunes 16: entra el lunes 9 (hace 7 días) y no el miércoles 4.
        $this->assertSame(['2026-03-09', '2026-03-11', '2026-03-16'], $timeline->markableDates('2026-03-16'));
    }
}
