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
    ->withMiddleware(function (Middleware $middleware) {
        // Appended, not prepended, so it runs after the session and cookie
        // middleware it relies on. This covers the public site; the Filament
        // panel runs its own stack and gets its own copy in AdminPanelProvider.
        $middleware->appendToGroup('web', \App\Http\Middleware\MaintenanceMode::class);

        // Laravel's middleware priority hoists Authenticate above anything
        // unlisted, so on the Filament panel the login redirect would fire
        // before the gate and swallow the ?preview= unlock on /admin.
        $middleware->prependToPriorityList(
            before: \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            prepend: \App\Http\Middleware\MaintenanceMode::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
