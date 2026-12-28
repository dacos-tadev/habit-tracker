<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Los avisos de un formulario los da la página, en inglés, y no el navegador en su idioma.
 */
class FormMessagesTest extends TestCase
{
    use RefreshDatabase;

    private function assertThePageValidates(string $url): void
    {
        $content = (string) $this->get($url)->assertOk()->getContent();
        preg_match_all('/<form\b[^>]*>.*?<\/form>/s', $content, $forms);
        $withFields = array_filter($forms[0], fn (string $form) => preg_match('/<input[^>]*type="(text|email|password)"/s', $form) === 1);

        $this->assertNotEmpty($withFields, $url);
        foreach ($withFields as $form) {
            $this->assertMatchesRegularExpression('/^<form\b[^>]*\snovalidate/', $form, $url);
        }
    }

    public function test_no_form_with_fields_leaves_the_messages_to_the_browser(): void
    {
        $this->assertThePageValidates('/login');
        $this->assertThePageValidates('/register');

        $user = User::factory()->create();
        $habit = $user->addHabit('Read');
        $this->actingAs($user);
        $this->assertThePageValidates('/');
        $this->assertThePageValidates("/habits/{$habit->id}");
    }

    public function test_a_wrong_email_and_a_short_password_are_explained_on_the_page(): void
    {
        $this->from('/register')->followingRedirects()
            ->post('/register', ['email' => 'diego', 'password' => 'short', 'password_confirmation' => 'short', 'timezone' => 'Europe/Madrid'])
            ->assertSee('The email field must be a valid email address.')
            ->assertSee('The password field must be at least 8 characters.');
    }
}
