<?php

namespace Tests\Unit;

use App\Domain\Frequency;
use App\Domain\Streaks;
use App\Domain\Timeline;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

class StreaksTest extends TestCase
{
    /**
     * @param  list<string>  $done
     */
    #[DataProvider('dailyCases')]
    public function test_a_daily_habit(string $start, array $done, string $today, int $current, int $best): void
    {
        $streaks = Streaks::of(new Timeline([$start => new Frequency(Frequency::EVERY_DAY)]), $done, $today);

        $this->assertSame([$current, $best], [$streaks->current, $streaks->best]);
    }

    /**
     * @return array<string, array{string, list<string>, string, int, int}>
     */
    public static function dailyCases(): array
    {
        $five = ['2026-03-01', '2026-03-02', '2026-03-03', '2026-03-04', '2026-03-05'];

        return [
            'just created' => ['2026-03-01', [], '2026-03-01', 0, 0],
            'today still pending' => ['2026-03-01', $five, '2026-03-06', 5, 5],
            'today done' => ['2026-03-01', [...$five, '2026-03-06'], '2026-03-06', 6, 6],
            'the next day without marking' => ['2026-03-01', $five, '2026-03-07', 0, 5],
            'a new run shorter than the best' => ['2026-03-01', [...$five, '2026-03-07'], '2026-03-07', 1, 5],
            'completions before the start do not count' => ['2026-03-05', $five, '2026-03-05', 1, 1],
            'dates in any order' => ['2026-03-01', array_reverse($five), '2026-03-05', 5, 5],
            'across months' => ['2026-04-30', ['2026-04-30', '2026-05-01'], '2026-05-01', 2, 2],
            'across years' => ['2026-12-31', ['2026-12-31', '2027-01-01'], '2027-01-01', 2, 2],
            '29 February' => ['2028-02-28', ['2028-02-28', '2028-02-29', '2028-03-01'], '2028-03-01', 3, 3],
            '29 February missed' => ['2028-02-28', ['2028-02-28', '2028-03-01'], '2028-03-01', 1, 1],
            'the 23 hour day' => ['2026-03-28', ['2026-03-28', '2026-03-29', '2026-03-30'], '2026-03-30', 3, 3],
            'the 25 hour day' => ['2026-10-24', ['2026-10-24', '2026-10-25', '2026-10-26'], '2026-10-26', 3, 3],
        ];
    }

    // Sin base de datos: solo el cálculo, que se repite en cada carga de Today. `npm run test` lo
    // ejecuta aparte y sin PCOV, como las páginas: instrumentado tarda el triple y roza el límite.
    #[Group('timing')]
    public function test_the_streaks_of_20_habits_with_3_years_take_at_most_100_ms(): void
    {
        $timeline = new Timeline(['2023-03-10' => new Frequency(Frequency::EVERY_DAY)]);
        $done = iterator_to_array($timeline->dueDates('2026-03-10'), false);

        $start = hrtime(true);
        for ($habit = 0; $habit < 20; $habit++) {
            $streaks = Streaks::of($timeline, $done, '2026-03-10');
        }
        $milliseconds = (hrtime(true) - $start) / 1e6;

        $this->assertSame(1097, $streaks->current);
        $this->assertLessThanOrEqual(100, $milliseconds);
    }

    public function test_days_off_neither_add_nor_break(): void
    {
        // Lunes y miércoles; el martes marcado no suma.
        $timeline = new Timeline(['2026-03-09' => new Frequency([1, 3])]);

        $streaks = Streaks::of($timeline, ['2026-03-09', '2026-03-10', '2026-03-11', '2026-03-16'], '2026-03-17');

        $this->assertSame([3, 3], [$streaks->current, $streaks->best]);
    }

    /**
     * @param  list<string>  $done
     */
    #[DataProvider('monthlyCases')]
    public function test_a_monthly_habit(array $done, string $today, int $current, int $best): void
    {
        $streaks = Streaks::of(new Timeline(['2026-01-20' => Frequency::monthly()]), $done, $today);

        $this->assertSame([$current, $best], [$streaks->current, $streaks->best]);
    }

    /**
     * @return array<string, array{list<string>, string, int, int}>
     */
    public static function monthlyCases(): array
    {
        $three = ['2026-01-25', '2026-02-01', '2026-03-31'];

        return [
            'three months in a row' => [$three, '2026-03-31', 3, 3],
            'the month in course does not break it' => [$three, '2026-04-30', 3, 3],
            'a month without it breaks it' => [$three, '2026-05-01', 0, 3],
            'done again after the gap' => [[...$three, '2026-05-02'], '2026-05-02', 1, 3],
            'before the habit does not count' => [['2026-01-19'], '2026-01-31', 0, 0],
        ];
    }

    public function test_marks_from_before_a_switch_to_monthly_do_not_count(): void
    {
        $timeline = new Timeline([
            '2026-01-01' => new Frequency(Frequency::EVERY_DAY),
            '2026-03-10' => Frequency::monthly(),
        ]);

        $streaks = Streaks::of($timeline, ['2026-01-05', '2026-02-05', '2026-03-05'], '2026-03-20');

        $this->assertSame([0, 0], [$streaks->current, $streaks->best]);
    }
}
