<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class MonthlyHabitTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    /** Mensual desde el 1 de enero. Hoy es 16 de marzo. */
    private Habit $habit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-03-16 12:00:00 UTC');
        $this->user = User::factory()->create(['timezone' => 'Europe/Madrid']);
        $this->habit = $this->user->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        $this->actingAs($this->user);
    }

    private function url(string $date): string
    {
        return "/habits/{$this->habit->id}/completions/$date";
    }

    public function test_the_full_form_creates_a_monthly_habit_that_shows_under_this_month(): void
    {
        $this->user->addHabit('Read');

        $this->post('/habits', ['name' => 'Haircut', 'type' => 'monthly', 'days' => [1, 2]])->assertSessionHasNoErrors();

        $this->assertNull($this->user->habits()->where('name', 'Haircut')->sole()->frequencies()->sole()->weekdays);
        $this->get('/')->assertSeeInOrder(['Read', 'This month', 'Haircut']);
    }

    public function test_the_full_form_creates_a_weekly_habit_with_the_chosen_days(): void
    {
        $this->post('/habits', ['name' => 'Gym', 'type' => 'weekly', 'days' => [1, 5]])->assertSessionHasNoErrors();

        $this->assertSame(
            (new Frequency([1, 5]))->bits(),
            $this->user->habits()->where('name', 'Gym')->sole()->frequencies()->sole()->weekdays,
        );
    }

    public function test_a_new_weekly_habit_without_days_is_explained_and_not_created(): void
    {
        $this->from('/')->followingRedirects()->post('/habits', ['name' => 'Gym', 'type' => 'weekly'])
            ->assertSee('Choose at least one day.')
            ->assertSee('data-autoopen', false);

        $this->assertDatabaseCount('habits', 1);
    }

    public function test_this_month_does_not_appear_without_monthly_habits(): void
    {
        $this->habit->delete();
        $this->user->addHabit('Read');

        $this->get('/')->assertDontSee('This month');
    }

    public function test_it_stays_done_until_the_last_day_and_is_pending_on_the_1st(): void
    {
        $this->putJson($this->url('2026-03-16'))->assertExactJson(['current' => 1, 'best' => 1]);

        $this->travelTo('2026-03-31 12:00:00 UTC');
        $this->get('/')->assertSee('aria-pressed="true"', false);

        $this->travelTo('2026-04-01 12:00:00 UTC');
        $this->get('/')->assertSee('aria-pressed="false"', false)->assertSee($this->url('2026-04-01'), false);
    }

    public function test_only_one_mark_a_month(): void
    {
        $this->putJson($this->url('2026-03-10'))->assertSuccessful();
        $this->putJson($this->url('2026-03-10'))->assertSuccessful();

        $this->putJson($this->url('2026-03-16'))
            ->assertUnprocessable()
            ->assertJsonPath('message', 'This month is already done on 10 March. Unmark that day first.');

        $this->assertDatabaseCount('completions', 1);
    }

    public function test_marking_30_january_on_3_february_counts_for_january(): void
    {
        $this->travelTo('2026-02-03 12:00:00 UTC');

        $this->putJson($this->url('2026-01-30'))->assertExactJson(['current' => 1, 'best' => 1]);

        $this->get('/')->assertSee('aria-pressed="false"', false);
        $this->putJson($this->url('2026-02-03'))->assertExactJson(['current' => 2, 'best' => 2]);
    }

    // Hoy es 16: el 9 es hace 7 días y todavía se puede desmarcar; el 8, ya no.
    #[TestWith(['2026-03-09', false])]
    #[TestWith(['2026-03-08', true])]
    public function test_done_more_than_7_days_ago_the_button_is_locked_and_dated(string $date, bool $locked): void
    {
        $this->habit->completions()->create(['date' => $date]);

        $page = $this->get('/')->assertSee('aria-pressed="true"', false)->assertSee($this->url($date), false);

        if ($locked) {
            $page->assertSee('Done on 8 March');
            $this->assertMatchesRegularExpression('/aria-pressed="true"[^>]*\sdisabled/', (string) $page->getContent());
        } else {
            $page->assertDontSee('Done on');
            $this->assertDoesNotMatchRegularExpression('/aria-pressed="true"[^>]*\sdisabled/', (string) $page->getContent());
        }
    }

    public function test_its_name_can_be_changed_without_days(): void
    {
        $this->from('/')->put("/habits/{$this->habit->id}", ['habit_name' => 'Money', 'type' => 'monthly', 'loaded' => 'monthly'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Money', $this->habit->refresh()->name);
        $this->assertNull($this->habit->frequencies()->sole()->weekdays);
    }

    public function test_the_page_of_a_monthly_habit_does_not_show_missed_days(): void
    {
        $this->get("/habits/{$this->habit->id}")
            ->assertOk()
            ->assertSee('data-date="2026-03-10" data-state="open"', false)
            ->assertDontSee('data-state="missed"', false)
            ->assertSee('Only one day a month.');
    }

    public function test_today_uses_at_most_8_queries_with_20_habits_and_10_changes_each(): void
    {
        for ($number = 1; $number < 20; $number++) {
            $this->user->addHabit("Habit $number", $number < 5 ? Frequency::monthly() : new Frequency(Frequency::EVERY_DAY), '2023-01-01');
        }
        foreach ($this->user->habits as $habit) {
            $monthly = $habit->frequencies()->sole()->weekdays === null;
            for ($change = 1; $change <= 10; $change++) {
                $habit->frequencies()->create([
                    'effective_from' => sprintf('2024-%02d-01', $change),
                    'weekdays' => $change % 2 === 0 && $monthly ? null : 1 + $change,
                ]);
            }
        }

        $this->assertLessThanOrEqual(8, $this->queriesFor($this->user, '/'));
    }

    public function test_with_the_name_and_the_days_wrong_only_the_name_takes_the_focus(): void
    {
        $content = (string) $this->from('/')->followingRedirects()->post('/habits', ['name' => ' ', 'type' => 'weekly'])->getContent();

        preg_match('/<dialog id="new-habit".*?<\/dialog>/s', $content, $dialog);
        $this->assertSame(1, substr_count($dialog[0], ' autofocus'));
    }

    // Hoy es 16. Con la marca del día 8, que ya no se puede quitar, el mes está cerrado.
    public function test_when_the_mark_of_the_month_is_locked_no_day_of_that_month_is_offered(): void
    {
        $this->habit->completions()->create(['date' => '2026-03-08']);

        $this->get("/habits/{$this->habit->id}")->assertDontSee('data-url="', false);
        $this->putJson($this->url('2026-03-16'))
            ->assertUnprocessable()
            ->assertJsonPath('message', 'This month is already done on 8 March.');
    }

    public function test_the_calendar_says_one_day_a_month_only_while_it_is_monthly(): void
    {
        $this->travelTo('2026-03-16 12:00:00 UTC');
        $habit = $this->user->addHabit('Read', from: '2026-03-01');
        $habit->frequencies()->create(['effective_from' => '2026-03-17', 'weekdays' => null]);

        $this->get("/habits/{$habit->id}")->assertDontSee('Only one day a month.');
    }

    public function test_a_rejected_new_habit_shows_the_options_that_were_chosen(): void
    {
        $open = function (array $chosen): bool {
            $content = (string) $this->from('/')->followingRedirects()->post('/habits', ['name' => ' ', ...$chosen])->getContent();

            return preg_match('/<details class="more"\s+open/', $content) === 1;
        };

        $this->assertTrue($open(['type' => 'monthly']));
        $this->assertTrue($open(['type' => 'weekly', 'days' => [1]]));
        $this->assertFalse($open(['type' => 'weekly', 'days' => [1, 2, 3, 4, 5, 6, 7]]));
    }
}
