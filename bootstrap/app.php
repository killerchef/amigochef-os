<?php

use App\Http\Middleware\EnsureBoss;
use App\Http\Middleware\EnsureInventoryContext;
use App\Http\Middleware\EnsureOwner;
use App\Http\Middleware\EnsureRule;
use App\Http\Middleware\EnsureTenant;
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
        $middleware->alias([
            'inventory.context' => EnsureInventoryContext::class,
            'tenant' => EnsureTenant::class,
            'boss' => EnsureBoss::class,
            'owner' => EnsureOwner::class,
            'rule' => EnsureRule::class,
        ]);

        $middleware->web(append: [
            EnsureTenant::class,
            EnsureInventoryContext::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
