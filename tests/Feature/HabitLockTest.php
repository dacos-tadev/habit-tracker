<?php

namespace Tests\Feature;

use App\Domain\Frequency;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Dos marcas a la vez no se cuelan entre lo que se comprueba y lo que se guarda. Hace falta una
 * segunda conexión, y para que vea los datos no puede haber una transacción alrededor del test.
 */
class HabitLockTest extends TestCase
{
    use DatabaseTruncation;

    protected function tearDown(): void
    {
        DB::connection('other')->rollBack();
        // Los demás tests cuentan con la base vacía.
        User::query()->delete();

        parent::tearDown();
    }

    public function test_a_mark_waits_while_another_one_holds_the_habit(): void
    {
        config(['database.connections.other' => config('database.connections.mysql')]);
        $habit = User::factory()->create()->addHabit('Budget', Frequency::monthly(), '2026-01-01');
        DB::statement('set session innodb_lock_wait_timeout = 1');
        DB::connection('other')->beginTransaction();
        DB::connection('other')->table('habits')->where('id', $habit->id)->lockForUpdate()->get();

        // Espera al bloquear el hábito, antes de mirar si el mes ya está cumplido. La clave foránea
        // también haría esperar al insertar, pero entonces las dos ya habrían visto el mes libre.
        $this->expectException(QueryException::class);
        $this->expectExceptionMessageMatches('/Lock wait timeout.*for update/s');

        $habit->markDone('2026-03-05', '2026-03-05');
    }
}
