<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost:8000']);
    }

    private function register(string $registerUrl = '/register'): User
    {
        $this->post($registerUrl, [
            'email' => 'diego@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'timezone' => 'Europe/Madrid',
        ]);

        return User::sole();
    }

    /**
     * @return list<string> Enlace de verificación de cada correo enviado.
     */
    private function sentLinks(): array
    {
        $links = [];

        $transport = Mail::mailer()->getSymfonyTransport();
        $this->assertInstanceOf(ArrayTransport::class, $transport);

        foreach ($transport->messages() as $sent) {
            preg_match('~href="([^"]*/email/verify/[^"]*)"~', $sent->getOriginalMessage()->getHtmlBody(), $match);
            $links[] = html_entity_decode($match[1]);
        }

        return $links;
    }

    public function test_an_unverified_user_cannot_open_today(): void
    {
        $this->register();

        $this->get('/')->assertRedirect('/email/verify');
        $this->get('/email/verify')->assertOk()->assertSee('diego@example.com');
    }

    public function test_the_link_in_the_email_verifies_the_account_and_leads_to_today(): void
    {
        $user = $this->register();
        [$link] = $this->sentLinks();

        $this->get($link)->assertRedirect('/?verified=1');

        $this->assertTrue($user->refresh()->hasVerifiedEmail());
        $this->get('/')->assertOk()->assertSee('No habits yet');
    }

    public function test_the_link_uses_the_app_url_even_with_a_fake_host(): void
    {
        $this->register('http://evil.example/register');

        [$link] = $this->sentLinks();

        $this->assertStringStartsWith('http://localhost:8000/email/verify/', $link);
    }

    public function test_the_link_uses_the_app_url_even_if_a_route_was_already_generated(): void
    {
        url()->setRequest(Request::create('http://evil.example'));
        $this->assertStringStartsWith('http://evil.example', route('login'));

        User::factory()->unverified()->create()->sendEmailVerificationNotification();

        [$link] = $this->sentLinks();
        $this->assertStringStartsWith('http://localhost:8000/email/verify/', $link);
    }

    public function test_the_link_works_on_another_device_after_logging_in(): void
    {
        $user = $this->register('http://192.168.0.18:8000/register');
        [$link] = $this->sentLinks();
        $this->post('http://localhost:8000/logout');

        $this->get($link)->assertRedirect('/login');
        $this->post('/login', ['email' => 'diego@example.com', 'password' => 'correct-horse-battery'])
            ->assertRedirect($link);
        $this->get($link);

        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }

    public function test_a_tampered_link_is_rejected_with_an_explanation(): void
    {
        $user = $this->register();
        [$link] = $this->sentLinks();

        $this->get($link.'0')->assertForbidden()->assertSee('This link does not work');

        $this->assertFalse($user->refresh()->hasVerifiedEmail());
    }

    public function test_an_expired_link_is_rejected_with_an_explanation(): void
    {
        $user = $this->register();
        [$link] = $this->sentLinks();

        $this->travel(61)->minutes();
        $this->get($link)->assertForbidden()->assertSee('This link does not work');

        $this->assertFalse($user->refresh()->hasVerifiedEmail());
    }

    public function test_the_link_of_another_account_is_rejected_with_an_explanation(): void
    {
        $this->register();
        [$link] = $this->sentLinks();

        $this->actingAs(User::factory()->unverified()->create())
            ->get($link)->assertForbidden()->assertSee('This link does not work');
    }

    public function test_another_email_can_be_requested_up_to_a_limit(): void
    {
        $this->register();

        for ($request = 1; $request <= 6; $request++) {
            $this->from('/email/verify')->post('/email/verification-notification')->assertRedirect('/email/verify');
        }
        $this->assertCount(7, $this->sentLinks());

        $this->followingRedirects()->from('/email/verify')
            ->post('/email/verification-notification')
            ->assertSee('Too many emails');
        $this->assertCount(7, $this->sentLinks());
    }

    public function test_asking_for_emails_does_not_block_the_link(): void
    {
        $user = $this->register();
        for ($request = 1; $request <= 6; $request++) {
            $this->post('/email/verification-notification');
        }

        $this->get($this->sentLinks()[6])->assertRedirect('/?verified=1');

        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }
}
