<?php

namespace Tests\Unit;

use App\Domain\Frequency;
use App\Domain\Timeline;
use InvalidArgumentException;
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
    }

    public function test_it_cannot_be_built_without_frequencies(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Timeline([]);
    }

    /**
     * De lunes y miércoles desde el 9. Hoy es lunes 16.
     *
     * @param  list<int>  $days
     * @param  ?array{string, list<int>|null}  $expected  Desde qué día, y qué días se guardan.
     */
    #[TestWith([[1, 3], false, null])] // lo mismo: nada
    #[TestWith([[5], false, ['2026-03-16', [5]]])]
    #[TestWith([[5], true, ['2026-03-17', [5]]])] // con hoy marcado, desde mañana
    public function test_a_change_starts_today_or_tomorrow_if_today_is_marked(array $days, bool $doneToday, ?array $expected): void
    {
        $timeline = new Timeline(['2026-03-09' => new Frequency([1, 3])]);

        $change = $timeline->change(new Frequency($days), '2026-03-16', $doneToday);

        $this->assertSame($expected, $change === null ? null : [$change['from'], $change['frequency']?->days()]);
    }

    public function test_undoing_a_change_the_same_day_only_removes_it(): void
    {
        $timeline = new Timeline(['2026-03-09' => new Frequency([1, 3]), '2026-03-16' => new Frequency([5])]);

        $change = $timeline->change(new Frequency([1, 3]), '2026-03-16', false);

        $this->assertSame(['from' => '2026-03-16', 'frequency' => null, 'restarts' => false], $change);
    }

    /**
     * Diario hasta el 15; desde el 16, mensual. Hoy es 16.
     *
     * @param  array<string, ?list<int>>  $rows  null es mensual.
     * @param  ?list<int>  $new
     */
    #[TestWith([['2026-03-09' => [1]], null, false, true])] // a mensual
    #[TestWith([['2026-03-09' => [1]], [5], false, false])] // solo los días
    #[TestWith([['2026-03-09' => null], [5], true, true])] // a semanal
    #[TestWith([['2026-03-09' => [1], '2026-03-16' => null], [1], false, false])] // deshacer el de hoy
    #[TestWith([['2026-03-09' => [1], '2026-03-17' => null], [5], true, false])] // quitar el de mañana
    #[TestWith([['2026-03-16' => [1]], null, false, true])] // creado hoy
    public function test_a_change_says_if_the_streaks_start_again(array $rows, ?array $new, bool $doneToday, bool $restarts): void
    {
        $timeline = new Timeline(array_map(fn (?array $days) => new Frequency($days), $rows));

        $change = $timeline->change(new Frequency($new), '2026-03-16', $doneToday);

        $this->assertSame($restarts, $change['restarts'] ?? null);
    }

    // Sin nada anterior que la repita, la nueva se guarda aunque se borre la única.
    public function test_changing_a_habit_created_today_keeps_it_starting_today(): void
    {
        $timeline = new Timeline(['2026-03-16' => new Frequency([1])]);

        $change = $timeline->change(new Frequency([5]), '2026-03-16', false);

        $this->assertNotNull($change);
        $this->assertSame('2026-03-16', $change['from']);
        $this->assertSame([5], $change['frequency']?->days());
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

    /** Diario desde el 10 de enero; mensual desde el 15 de marzo; lunes desde el 20 de mayo. */
    private function switching(): Timeline
    {
        return new Timeline([
            '2026-01-10' => new Frequency(Frequency::EVERY_DAY),
            '2026-02-01' => new Frequency([1]), // cambiar los días no corta el tramo
            '2026-03-15' => Frequency::monthly(),
            '2026-05-20' => new Frequency([1]),
        ]);
    }

    /**
     * @param  array{string, string}  $occasion
     */
    #[TestWith(['2026-02-02', ['2026-02-02', '2026-02-02']])] // semanal: el propio día
    #[TestWith(['2026-03-20', ['2026-03-15', '2026-03-31']])] // el mes, desde que es mensual
    #[TestWith(['2026-04-01', ['2026-04-01', '2026-04-30']])]
    #[TestWith(['2026-05-01', ['2026-05-01', '2026-05-19']])] // hasta que deja de serlo
    #[TestWith(['2026-05-25', ['2026-05-25', '2026-05-25']])]
    public function test_the_days_that_one_mark_fulfils(string $date, array $occasion): void
    {
        $this->assertSame($occasion, $this->switching()->occasionOf($date));
    }

    #[TestWith(['2026-03-14', false, '2026-01-10', '2026-03-14'])]
    #[TestWith(['2026-03-15', true, '2026-03-15', '2026-05-19'])]
    #[TestWith(['2026-06-01', false, '2026-05-20', null])] // el último tramo no tiene fin
    public function test_the_type_holds_from_the_last_switch_until_the_next(string $date, bool $monthly, string $since, ?string $until): void
    {
        $this->assertSame(['monthly' => $monthly, 'since' => $since, 'until' => $until], $this->switching()->typeOn($date));
    }
}
