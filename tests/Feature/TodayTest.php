<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodayTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_is_sent_to_the_login_screen(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    // Sin no-store, «atrás» enseña una copia: rachas viejas, o los hábitos tras cerrar la sesión.
    public function test_the_browser_is_told_not_to_keep_a_copy(): void
    {
        $response = $this->actingAs(User::factory()->create())->get('/');

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_a_new_user_sees_an_empty_today(): void
    {
        $this->actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertSee('No habits yet');
    }

    public function test_the_page_says_which_day_it_shows_and_in_which_time_zone(): void
    {
        $this->travelTo('2026-03-10 23:30:00 UTC');

        $this->actingAs(User::factory()->create(['timezone' => 'America/New_York']))->get('/')
            ->assertSee('data-today="2026-03-10" data-timezone="America/New_York"', false);
    }
}
