<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class HabitPageTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Habit $habit;

    /** Un hábito diario creado el 20 de febrero, visto el 10 de marzo. */
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-02-20 12:00:00 UTC');
        $this->user = User::factory()->create(['timezone' => 'Europe/Madrid']);
        $this->habit = $this->user->addHabit('Read');
        $this->habit->markDone('2026-02-20', '2026-02-20');
        $this->travelTo('2026-03-10 12:00:00 UTC');
        $this->actingAs($this->user);
    }

    /**
     * @return TestResponse<Response>
     */
    private function open(string $query = ''): TestResponse
    {
        return $this->get("/habits/{$this->habit->id}$query")->assertOk();
    }

    public function test_it_shows_the_name_the_streaks_and_the_current_month(): void
    {
        $this->open()
            ->assertSeeInOrder(['Read', 'Streak', '>0<', 'Best', '>1<', 'March 2026'], false)
            ->assertSee('data-date="2026-03-09" data-state="missed"', false)
            ->assertSee('data-date="2026-03-10" data-state="pending"', false)
            ->assertSee('data-date="2026-03-11" data-state="future"', false);
    }

    public function test_previous_months_can_be_seen(): void
    {
        $this->open()->assertSee("/habits/{$this->habit->id}?month=2026-02", false);

        $this->open('?month=2026-02')
            ->assertSee('February 2026')
            ->assertSee('data-date="2026-02-19" data-state="off"', false)
            ->assertSee('data-date="2026-02-20" data-state="done"', false)
            ->assertSee("/habits/{$this->habit->id}?month=2026-03", false)
            ->assertDontSee('month=2026-01', false);
    }

    public function test_a_wrong_month_shows_the_current_one(): void
    {
        foreach (['?month=abc', '?month=2027-01', '?month=2025-01', '?month[]=2026-02'] as $query) {
            $this->open($query)->assertSee('March 2026');
        }
    }

    public function test_today_links_to_the_habit_and_back(): void
    {
        $this->get('/')->assertSee("href=\"/habits/{$this->habit->id}\"", false);

        $this->open()->assertSee('href="/"', false);
    }

    public function test_the_habit_of_another_user_responds_404(): void
    {
        $this->actingAs(User::factory()->create())->get("/habits/{$this->habit->id}")->assertNotFound();
        $this->actingAs($this->user)->get('/habits/999999')->assertNotFound();
    }

    public function test_it_uses_at_most_8_queries_with_3_years_of_history(): void
    {
        $habit = $this->user->addHabit('Old', from: '2023-03-10');
        $habit->completions()->insert(array_map(
            fn (int $day) => ['habit_id' => $habit->id, 'date' => gmdate('Y-m-d', strtotime('2023-03-10 UTC') + $day * 86400)],
            range(0, 1095),
        ));

        foreach (['', '?month=2023-03', '?month=2025-02'] as $query) {
            $this->assertLessThanOrEqual(8, $this->queriesFor($this->user, "/habits/{$habit->id}$query"));
        }
    }

    public function test_only_today_and_the_7_days_before_can_be_tapped(): void
    {
        $url = fn (string $date) => "data-url=\"/habits/{$this->habit->id}/completions/$date\"";
        $this->habit->markDone('2026-03-09', '2026-03-10');

        $this->open()
            ->assertSee($url('2026-03-03'), false)
            ->assertSee($url('2026-03-10'), false)
            ->assertDontSee($url('2026-03-02'), false)
            ->assertDontSee($url('2026-03-11'), false)
            ->assertSeeInOrder(['aria-label="Done: Monday 9 March"', 'aria-pressed="true"', 'aria-label="Done: Tuesday 10 March"', 'aria-pressed="false"'], false);
    }

    public function test_the_days_off_cannot_be_tapped(): void
    {
        $habit = $this->user->addHabit('Gym', new Frequency([1]), '2026-03-02'); // solo lunes

        $this->get("/habits/{$habit->id}")
            ->assertSee('/completions/2026-03-09', false)
            ->assertDontSee('/completions/2026-03-10', false);
    }
}
