<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        /**
         * Mendaftarkan Alias Middleware.
         * Dengan mendaftarkannya di sini, Anda bisa menggunakan:
         * ->middleware('role:admin') atau ->middleware('role:siswa')
         * di dalam file routes/web.php.
         */
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleManager::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Tempat untuk kustomisasi penanganan error/exception
    })->create();