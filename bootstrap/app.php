<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $e, Request $request) {
            // Enlace caducado, manipulado o de otra cuenta.
            if ($e->getStatusCode() === 403 && $request->routeIs('verification.verify')) {
                return response()->view('auth.invalid-link', status: 403);
            }

            if ($e->getStatusCode() === 429 && $request->routeIs('verification.send')) {
                return back()->withErrors(['resend' => 'Too many emails. Wait a minute and try again.']);
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
