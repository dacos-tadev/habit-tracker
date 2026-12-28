<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Casos límite y de error del sprint 4, escritos por VERIFY. No forman parte de la suite.
 * docker compose run --rm app php artisan test docs/verify/Sprint4CasosTest.php
 */
class Sprint4CasosTest extends TestCase
{
    use RefreshDatabase;

    private function actor(string $now, string $timezone = 'Europe/Madrid'): User
    {
        $this->travelTo($now);
        $user = User::factory()->create(['timezone' => $timezone]);
        $this->actingAs($user);

        return $user;
    }

    private function url(Habit $habit, string $date): string
    {
        return "/habits/{$habit->id}/completions/$date";
    }

    private function today(): string
    {
        return (string) $this->get('/')->assertOk()->getContent();
    }

    private function assertStreaks(int $current, int $best): void
    {
        $this->assertMatchesRegularExpression(
            "/<span data-current>$current<\/span>\s*· Best <span data-best>$best<\/span>/",
            $this->today(),
        );
    }

    // Criterio 1, límite: solo hay un mensual, nada toca hoy.
    public function test_c1_only_a_monthly_habit(): void
    {
        $this->actor('2026-03-16 12:00:00 UTC');
        $this->post('/habits', ['name' => 'Haircut', 'type' => 'monthly'])->assertSessionHasNoErrors();

        $this->get('/')->assertSeeInOrder(['Nothing due today.', 'This month', 'Haircut']);
    }

    // Criterio 1, error: nombre vacío, de 101 caracteres o tipo inventado.
    public function test_c1_bad_data_creates_nothing(): void
    {
        $this->actor('2026-03-16 12:00:00 UTC');

        $this->post('/habits', ['name' => '', 'type' => 'monthly'])->assertSessionHasErrors('name');
        $this->post('/habits', ['name' => str_repeat('a', 101), 'type' => 'monthly'])->assertSessionHasErrors('name');
        $this->post('/habits', ['name' => 'X', 'type' => 'yearly'])->assertSessionHasErrors('type');
        $this->assertDatabaseCount('habits', 0);
    }

    // Criterio 2, límite: febrero bisiesto y cambio de año.
    public function test_c2_leap_february_and_new_year(): void
    {
        foreach ([['2028-02-10', '2028-02-29', '2028-03-01'], ['2026-12-01', '2026-12-31', '2027-01-01']] as [$marked, $last, $next]) {
            $user = $this->actor("$marked 12:00:00 UTC");
            $habit = $user->addHabit('Budget', Frequency::monthly());
            $this->putJson($this->url($habit, $marked))->assertOk();

            $this->travelTo("$last 12:00:00 UTC");
            $this->assertStringContainsString('aria-pressed="true"', $this->today());

            $this->travelTo("$next 12:00:00 UTC");
            $this->assertStringContainsString('aria-pressed="false"', $this->today());
        }
    }

    // Criterio 2, límite: el día 1 es el de la zona de la cuenta, no el de UTC.
    public function test_c2_the_1st_follows_the_time_zone_of_the_account(): void
    {
        $user = $this->actor('2026-03-20 00:00:00 UTC', 'Pacific/Auckland');
        $habit = $user->addHabit('Budget', Frequency::monthly());
        $this->putJson($this->url($habit, '2026-03-20'))->assertOk();

        // En Auckland ya es 1 de abril.
        $this->travelTo('2026-03-31 13:00:00 UTC');
        $this->assertStringContainsString('aria-pressed="false"', $this->today());
    }

    // Criterio 2, error: no se puede marcar por adelantado el mes siguiente.
    public function test_c2_next_month_cannot_be_marked(): void
    {
        $user = $this->actor('2026-03-31 12:00:00 UTC');
        $habit = $user->addHabit('Budget', Frequency::monthly());

        $this->putJson($this->url($habit, '2026-04-01'))->assertStatus(422);
        $this->assertDatabaseCount('completions', 0);
    }

    // Criterio 4, límite y error: 7 días se puede desmarcar a mano; 8, no.
    public function test_c4_unmarking_by_hand_at_7_and_8_days(): void
    {
        $user = $this->actor('2026-03-16 12:00:00 UTC');
        $old = $user->addHabit('Old', Frequency::monthly(), '2026-01-01');
        $old->completions()->create(['date' => '2026-03-08']);
        $edge = $user->addHabit('Edge', Frequency::monthly(), '2026-01-01');
        $edge->completions()->create(['date' => '2026-03-09']);

        $this->deleteJson($this->url($old, '2026-03-08'))->assertStatus(422);
        $this->deleteJson($this->url($edge, '2026-03-09'))->assertOk();
        $this->assertSame(1, $old->completions()->count());
        $this->assertSame(0, $edge->completions()->count());
    }

