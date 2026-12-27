<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CompletionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Habit $habit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-03-10 12:00:00 UTC');
        $this->user = User::factory()->create(['timezone' => 'Europe/Madrid']);
        $this->habit = $this->user->addHabit('Read');
        $this->actingAs($this->user);
    }

    private function url(string $date = '2026-03-10'): string
    {
        return "/habits/{$this->habit->id}/completions/$date";
    }

    public function test_marking_today_is_kept_and_shows_on_today(): void
    {
        $this->putJson($this->url())->assertSuccessful();

        $this->get('/')->assertSee('aria-pressed="true"', false);
    }

    public function test_unmarking_today_removes_the_completion(): void
    {
        $this->putJson($this->url());

        $this->deleteJson($this->url())->assertSuccessful();

        $this->get('/')->assertSee('aria-pressed="false"', false);
    }

    public function test_repeating_a_request_does_not_change_the_result(): void
    {
        $this->putJson($this->url())->assertSuccessful();
        $this->putJson($this->url())->assertSuccessful();
        $this->assertDatabaseCount('completions', 1);

        $this->deleteJson($this->url())->assertSuccessful();
        $this->deleteJson($this->url())->assertSuccessful();
        $this->assertDatabaseEmpty('completions');
    }

    // A las 23:30 UTC del día 10, en Madrid ya es 11 y en Nueva York todavía es 10.
    #[TestWith(['Europe/Madrid', '2026-03-11', '2026-03-10'])]
    #[TestWith(['America/New_York', '2026-03-10', '2026-03-11'])]
    public function test_only_today_in_the_time_zone_of_the_account_is_accepted(string $zone, string $today, string $other): void
    {
        $this->user->update(['timezone' => $zone]);
        $this->travelTo('2026-03-10 23:30:00 UTC');

        $this->putJson($this->url($other))->assertUnprocessable()->assertJsonPath('message', 'This day can no longer be marked. Reload the page.');
        $this->assertDatabaseEmpty('completions');

        $this->putJson($this->url($today))->assertSuccessful();
    }

    public function test_marking_and_unmarking_answer_with_the_new_streaks(): void
    {
        $this->putJson($this->url())->assertExactJson(['current' => 1, 'best' => 1]);
        $this->travel(1)->days();
        $this->putJson($this->url('2026-03-11'))->assertExactJson(['current' => 2, 'best' => 2]);

        $this->deleteJson($this->url('2026-03-11'))->assertExactJson(['current' => 1, 'best' => 1]);
    }

    // Madrid cambia la hora el 29 de marzo (23 horas) y el 25 de octubre (25 horas).
    #[TestWith(['2026-03-28', '2026-03-28 22:30', '2026-03-29 21:30', '2026-03-30 21:30'])]
    #[TestWith(['2026-10-24', '2026-10-24 21:30', '2026-10-25 22:30', '2026-10-26 22:30'])]
    public function test_the_day_still_changes_at_local_midnight_when_the_clocks_change(string $first, string ...$lateEvenings): void
    {
        $this->travelTo("$first 12:00:00 UTC");
        $habit = $this->user->addHabit('Walk');

        foreach ($lateEvenings as $index => $utc) {
            $this->travelTo("$utc:00 UTC");
            $today = $this->user->today();
            $this->putJson("/habits/{$habit->id}/completions/$today")
                ->assertExactJson(['current' => $index + 1, 'best' => $index + 1]);
        }
    }

    public function test_an_old_completion_cannot_be_removed(): void
    {
        $this->putJson($this->url());
        $this->travel(1)->days();

        $this->deleteJson($this->url())->assertUnprocessable();

        $this->assertDatabaseCount('completions', 1);
    }

    #[TestWith(['PUT'])]
    #[TestWith(['DELETE'])]
    public function test_the_habit_of_another_user_responds_404_and_stays_as_it_was(string $method): void
    {
        $this->putJson($this->url());
        $this->actingAs(User::factory()->create());
        if ($method === 'PUT') {
            $this->habit->completions()->delete();
        }

        $this->json($method, $this->url())->assertNotFound();

        $this->assertDatabaseCount('completions', $method === 'PUT' ? 0 : 1);
    }

    public function test_a_habit_that_does_not_exist_responds_404(): void
    {
        $this->putJson('/habits/999999/completions/2026-03-10')->assertNotFound();
    }

    public function test_an_expired_session_responds_401(): void
    {
        auth()->logout();

        $this->putJson($this->url())->assertUnauthorized();

        $this->assertDatabaseEmpty('completions');
    }
}
