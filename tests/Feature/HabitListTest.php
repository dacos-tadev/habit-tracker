<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitListTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_every_habit_in_creation_order_with_a_link_also_those_not_due_today(): void
    {
        $this->travelTo('2026-03-10 12:00:00 UTC'); // martes
        $user = User::factory()->create();
        $monday = $user->addHabit('Zumba', new Frequency([1]));
        $daily = $user->addHabit('Aikido');

        $this->actingAs($user)->get('/habits')->assertOk()->assertSeeInOrder([
            "href=\"/habits/{$monday->id}\"", 'Zumba', "href=\"/habits/{$daily->id}\"", 'Aikido',
        ], false);
    }

    public function test_today_links_to_the_list_and_back(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/')->assertSee('href="/habits"', false);
        $this->get('/habits')->assertSee('href="/"', false)
            // Lo que la recarga si «atrás» la restaura.
            ->assertSee('src="/js/habits.js"', false);
    }

    public function test_without_habits_it_says_so(): void
    {
        $this->actingAs(User::factory()->create())->get('/habits')->assertOk()->assertSee('No habits yet');
    }

    public function test_the_habits_of_another_user_do_not_show(): void
    {
        User::factory()->create()->addHabit('Secret habit');

        $this->actingAs(User::factory()->create())->get('/habits')->assertDontSee('Secret habit');
    }

    public function test_it_uses_at_most_8_queries_no_matter_how_many_habits(): void
    {
        $user = User::factory()->create();

        $user->addHabit('Habit 1');
        $withOne = $this->queriesFor($user, '/habits');
        for ($number = 2; $number <= 20; $number++) {
            $user->addHabit("Habit $number");
        }

        $this->assertSame($withOne, $this->queriesFor($user, '/habits'));
        $this->assertLessThanOrEqual(8, $withOne);
    }

    public function test_a_guest_is_sent_to_the_login_screen(): void
    {
        $this->get('/habits')->assertRedirect('/login');
    }
}
