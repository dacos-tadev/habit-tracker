<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    /**
     * Las consultas de una página, con la sesión en la base como en la aplicación, para contar
     * también las suyas. Sin el sorteo que borra sesiones viejas: sumaría una consulta al azar.
     */
    protected function queriesFor(User $user, string $url): int
    {
        config(['session.driver' => 'database', 'session.lottery' => [0, 100]]);
        Auth::forgetGuards();
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        Auth::forgetGuards();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get($url)->assertOk();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }
}
