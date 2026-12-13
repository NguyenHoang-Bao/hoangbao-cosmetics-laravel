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
    ->withMiddleware(function (Middleware $middleware): void {
        // Tin cậy Reverse Proxy (Render, Railway, Cloudflare, Nginx) để sinh URL HTTPS chính xác
        $middleware->trustProxies(at: '*');

        // Đăng ký middleware phân quyền 3 role: ->middleware('role:staff')
        $middleware->alias([
            'role'        => \App\Http\Middleware\CheckRole::class,
            'shop.access' => \App\Http\Middleware\EnsureShopCustomerOrGuest::class,
        ]);

        // Chưa đăng nhập -> về trang đăng nhập; đã đăng nhập mà vào /login -> về trang theo role
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn ($request) => $request->user()?->homeRoute() ?? route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
