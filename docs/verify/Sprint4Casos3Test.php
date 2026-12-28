<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Casos límite y de error del tercer VERIFY del sprint 4. No forman parte de la suite.
 * docker compose run --rm app php artisan test docs/verify/Sprint4Casos3Test.php
 */
class Sprint4Casos3Test extends TestCase
{
    use RefreshDatabase;

    private function actor(string $now): User
    {
        $this->travelTo($now);
        $user = User::factory()->create(['timezone' => 'Europe/Madrid']);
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

    /** @param array<string, mixed> $data */
    private function save(Habit $habit, array $data): void
    {
        $this->from('/')->put("/habits/{$habit->id}", ['habit_name' => $habit->name, ...$data])
            ->assertRedirect('/')->assertSessionHasNoErrors();
    }

    // Criterio 1: nombre de 100 caracteres (límite) y mensual ajeno que no se enseña (error).
    public function test_c1_name_of_100_and_foreign_monthly_habit(): void
    {
        User::factory()->create()->addHabit('Foreign rent', Frequency::monthly());
        $this->actor('2026-03-16 12:00:00 UTC');

        $this->get('/')->assertDontSee('This month')->assertDontSee('Foreign rent');
        $name = str_repeat('n', 100);
        $this->post('/habits', ['name' => $name, 'type' => 'monthly'])->assertSessionHasNoErrors();
        $this->get('/')->assertSeeInOrder(['This month', $name])->assertDontSee('Foreign rent');
    }

    // Criterio 2: la marca del último día no cumple el mes siguiente; desmarcar lo deja pendiente.
    public function test_c2_last_day_does_not_count_for_the_next_month(): void
    {
        $user = $this->actor('2026-04-30 12:00:00 UTC');
        $habit = $user->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        $this->putJson($this->url($habit, '2026-04-30'))->assertOk();

        $this->travelTo('2026-05-01 12:00:00 UTC');
        $this->assertStringContainsString('aria-pressed="false"', $this->today());
        $this->putJson($this->url($habit, '2026-05-01'))->assertOk();
        $this->deleteJson($this->url($habit, '2026-05-01'))->assertOk();
        $this->assertStringContainsString('aria-pressed="false"', $this->today());
        $this->assertSame(1, $habit->completions()->count());
    }

    // Criterio 4: marca del día 1. El 8 hace 7 días (se puede quitar); el 9, ocho (no).
    public function test_c4_mark_on_the_1st(): void
    {
        $user = $this->actor('2026-03-08 12:00:00 UTC');
        $habit = $user->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        $habit->completions()->create(['date' => '2026-03-01']);
        $this->assertStringNotContainsString('Done on', $this->today());

        $this->travelTo('2026-03-09 12:00:00 UTC');
        $page = $this->today();
        $this->assertStringContainsString('Done on 1 March', $page);
        $this->assertMatchesRegularExpression('/aria-pressed="true"[^>]*\sdisabled/', $page);
        $this->putJson($this->url($habit, '2026-03-09'))->assertStatus(422);
        $this->assertSame(1, $habit->completions()->count());
    }

    // Criterio 5: tres meses que cruzan el año, y dos con un hueco no suman tres.
    public function test_c5_across_the_year_and_with_a_gap(): void
    {
        $user = $this->actor('2027-02-28 12:00:00 UTC');
        $full = $user->addHabit('Full', Frequency::monthly(), '2026-10-01');
        foreach (['2026-11-30', '2026-12-01', '2027-01-31'] as $date) {
            $full->completions()->create(['date' => $date]);
        }
        $this->assertStreaks(3, 3);
        $full->delete();

        $gap = $user->addHabit('Gap', Frequency::monthly(), '2026-10-01');
        foreach (['2026-10-15', '2026-11-15', '2027-01-15'] as $date) {
            $gap->completions()->create(['date' => $date]);
        }
        $this->assertStreaks(1, 2);
    }

    // Criterio 6: hoy marcado y desmarcado antes de confirmar cuenta como sin marcar.
    public function test_c6_marked_and_unmarked_today_then_confirmed(): void
    {
        $user = $this->actor('2026-03-16 12:00:00 UTC');
        $habit = $user->addHabit('Read', from: '2026-03-01');
        $habit->completions()->create(['date' => '2026-03-15']);
        $this->putJson($this->url($habit, '2026-03-16'))->assertOk();
        $this->deleteJson($this->url($habit, '2026-03-16'))->assertOk();

        $this->save($habit, ['type' => 'monthly', 'confirm_type_change' => '1']);
        $this->assertStreaks(0, 0);
        $this->assertSame(1, $habit->completions()->count());
    }

    // Criterio 6: mensual ya cumplido este mes (no hoy) que pasa a semanal.
    public function test_c6_done_month_to_weekly(): void
    {
        $user = $this->actor('2026-03-16 12:00:00 UTC');
        $habit = $user->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        $habit->completions()->create(['date' => '2026-03-10']);
        $this->assertStreaks(1, 1);

        $this->save($habit, ['type' => 'weekly', 'days' => [1, 2, 3, 4, 5, 6, 7], 'confirm_type_change' => '1']);
        $this->assertStreaks(0, 0);
        $this->get("/habits/{$habit->id}?month=2026-03")->assertSee('data-date="2026-03-10" data-state="done"', false);
    }

    // Criterio 6: con hoy marcado, confirmar y deshacer el mismo día conserva la racha.
    public function test_c6_confirm_and_undo_with_today_marked(): void
    {
        $user = $this->actor('2026-03-16 12:00:00 UTC');
        $habit = $user->addHabit('Read', from: '2026-03-01');
        $habit->completions()->create(['date' => '2026-03-15']);
        $this->putJson($this->url($habit, '2026-03-16'))->assertOk();

        $this->save($habit, ['type' => 'monthly', 'confirm_type_change' => '1']);
        $this->save($habit, ['type' => 'weekly', 'days' => [1, 2, 3, 4, 5, 6, 7]]);
        $this->assertSame(1, $habit->frequencies()->count());
        $this->travelTo('2026-03-17 12:00:00 UTC');
        $this->assertStreaks(2, 2);
    }
}
