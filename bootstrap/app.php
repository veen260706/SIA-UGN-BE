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
        
        // ==========================================================
        // TAMBAHKAN BAGIAN INI (Bagian 1: Menghentikan Redirect API)
        // ==========================================================
        // Ini adalah solusi jangka panjang.
        // Ini memberitahu middleware 'authenticate' bahwa
        // untuk request apa pun ke 'api/*', JANGAN PERNAH
        // redirect ke halaman login 'web'.
        // Sebaliknya, kembalikan 'null' yang akan
        // memicu 'AuthenticationException'.
        
        $middleware->redirectGuestsTo(function (Illuminate\Http\Request $request) {
            if ($request->is('api/*')) {
                return null;
            }
            // Kamu bisa tambahkan rute web login di sini jika nanti perlu
            // return route('login'); 
        });
        // ==========================================================

    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        // ==========================================================
        // INI BAGIAN KAMU (Bagian 2: Merespons JSON)
        // ==========================================================
        // Ini menangkap 'AuthenticationException' dari Bagian 1
        // dan memformatnya sebagai respons JSON yang benar.
        
        $exceptions->render(function (Illuminate\Auth\AuthenticationException $e, Illuminate\Http\Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.'
                ], 401);
            }
        });
        // ==========================================================

    })->create();