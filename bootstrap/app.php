<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })

    // In bootstrap/app.php

->withSchedule(function (Schedule $schedule) {
    // Add this line to run our command every minute
    $schedule->command('report:health')->everyMinute(); 
})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
