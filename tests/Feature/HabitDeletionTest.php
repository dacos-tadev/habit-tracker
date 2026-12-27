<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitDeletionTest extends TestCase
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
        $this->habit->markDone('2026-03-10', '2026-03-10');
        $this->actingAs($this->user);
    }

    public function test_the_habit_page_asks_to_confirm_naming_the_habit_and_warning_about_the_history(): void
    {
        $this->get("/habits/{$this->habit->id}")->assertSeeInOrder([
            '<dialog', 'Delete “Read”?', 'Its history will be lost.', 'Delete habit', 'Cancel',
        ], false);
    }

    public function test_deleting_removes_the_habit_with_its_frequencies_and_completions_and_goes_to_today(): void
    {
        $other = $this->user->addHabit('Walk');

        $this->delete("/habits/{$this->habit->id}")->assertRedirect('/');

        $this->assertDatabaseMissing('habits', ['id' => $this->habit->id]);
        $this->assertDatabaseMissing('habit_frequencies', ['habit_id' => $this->habit->id]);
        $this->assertDatabaseEmpty('completions');
        $this->assertDatabaseHas('habits', ['id' => $other->id]);
    }

    public function test_the_habit_of_another_user_responds_404_and_stays(): void
    {
        $this->actingAs(User::factory()->create())->delete("/habits/{$this->habit->id}")->assertNotFound();

        $this->assertDatabaseCount('habits', 1);
        $this->assertDatabaseCount('completions', 1);
    }
}
