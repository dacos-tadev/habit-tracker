<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class DatabaseIsolationTest extends TestCase
{
    protected function tearDown(): void
    {
        DB::prohibitDestructiveCommands(false);

        parent::tearDown();
    }

    public function test_tests_use_their_own_database_and_user(): void
    {
        $connection = DB::selectOne('select database() as db, current_user() as user');

        $this->assertSame('habit_tracker_test', $connection->db);
        $this->assertSame('habit_tracker_test@%', $connection->user);
    }

    public function test_the_test_user_cannot_read_the_real_database(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('command denied');

        DB::select('select * from habit_tracker.sessions');
    }

    // El usuario de los tests no tiene permisos en la base real: sin la protección, el comando
    // fallaría igual, pero sin decir «prohibited».
    #[TestWith(['db:wipe'])]
    #[TestWith(['migrate:fresh'])]
    public function test_destructive_commands_are_refused_outside_the_test_database(string $command): void
    {
        config(['database.connections.mysql.database' => 'habit_tracker']);
        (new AppServiceProvider($this->app))->boot();

        $this->artisan($command)
            ->expectsOutputToContain('prohibited')
            ->assertFailed();
    }
}
