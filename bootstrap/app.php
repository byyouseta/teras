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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function ($response) {
            if ($response->getStatusCode() === 419) {
                return redirect('/login')->with('error', 'Session habis, silakan login kembali');
            }

            return $response;
        });
    })->create();

// ->withExceptions(function (Exceptions $exceptions) {

//     $exceptions->respond(function ($response) {

//         if ($response->getStatusCode() !== 419) {
//             return $response;
//         }

//         $request = request();

//         if ($request->is('livewire/*')) {
//             return $response;
//         }

//         if ($request->is('sipeneliti/tracking*')) {
//             return back()->with(
//                 'error',
//                 'Halaman telah kedaluwarsa.'
//             );
//         }

//         return redirect()
//             ->route('login')
//             ->with('error', 'Session habis.');

//     });

// })
// ->create();
