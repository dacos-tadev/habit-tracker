<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::loginView('auth.login');
        Fortify::registerView('auth.register');
        // Fortify registra esta ruta siempre; ninguna pantalla la usa.
        Fortify::confirmPasswordView(fn () => abort(404));
    }
}
