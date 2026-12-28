<?php

namespace Tests\Unit;

use App\Domain\Calendar;
use App\Domain\DayState;
use App\Domain\Frequency;
use App\Domain\Timeline;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class CalendarTest extends TestCase
{
    /** Lunes y miércoles desde el lunes 9 de marzo de 2026. */
    private function timeline(): Timeline
    {
        return new Timeline(['2026-03-09' => new Frequency([1, 3])]);
    }

    #[TestWith(['2026-03-04', DayState::Off])] // miércoles anterior a crearlo
    #[TestWith(['2026-03-09', DayState::Done])]
    #[TestWith(['2026-03-10', DayState::Off])] // martes
    #[TestWith(['2026-03-11', DayState::Missed])]
    #[TestWith(['2026-03-16', DayState::Pending])] // hoy, sin marcar todavía
    #[TestWith(['2026-03-17', DayState::Future])]
    #[TestWith(['2026-03-18', DayState::Future])] // tocará, pero no ha llegado
    public function test_each_day_of_the_month_has_one_state(string $date, DayState $state): void
    {
        $calendar = Calendar::of($this->timeline(), ['2026-03-09'], '2026-03-16', '2026-03');

        $this->assertSame($state, $calendar->days[$date]);
    }

    public function test_today_marked_is_done(): void
    {
        $calendar = Calendar::of($this->timeline(), ['2026-03-16'], '2026-03-16', '2026-03');

        $this->assertSame(DayState::Done, $calendar->days['2026-03-16']);
    }

    public function test_it_has_every_day_of_the_month(): void
    {
        $calendar = Calendar::of(new Timeline(['2028-01-01' => new Frequency(Frequency::EVERY_DAY)]), [], '2028-03-01', '2028-02');

        $this->assertSame('2028-02-01', array_key_first($calendar->days));
        $this->assertSame('2028-02-29', array_key_last($calendar->days));
        $this->assertCount(29, $calendar->days);
    }

    // El hábito empieza en noviembre de 2025 y hoy es marzo de 2026.
    #[TestWith([null, '2026-03', '2026-02', null])]
    #[TestWith(['2026-03', '2026-03', '2026-02', null])]
    #[TestWith(['2026-01', '2026-01', '2025-12', '2026-02'])]
    #[TestWith(['2025-11', '2025-11', null, '2025-12'])]
    #[TestWith(['2025-10', '2026-03', '2026-02', null])] // anterior al hábito
    #[TestWith(['2026-04', '2026-03', '2026-02', null])] // futuro
    #[TestWith(['2026-13', '2026-03', '2026-02', null])]
    #[TestWith(['2026-1', '2026-03', '2026-02', null])]
    #[TestWith(["2026-01\n", '2026-03', '2026-02', null])]
    #[TestWith([['2026-01'], '2026-03', '2026-02', null])] // ?month[]=
    public function test_the_month_shown_and_its_neighbours(mixed $asked, string $month, ?string $previous, ?string $next): void
    {
        $timeline = new Timeline(['2025-11-20' => new Frequency(Frequency::EVERY_DAY)]);

        $calendar = Calendar::of($timeline, [], '2026-03-16', $asked);

        $this->assertSame([$month, $previous, $next], [$calendar->month, $calendar->previous, $calendar->next]);
    }

    // Mensual desde el 9 de marzo; hoy es 16.
    /**
     * @param  list<string>  $done
     */
    #[TestWith([[], '2026-03-08', DayState::Off])]
    #[TestWith([[], '2026-03-10', DayState::Open])] // ni fallado ni sin programar
    #[TestWith([[], '2026-03-16', DayState::Pending])]
    #[TestWith([['2026-03-10'], '2026-03-10', DayState::Done])]
    #[TestWith([['2026-03-10'], '2026-03-16', DayState::Open])] // el mes ya está cumplido
    #[TestWith([[], '2026-03-17', DayState::Future])]
    public function test_the_days_of_a_monthly_habit(array $done, string $date, DayState $state): void
    {
        $calendar = Calendar::of(new Timeline(['2026-03-09' => Frequency::monthly()]), $done, '2026-03-16', '2026-03');

        $this->assertSame($state, $calendar->days[$date]);
    }

    public function test_each_day_that_can_be_tapped_knows_how_it_looks_unmarked(): void
    {
        $calendar = Calendar::of($this->timeline(), ['2026-03-16'], '2026-03-16', '2026-03');

        $this->assertSame(
            ['2026-03-09' => DayState::Missed, '2026-03-11' => DayState::Missed, '2026-03-16' => DayState::Pending],
            $calendar->markable,
        );
    }
}
