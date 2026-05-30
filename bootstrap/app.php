<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (TokenMismatchException $e, $request) {
            // Untuk AJAX/Livewire request, langsung redirect ke login
            if ($request->ajax() || $request->header('X-Livewire') || $request->wantsJson()) {
                return redirect('/admin/login')->with('message', 'Sesi Anda telah berakhir. Silakan login kembali.');
            }

            // Untuk request biasa, tampilkan halaman 419 (tanpa layout Filament)
            return response()->view('errors.419', [], 419);
        });
    })->create();