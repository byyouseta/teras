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
        //
    })
    // ->withExceptions(function (Exceptions $exceptions): void {
    //     $exceptions->render(function (TokenMismatchException $e, $request) {
    //         return redirect('/login')->with('message', 'Session habis, silakan login kembali');
    //     });
    // })->create();
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function ($response) {
            if ($response->getStatusCode() === 419) {
                return redirect('/login')->with('error', 'Session habis, silakan login kembali');
            }

            return $response;
        });
    })->create();
