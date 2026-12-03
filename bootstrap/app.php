<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Catch any 403 Forbidden response across the entire application
        $exceptions->render(function (HttpException $e, \Illuminate\Http\Request $request) {
            $user = auth()->user();
            
            if ($e->getStatusCode() === 403 && $user && $user->trainee && $user->trainee->status === 'Pending') {
                return redirect()->route('pending-approval');
            }
        });
    })->create();