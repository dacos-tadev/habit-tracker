<?php

namespace Tests\Feature;

use App\Models\Completion;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class DemoDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['demo.password' => 'demo-secret-1', 'demo.perf_password' => 'perf-secret-1']);
        $this->app['env'] = 'local';
    }

    public function test_it_creates_both_accounts_once_and_leaves_the_others_alone(): void
    {
        $this->travelTo('2026-12-27 12:00:00 UTC');
        $other = User::factory()->create();
        $other->addHabit('Mine');

        $this->artisan('db:seed')->assertSuccessful();
        $habits = Habit::count();
        $completions = Completion::count();
        $this->artisan('db:seed')->assertSuccessful();

        $this->assertSame([$habits, $completions], [Habit::count(), Completion::count()]);
        $this->assertSame(['Mine'], $other->habits()->pluck('name')->all());
        $this->assertDatabaseCount('users', 3);

        // La cuenta de medida: 20 hábitos con 3 años de historial, 5 de ellos mensuales, y 10
        // cambios de frecuencia cada uno.
        $perf = User::where('email', 'perf@example.com')->sole();
        $this->assertSame(20, $perf->habits()->count());
        foreach ($perf->habits as $habit) {
            $this->assertSame(11, $habit->frequencies()->count());
            $this->assertSame('2023-12-27', $habit->frequencies()->min('effective_from'));
        }
        $this->assertSame(5, $perf->habits->filter(fn (Habit $habit) => $habit->timeline()->latest()->isMonthly())->count());
        $this->assertGreaterThan(20 * 1096 * 0.6, Completion::whereIn('habit_id', $perf->habits()->pluck('id'))->count());

        // La de demostración: meses de historial, algo que enseñar y el día de hoy sin marcar, con
        // hábitos mensuales de una marca por mes como mucho.
        $demo = User::where('email', 'demo@example.com')->sole();
        $done = Completion::whereIn('habit_id', $demo->habits()->pluck('id'));
        $this->assertLessThan('2026-07-01', (clone $done)->min('date'));
        $this->assertSame('2026-12-26', (clone $done)->max('date'));
        $monthly = $demo->habits->filter(fn (Habit $habit) => $habit->timeline()->latest()->isMonthly());
        $this->assertCount(2, $monthly);
        foreach ($monthly as $habit) {
            $dates = $habit->completions()->pluck('date');
            $this->assertGreaterThan(2, $dates->count());
            $this->assertCount($dates->count(), $dates->map(fn (string $date) => substr($date, 0, 7))->unique());
        }

        // En local, Laravel exige el token CSRF a las peticiones de los tests.
        $this->app['env'] = 'testing';
        foreach (['demo@example.com' => 'demo-secret-1', 'perf@example.com' => 'perf-secret-1'] as $email => $password) {
            $this->post('/login', ['email' => $email, 'password' => $password]);
            $this->get('/')->assertOk()->assertSee('Streak');
            $this->post('/logout');
        }
    }

    public function test_it_refuses_to_run_outside_the_local_environment(): void
    {
        $this->app['env'] = 'testing';

        try {
            $this->artisan('db:seed')->run();
            $this->fail('El comando tenía que negarse.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('local', $e->getMessage());
        }

        $this->assertDatabaseEmpty('users');
    }

    #[TestWith(['demo.password', 'DEMO_PASSWORD'])]
    #[TestWith(['demo.perf_password', 'PERF_PASSWORD'])]
    public function test_it_asks_for_the_missing_password(string $key, string $variable): void
    {
        config([$key => null]);

        try {
            $this->artisan('db:seed')->run();
            $this->fail('El comando tenía que negarse.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString($variable, $e->getMessage());
        }

        $this->assertDatabaseEmpty('users');
    }
}
