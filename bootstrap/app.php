<?php

use App\Http\Middleware\RoleMiddleware;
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
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Opsional: arahkan user yang sudah login sesuai rolenya
        $middleware->redirectUsersTo(function (Request $request) {
            $role = $request->user()?->role;
            return match ($role) {
                'admin'  => '/admin/dashboard',
                'lawyer' => '/lawyer/dashboard',
                default  => '/client/dashboard',
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && ! $request->expectsJson()) {
                return redirect()->back()
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->withErrors(['session' => 'Your session expired. Please try again.']);
            }
        });
    })->create();