<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        $middleware->redirectUsersTo(function () {
            $user = Auth::user();
            if ($user && in_array($user->role, ['pelanggan', 'user'], true)) {
                return route('pelanggan.dashboard');
            }
            return route('dashboard');
        });

        // Payment gateway webhook endpoint receives external/sandbox POST callbacks
        $middleware->validateCsrfTokens(except: [
            'payment-gateway/webhook',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
