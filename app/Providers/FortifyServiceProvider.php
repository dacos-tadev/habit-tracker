<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::loginView('auth.login');
        Fortify::registerView('auth.register');
        Fortify::verifyEmailView('auth.verify-email');
        VerifyEmail::createUrlUsing($this->verificationUrl(...));
        // Contadores aparte: con el de Fortify, pedir correos bloqueaba también la apertura del enlace.
        RateLimiter::for('verification', fn (Request $request) => Limit::perMinute(6)
            ->by($request->route()?->getName().'|'.$request->user()?->getAuthIdentifier()));
        // Fortify registra esta ruta siempre; ninguna pantalla la usa.
        Fortify::confirmPasswordView(fn () => abort(404));
    }

    /**
     * El enlace se firma con APP_URL y no con la cabecera Host de la petición (ADR 0009).
     */
    private function verificationUrl(User $user): string
    {
        // Sobre una copia: las páginas que se sirven al móvil conservan su propio origen.
        // setRequest, y no useOrigin: la copia comparte el generador de rutas del original hasta que se reinicia.
        $url = clone $this->app->make(UrlGenerator::class);
        $url->setRequest(Request::create(config('app.url')));

        return $url->temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ]);
    }
}
