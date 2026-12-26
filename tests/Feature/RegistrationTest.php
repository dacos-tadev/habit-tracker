<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function form(array $overrides = []): array
    {
        return [
            'email' => 'diego@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'timezone' => 'Europe/Madrid',
            ...$overrides,
        ];
    }

    public function test_a_visitor_registers_and_lands_on_today(): void
    {
        // forms.js busca data-timezone para rellenar el campo (tests/js/forms.test.js).
        $this->get('/register')->assertOk()
            ->assertSee('name="timezone" data-timezone', false)
            ->assertSee('src="/js/forms.js"', false);

        $this->post('/register', $this->form())->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertSame('Europe/Madrid', User::sole()->timezone);
    }

    public function test_old_time_zone_names_are_accepted(): void
    {
        $this->post('/register', $this->form(['timezone' => 'Asia/Calcutta']));

        $this->assertSame('Asia/Calcutta', User::sole()->timezone);
    }

    #[DataProvider('invalidTimeZones')]
    public function test_a_missing_or_invalid_time_zone_is_rejected_with_a_message(string $timezone): void
    {
        $this->followingRedirects()->from('/register')
            ->post('/register', $this->form(['timezone' => $timezone]))
            ->assertSee('We could not detect your time zone');

        $this->assertDatabaseEmpty('users');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidTimeZones(): array
    {
        return ['missing' => [''], 'unknown' => ['Mars/Olympus']];
    }

    public function test_the_email_is_stored_in_lowercase_and_cannot_be_reused(): void
    {
        $this->post('/register', $this->form(['email' => 'Diego@Example.COM']));
        $this->assertSame('diego@example.com', User::sole()->email);
        $this->post('/logout');

        $this->post('/register', $this->form())->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_emails_that_differ_only_in_an_accent_are_different_accounts(): void
    {
        $this->post('/register', $this->form(['email' => 'jose@example.com']));
        $this->post('/logout');

        $this->post('/register', $this->form(['email' => 'josé@example.com']))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('users', 2);
    }
}
