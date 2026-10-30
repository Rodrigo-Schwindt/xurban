<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
        ]);

        // Mercado Pago llama al webhook sin token CSRF (la autenticidad se verifica contra su API)
        $middleware->validateCsrfTokens(except: ['webhooks/mercadopago']);

        // Invitados en la zona privada → home con el modal de ingreso; el resto → login del admin
        $middleware->redirectGuestsTo(fn ($request) => $request->is('zona-privada*')
            ? route('cliente.login')
            : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
