<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class TypeChangeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    /** Diario desde el 1 de marzo, cumplido del 12 al 15. Hoy es 16, sin marcar. */
    private Habit $habit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-03-16 12:00:00 UTC');
        $this->user = User::factory()->create(['timezone' => 'Europe/Madrid']);
        $this->habit = $this->user->addHabit('Read', from: '2026-03-01');
        foreach (['2026-03-12', '2026-03-13', '2026-03-14', '2026-03-15'] as $date) {
            $this->habit->completions()->create(['date' => $date]);
        }
        $this->actingAs($this->user);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return TestResponse<Response>
     */
    private function save(array $data): TestResponse
    {
        return $this->from('/')->put("/habits/{$this->habit->id}", ['habit_name' => 'Read', 'days' => [1, 2, 3, 4, 5, 6, 7], ...$data])
            ->assertRedirect('/')
            ->assertSessionHasNoErrors();
    }

    private function toMonthly(): void
    {
        $this->save(['type' => 'monthly', 'confirm_type_change' => '1']);
    }

    private function assertStreaks(int $current, int $best): void
    {
        $this->get('/')->assertSeeInOrder(['Streak', ">$current<", 'Best', ">$best<"], false);
    }

    // La petición a mano, sin pasar por el aviso.
    public function test_without_confirming_nothing_changes_and_the_warning_appears(): void
    {
        $this->save(['habit_name' => 'Read more', 'type' => 'monthly']);

        $this->assertSame('Read', $this->habit->refresh()->name);
        $this->assertCount(1, $this->habit->frequencies);
        $this->get('/')
            ->assertSee('data-autoopen', false)
            ->assertSee('Change to monthly?')
            ->assertSee('The current and best streak go back to 0. The history is kept.')
            ->assertSee('name="habit_name" value="Read more"', false)
            ->assertSee('name="confirm_type_change" value="1"', false);
        // Al recargar, o tras cancelar, ya no está y la tarjeta enseña lo guardado.
        $this->get('/')->assertDontSee('Change to monthly?');
        $this->assertStreaks(4, 4);
    }

    public function test_the_habit_page_shows_the_warning_too(): void
    {
        $url = "/habits/{$this->habit->id}";

        $this->from($url)->followingRedirects()->put($url, ['habit_name' => 'Read', 'type' => 'monthly'])
            ->assertSee('data-autoopen', false)
            ->assertSee('Change to monthly?');
    }

    public function test_once_confirmed_both_streaks_are_0_and_the_marks_stay_in_the_calendar(): void
    {
        $this->toMonthly();

        $this->assertStreaks(0, 0);
        $this->get("/habits/{$this->habit->id}")->assertSee('data-date="2026-03-15" data-state="done"', false);
        // Las marcas de antes no cumplen el mes.
        $this->get('/')->assertSee('aria-pressed="false"', false);
        $this->putJson("/habits/{$this->habit->id}/completions/2026-03-16")->assertExactJson(['current' => 1, 'best' => 1]);
    }

    public function test_with_today_marked_it_starts_tomorrow_and_the_streak_stays_until_then(): void
    {
        $this->putJson("/habits/{$this->habit->id}/completions/2026-03-16");

        $this->save(['type' => 'monthly']);
        $this->get('/')->assertSee('From tomorrow, the current and best streak go back to 0.');
        $this->toMonthly();

        $this->assertSame(['2026-03-01', '2026-03-17'], $this->habit->frequencies()->orderBy('effective_from')->pluck('effective_from')->all());
        $this->assertStreaks(5, 5);

        $this->travelTo('2026-03-17 12:00:00 UTC');
        $this->assertStreaks(0, 0);
    }

    public function test_changing_and_undoing_it_the_same_day_keeps_the_streak_without_a_second_warning(): void
    {
        $this->toMonthly();

        $this->save(['type' => 'weekly']);

        $this->assertCount(1, $this->habit->frequencies()->get());
        $this->assertStreaks(4, 4);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    #[TestWith([['type' => 'weekly', 'days' => [1]]])]
    #[TestWith([['type' => 'weekly', 'days' => [1, 2, 3, 4, 5, 6, 7]]])]
    public function test_from_monthly_to_weekly_is_confirmed_too(array $data): void
    {
        $this->toMonthly();
        $this->travelTo('2026-03-20 12:00:00 UTC');

        $this->save($data);

        $this->assertNull($this->habit->frequencies()->orderByDesc('effective_from')->first()?->weekdays);
        $this->get('/')->assertSee('Change to weekly?');
    }

    public function test_a_list_sent_by_hand_does_not_break_the_page_with_the_warning(): void
    {
        $url = "/habits/{$this->habit->id}";

        $this->from('/')->followingRedirects()->put($url, ['habit_name' => 'Read', 'type' => 'monthly', 'loaded' => ['x']])
            ->assertOk();

        $this->assertCount(1, $this->habit->frequencies()->get());
    }
}
