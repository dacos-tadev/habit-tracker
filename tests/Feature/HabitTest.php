<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HabitTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_habit_is_created_with_only_a_name_and_shows_on_today_unmarked(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/habits', ['name' => 'Read'])->assertRedirect('/');

        $this->get('/')->assertOk()
            ->assertSee('Read')
            ->assertSee('aria-pressed="false"', false)
            ->assertDontSee('No habits yet');
    }

    public function test_a_new_habit_is_daily_from_the_local_day_of_the_account(): void
    {
        $this->travelTo('2026-03-10 23:30:00 UTC');
        $user = User::factory()->create(['timezone' => 'Europe/Madrid']);

        $this->actingAs($user)->post('/habits', ['name' => 'Read']);

        $this->assertDatabaseHas('habit_frequencies', [
            'habit_id' => $user->habits()->sole()->id,
            'effective_from' => '2026-03-11',
            'weekdays' => Frequency::DAILY,
        ]);
    }

    public function test_the_name_is_required_and_explained(): void
    {
        $this->actingAs(User::factory()->create())->followingRedirects()->from('/')
            ->post('/habits', ['name' => '   '])
            ->assertSee('The name field is required.');

        $this->assertDatabaseEmpty('habits');
    }

    public function test_the_name_admits_100_characters(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/habits', ['name' => str_repeat('ñ', 101)])->assertSessionHasErrors('name');
        $this->actingAs($user)->post('/habits', ['name' => str_repeat('ñ', 100)])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('habits', 1);
    }

    public function test_habits_appear_in_the_order_they_were_created(): void
    {
        $user = User::factory()->create();
        $user->addHabit('Zumba');
        $user->addHabit('Aikido');

        $this->actingAs($user)->get('/')->assertSeeInOrder(['Zumba', 'Aikido']);
    }

    public function test_the_habits_of_another_user_do_not_show(): void
    {
        User::factory()->create()->addHabit('Secret habit');

        $this->actingAs(User::factory()->create())->get('/')
            ->assertDontSee('Secret habit')
            ->assertSee('No habits yet');
    }

    public function test_today_uses_at_most_8_queries_no_matter_how_many_habits(): void
    {
        // Con la sesión en la base, como en la aplicación, para contar también sus consultas.
        config(['session.driver' => 'database']);
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $count = function (): int {
            Auth::forgetGuards();
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get('/')->assertOk();
            DB::disableQueryLog();

            return count(DB::getQueryLog());
        };

        $user->addHabit('Habit 1');
        $withOne = $count();
        for ($number = 2; $number <= 20; $number++) {
            $user->addHabit("Habit $number");
        }

        $this->assertSame($withOne, $count());
        $this->assertLessThanOrEqual(8, $withOne);
    }
}
