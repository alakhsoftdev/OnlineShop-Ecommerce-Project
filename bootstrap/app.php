<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\AdminPage;
use App\Http\Middleware\User;
use App\Http\Middleware\UserPage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(callback:function (Middleware $middleware): void {
        $middleware->alias([
            "admin"=>Admin::class,
            "admin_page"=>AdminPage::class,
            "user_login"=>User::class,
            "user"=>UserPage::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->withProviders([
        App\Providers\CategoryServiceProvider::class,
        Darryldecode\Cart\CartServiceProvider::class
    ])
    ->create();
