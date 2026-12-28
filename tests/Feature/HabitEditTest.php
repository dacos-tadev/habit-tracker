<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\Habit;
use App\Models\HabitFrequency;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class HabitEditTest extends TestCase
{
    use RefreshDatabase;

    private const MONDAY = 1;

    private const WEDNESDAY = 3;

    private const FRIDAY = 5;

    private User $user;

    /** Un hábito de lunes y miércoles desde el lunes 2, cumplido sus cuatro días. Hoy es lunes 16. */
    private Habit $habit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-03-16 12:00:00 UTC');
        $this->user = User::factory()->create(['timezone' => 'Europe/Madrid']);
        $this->habit = $this->user->addHabit('Read', new Frequency([self::MONDAY, self::WEDNESDAY]), '2026-03-02');
        foreach (['2026-03-02', '2026-03-04', '2026-03-09', '2026-03-11'] as $date) {
            $this->habit->completions()->create(['date' => $date]);
        }
        $this->actingAs($this->user);
    }

    /**
     * @param  list<int>  $days
     */
    private function save(array $days, string $name = 'Read'): void
    {
        $this->from('/')->put("/habits/{$this->habit->id}", ['habit_name' => $name, 'days' => $days])
            ->assertRedirect('/')
            ->assertSessionHasNoErrors();
    }

    /**
     * @return array<string, int> Desde qué día vale cada frecuencia.
     */
    private function history(): array
    {
        /** @var array<string, int> $rows */
        $rows = $this->habit->frequencies()->orderBy('effective_from')->pluck('weekdays', 'effective_from')->all();

        return $rows;
    }

    /**
     * @param  list<int>  $days
     */
    private function bits(array $days): int
    {
        return (new Frequency($days))->bits();
    }

    public function test_the_name_and_the_days_are_saved(): void
    {
        $this->save([self::FRIDAY], 'Read more');

        $this->assertSame('Read more', $this->habit->refresh()->name);
        // Hoy es lunes y ya no toca.
        $this->get('/')->assertDontSee('Read more')->assertSee('Nothing due today');
    }

    public function test_without_marking_today_the_change_starts_today(): void
    {
        $this->save([self::FRIDAY]);

        $this->assertSame([
            '2026-03-02' => $this->bits([self::MONDAY, self::WEDNESDAY]),
            '2026-03-16' => $this->bits([self::FRIDAY]),
        ], $this->history());
    }

    public function test_with_today_marked_the_change_starts_tomorrow_and_the_mark_stays(): void
    {
        $this->putJson("/habits/{$this->habit->id}/completions/2026-03-16");

        $this->save([self::FRIDAY]);

        $this->assertArrayHasKey('2026-03-17', $this->history());
        $this->assertDatabaseHas('completions', ['habit_id' => $this->habit->id, 'date' => '2026-03-16']);
        $this->get('/')->assertSee('aria-pressed="true"', false);
    }

    public function test_adding_a_day_does_not_count_the_past_ones_as_missed(): void
    {
        $this->save([self::MONDAY, self::WEDNESDAY, self::FRIDAY]);

        $this->get('/')->assertSeeInOrder(['Streak', '>4<', 'Best', '>4<'], false);
    }

    public function test_undoing_a_change_the_same_day_leaves_the_history_as_it_was(): void
    {
        $before = $this->history();

        $this->save([self::FRIDAY]);
        $this->save([self::MONDAY, self::WEDNESDAY]);

        $this->assertSame($before, $this->history());
        $this->get('/')->assertSeeInOrder(['Streak', '>4<', 'Best', '>4<'], false);
    }

    public function test_after_changing_with_today_marked_and_unmarking_only_the_last_change_counts(): void
    {
        $url = "/habits/{$this->habit->id}/completions/2026-03-16";
        $this->putJson($url);
        $this->save([self::FRIDAY]);
        $this->deleteJson($url);

        $this->save([self::MONDAY]);

        $this->assertSame([
            '2026-03-02' => $this->bits([self::MONDAY, self::WEDNESDAY]),
            '2026-03-16' => $this->bits([self::MONDAY]),
        ], $this->history());
    }

    public function test_changing_only_the_name_leaves_a_change_scheduled_for_tomorrow(): void
    {
        $url = "/habits/{$this->habit->id}/completions/2026-03-16";
        $this->putJson($url);
        $this->save([self::FRIDAY]);
        $this->deleteJson($url);
        $before = $this->history();

        // El formulario reenvía los días que enseña: los de mañana.
        $this->save([self::FRIDAY], 'Read more');

        $this->assertSame($before, $this->history());
        $this->get('/')->assertSee('Read more');
    }

    public function test_a_habit_created_today_still_starts_today_after_a_change(): void
    {
        $habit = $this->user->addHabit('New');

        $this->put("/habits/{$habit->id}", ['habit_name' => 'New', 'days' => [self::FRIDAY]]);

        $this->assertSame(['2026-03-16'], $habit->frequencies()->pluck('effective_from')->all());
    }

    public function test_the_form_shows_the_last_saved_days_even_if_they_start_tomorrow(): void
    {
        $this->putJson("/habits/{$this->habit->id}/completions/2026-03-16");
        $this->save([self::FRIDAY]);

        // Today no repite el formulario: la tarjeta lleva los datos con los que se rellena.
        $this->travel(4)->days(); // viernes
        $this->get('/')->assertSee('data-name="Read"', false)->assertSee('data-frequency="5"', false);
        $this->get("/habits/{$this->habit->id}")
            ->assertSee('value="Read"', false)
            ->assertSee('value="5" checked', false)
            ->assertDontSee('value="1" checked', false);
    }

    public function test_today_has_the_edit_form_only_once(): void
    {
        $this->user->addHabit('Walk');
        $this->user->addHabit('Swim');

        $content = (string) $this->get('/')->getContent();

        $this->assertSame(1, substr_count($content, 'data-busy="Saving…"'));
        $this->assertSame(1, preg_match('/<template id="edit-form">.*data-busy="Saving…".*<\/template>/s', $content));
    }

    public function test_a_name_sent_as_a_list_does_not_break_the_next_page(): void
    {
        $url = "/habits/{$this->habit->id}";

        $this->from($url)->followingRedirects()->put($url, ['habit_name' => ['x'], 'days' => [1]])
            ->assertOk()
            ->assertSee('value="Read"', false);
        $this->from('/')->followingRedirects()->post('/habits', ['name' => ['x']])->assertOk();
    }

    /**
     * Guarda desde una pantalla que se cargó con los días $loaded.
     *
     * @param  list<int>  $days
     */
    private function saveFromScreen(string $loaded, array $days, string $name): void
    {
        $this->from('/')->put("/habits/{$this->habit->id}", ['habit_name' => $name, 'days' => $days, 'loaded' => $loaded])
            ->assertSessionHasNoErrors();
    }

    public function test_changing_only_the_name_from_an_old_screen_keeps_the_new_days(): void
    {
        $this->get('/')->assertSee('data-frequency="1,3"', false);
        $this->save([self::FRIDAY]); // desde el otro dispositivo
        $before = $this->history();

        $this->saveFromScreen('1,3', [self::MONDAY, self::WEDNESDAY], 'Read more');

        $this->assertSame($before, $this->history());
        $this->assertSame('Read more', $this->habit->refresh()->name);
    }

    public function test_days_changed_on_an_old_screen_are_saved(): void
    {
        $this->save([self::FRIDAY]);

        $this->saveFromScreen('1,3', [self::MONDAY], 'Read');

        $this->assertSame($this->bits([self::MONDAY]), $this->history()['2026-03-16']);
    }

    public function test_after_a_rejected_save_the_form_still_knows_the_days_it_was_loaded_with(): void
    {
        $this->save([self::FRIDAY]);

        // En la pantalla del hábito: hoy ya no toca y Today no tiene su tarjeta.
        $this->from("/habits/{$this->habit->id}")->followingRedirects()
            ->put("/habits/{$this->habit->id}", ['habit_name' => ' ', 'days' => [1, 3], 'loaded' => '1,3'])
            ->assertSee('name="loaded" value="1,3"', false);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    #[TestWith([['habit_name' => 'Read'], 'Choose at least one day.'])]
    #[TestWith([['habit_name' => 'Read', 'days' => [8]], 'between 1 and 7'])]
    #[TestWith([['habit_name' => '   ', 'days' => [1]], 'The name field is required.'])]
    public function test_a_wrong_edit_is_explained_on_its_card_and_changes_nothing(array $data, string $message): void
    {
        $this->user->addHabit('Other');
        $before = $this->history();

        $this->from('/')->followingRedirects()->put("/habits/{$this->habit->id}", $data)
            ->assertSee($message)
            ->assertSee('aria-expanded="true"', false)
            // El diálogo de crear no se abre por un error de una tarjeta.
            ->assertDontSee('data-autoopen', false);

        $this->assertSame($before, $this->history());
        $this->assertSame('Read', $this->habit->refresh()->name);
    }

    public function test_if_the_days_cannot_be_saved_the_name_does_not_change_either(): void
    {
        HabitFrequency::creating(fn () => throw new RuntimeException('disk full'));

        $this->put("/habits/{$this->habit->id}", ['habit_name' => 'Half saved', 'days' => [self::FRIDAY]])->assertServerError();

        $this->assertSame('Read', $this->habit->refresh()->name);
        $this->assertCount(1, $this->history());
    }

    public function test_the_error_about_the_days_takes_the_focus(): void
    {
        foreach (['/', "/habits/{$this->habit->id}"] as $url) {
            $content = (string) $this->from($url)->followingRedirects()
                ->put("/habits/{$this->habit->id}", ['habit_name' => 'Read'])->getContent();

            $this->assertMatchesRegularExpression('/name="days\[\]" value="1"[^>]*autofocus/', $content);
            // Fuera de los diálogos cerrados, que no reciben el foco al cargar.
            $this->assertSame(1, substr_count((string) preg_replace('/<dialog.*?<\/dialog>/s', '', $content), ' autofocus'), $url);
        }
    }

    public function test_the_name_admits_100_characters(): void
    {
        $this->put("/habits/{$this->habit->id}", ['habit_name' => str_repeat('ñ', 101), 'days' => [1]])
            ->assertSessionHasErrorsIn("habit{$this->habit->id}", ['habit_name']);
    }

    public function test_the_database_does_not_admit_a_week_without_days(): void
    {
        $this->expectException(QueryException::class);

        $this->habit->frequencies()->create(['effective_from' => '2026-04-01', 'weekdays' => 0]);
    }

    public function test_the_habit_of_another_user_responds_404_and_stays_as_it_was(): void
    {
        $this->actingAs(User::factory()->create())
            ->put("/habits/{$this->habit->id}", ['habit_name' => 'Mine', 'days' => [1]])
            ->assertNotFound();

        $this->assertSame('Read', $this->habit->refresh()->name);
    }

    /**
     * @param  list<int>  $days
     */
    #[TestWith([[1, 3]])] // solo el nombre
    #[TestWith([[5]])]
    public function test_saving_a_habit_that_has_just_been_deleted_responds_404(array $days): void
    {
        // Otra petición lo borra justo después de que esta lo encuentre.
        Habit::retrieved(fn (Habit $habit) => DB::table('habits')->delete());

        $this->put("/habits/{$this->habit->id}", ['habit_name' => 'Gone', 'days' => $days])->assertNotFound();

        $this->assertDatabaseEmpty('habit_frequencies');
    }

    public function test_a_guest_is_sent_to_the_login_screen(): void
    {
        auth()->logout();

        $this->get("/habits/{$this->habit->id}")->assertRedirect('/login');
    }

    public function test_the_card_can_be_expanded_and_links_to_the_history(): void
    {
        $this->get('/')
            ->assertSee("aria-expanded=\"false\" aria-controls=\"edit-{$this->habit->id}\"", false)
            ->assertSee("href=\"/habits/{$this->habit->id}\"", false);
    }
}
