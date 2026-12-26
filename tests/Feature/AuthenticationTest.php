<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return TestResponse<Response>
     */
    private function logIn(string $password = 'password', string $email = 'diego@example.com'): TestResponse
    {
        return $this->from('/login')->post('/login', ['email' => $email, 'password' => $password]);
    }

    private function user(): User
    {
        return User::factory()->create(['email' => 'diego@example.com']);
    }

    public function test_a_user_logs_in_with_email_and_password(): void
    {
        $user = $this->user();
        $this->get('/login')->assertOk();

        $this->logIn()->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_the_email_is_not_case_sensitive_at_login(): void
    {
        $user = $this->user();

        $this->logIn(email: 'Diego@Example.com');

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_is_explained(): void
    {
        $this->user();

        $this->followingRedirects()->from('/login')
            ->post('/login', ['email' => 'diego@example.com', 'password' => 'wrong'])
            ->assertSee('These credentials do not match our records.');

        $this->assertGuest();
    }

    public function test_the_sixth_attempt_within_a_minute_is_rejected_even_with_the_right_password(): void
    {
        $user = $this->user();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->logIn('wrong');
        }

        $this->logIn()->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->logIn();
        $this->assertAuthenticatedAs($user);
    }

    public function test_the_session_cookie_lasts_30_days_and_works_over_http(): void
    {
        $this->freezeSecond();

        $cookie = $this->get('/login')->getCookie(config('session.cookie'), decrypt: false);

        $this->assertInstanceOf(Cookie::class, $cookie);
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertFalse($cookie->isSecure());
        $this->assertSame('lax', $cookie->getSameSite());
        $this->assertSame(now()->addDays(30)->getTimestamp(), $cookie->getExpiresTime());
    }

    public function test_logging_out_ends_the_session(): void
    {
        $this->user();
        $this->logIn();

        $this->post('/logout')->assertRedirect('/');

        $this->assertGuest();
        $this->get('/')->assertRedirect('/login');
    }

    #[DataProvider('disabledRoutes')]
    public function test_features_that_are_not_offered_respond_404(string $method, string $uri): void
    {
        $this->actingAs($this->user())->call($method, $uri)->assertNotFound();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function disabledRoutes(): array
    {
        return [
            'two factor challenge' => ['GET', '/two-factor-challenge'],
            'enable two factor' => ['POST', '/user/two-factor-authentication'],
            'recovery codes' => ['GET', '/user/two-factor-recovery-codes'],
            'passkey login options' => ['GET', '/passkeys/login/options'],
            'passkey login' => ['POST', '/passkeys/login'],
            'register a passkey' => ['POST', '/user/passkeys'],
            'edit profile' => ['PUT', '/user/profile-information'],
            'confirm password screen' => ['GET', '/user/confirm-password'],
        ];
    }
}
