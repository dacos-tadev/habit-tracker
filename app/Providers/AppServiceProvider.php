<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // migrate:fresh, db:wipe y similares solo funcionan contra la base de los tests.
        DB::prohibitDestructiveCommands(
            config('database.connections.mysql.database') !== 'habit_tracker_test',
        );
    }
}
