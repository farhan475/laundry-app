<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) { // <-- Perhatikan: ": void" bisa dihapus agar lebih rapi
    
        // ==========================================================
        // == TAMBAHKAN PENDAFTARAN ALIAS DI SINI ==
        // ==========================================================
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) { // <-- Perhatikan: ": void" bisa dihapus
        //
    })->create();