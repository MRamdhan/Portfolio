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
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (Throwable $error) {
            if (getenv('VERCEL')) {
                $cause = $error->getPrevious() ?? $error;
                error_log(sprintf('CMS %s %s:%d code=%s mysql=%s',
                    $cause::class, basename($cause->getFile()), $cause->getLine(), $cause->getCode(),
                    $cause->errorInfo[1] ?? '-'));
                return false;
            }
        });
    })->create();