    // Criterio 5: tres meses, mes en curso, cuarto mes, mes perdido.
    public function test_c5_three_months_through_today(): void
    {
        $user = $this->actor('2026-04-15 12:00:00 UTC');
        $habit = $user->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        foreach (['2026-01-31', '2026-02-28', '2026-03-01'] as $date) {
            $habit->completions()->create(['date' => $date]);
        }

        $this->assertStreaks(3, 3);
        $this->travelTo('2026-04-30 12:00:00 UTC');
        $this->assertStreaks(3, 3);
        $this->travelTo('2026-05-01 12:00:00 UTC');
        $this->assertStreaks(0, 3);
        $this->putJson($this->url($habit, '2026-05-01'))->assertExactJson(['current' => 1, 'best' => 3]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function save(Habit $habit, array $data): void
    {
        $this->from('/')->put("/habits/{$habit->id}", ['habit_name' => $habit->name, ...$data])
            ->assertRedirect('/')->assertSessionHasNoErrors();
    }

    // Criterio 6: de mensual a semanal, con racha 3, confirmado y sin marcar hoy.
    public function test_c6_monthly_to_weekly_resets_and_keeps_marks(): void
    {
        $user = $this->actor('2026-04-15 12:00:00 UTC');
        $habit = $user->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        foreach (['2026-01-31', '2026-02-28', '2026-03-01'] as $date) {
            $habit->completions()->create(['date' => $date]);
        }
        $this->assertStreaks(3, 3);

        $weekly = ['type' => 'weekly', 'days' => [1, 3]];
        $this->save($habit, $weekly);
        $this->get('/')->assertSee('Change to weekly?');
        $this->assertStreaks(3, 3);

        $this->save($habit, [...$weekly, 'confirm_type_change' => '1']);
        $this->assertStreaks(0, 0);
        $this->assertSame(3, $habit->completions()->count());
        foreach (['2026-01' => '2026-01-31', '2026-02' => '2026-02-28', '2026-03' => '2026-03-01'] as $month => $date) {
            $this->get("/habits/{$habit->id}?month=$month")->assertSee("data-date=\"$date\" data-state=\"done\"", false);
        }
    }

    // Criterio 6, límite: con marcas de este mes anteriores a hoy, el mensual nace sin cumplir.
    public function test_c6_weekly_to_monthly_on_a_day_off(): void
    {
        // El 17 de marzo de 2026 es martes: un hábito de lunes y miércoles no toca.
        $user = $this->actor('2026-03-17 12:00:00 UTC');
        $habit = $user->addHabit('Gym', new Frequency([1, 3]), '2026-03-01');
        foreach (['2026-03-11', '2026-03-16'] as $date) {
            $habit->completions()->create(['date' => $date]);
        }

        $this->save($habit, ['type' => 'monthly', 'confirm_type_change' => '1']);
        $this->assertStreaks(0, 0);
        $this->assertStringContainsString('aria-pressed="false"', $this->today());
        $this->assertSame(2, $habit->completions()->count());
        $this->get("/habits/{$habit->id}")->assertSee('data-date="2026-03-16" data-state="done"', false);
    }

    // Criterio 6, error: una confirmación falsa no guarda; un hábito ajeno da 404.
    public function test_c6_bad_confirmation_and_foreign_habit(): void
    {
        $user = $this->actor('2026-03-16 12:00:00 UTC');
        $habit = $user->addHabit('Read', from: '2026-03-01');

        $this->save($habit, ['type' => 'monthly', 'confirm_type_change' => '0']);
        $this->assertSame(1, $habit->frequencies()->count());
        $this->assertNotNull($habit->frequencies()->sole()->weekdays);

        $this->actingAs(User::factory()->create());
        $this->put("/habits/{$habit->id}", ['habit_name' => 'X', 'type' => 'monthly', 'confirm_type_change' => '1'])
            ->assertNotFound();
        $this->assertSame(1, $habit->frequencies()->count());
    }

    // Línea perf: consultas con marcas en los 20 hábitos, 5 mensuales y 10 cambios cada uno.
    public function test_perf_queries_with_history(): void
    {
        $user = $this->actor('2026-03-16 12:00:00 UTC');
        for ($number = 1; $number <= 20; $number++) {
            $monthly = $number > 15;
            $base = $monthly ? Frequency::monthly() : new Frequency(Frequency::EVERY_DAY);
            $habit = $user->addHabit("Habit $number", $base, '2023-03-01');
            for ($change = 1; $change <= 10; $change++) {
                $other = new Frequency($monthly ? Frequency::EVERY_DAY : [1, 2, 3, 4, 5]);
                $habit->frequencies()->create([
                    'effective_from' => gmdate('Y-m-d', strtotime("2023-03-01 UTC +$change months")),
                    'weekdays' => ($change % 2 === 1 ? $other : $base)->bits(),
                ]);
            }
            foreach (['2026-01-05', '2026-02-05', '2026-03-05', '2026-03-16'] as $date) {
                $habit->completions()->create(['date' => $date]);
            }
        }

        $this->assertStringContainsString('This month', $this->today());
        $queries = $this->queriesFor($user, '/');
        fwrite(STDERR, "\nconsultas de Today: $queries\n");
        $this->assertLessThanOrEqual(8, $queries);
    }
}
