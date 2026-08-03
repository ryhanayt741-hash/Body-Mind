<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckWalletBalance;
use App\Http\Middleware\PlayerMiddleware;
use App\Http\Middleware\CoachMiddleware;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Http\Request; // استدعاء مكتبة الطلبات

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'check.balance' => CheckWalletBalance::class,
            'player'        => PlayerMiddleware::class,
            'coach'         => CoachMiddleware::class,
            'admin'         => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // 🔥 إضافة لضمان ردود JSON في حال حدوث أخطاء فادحة (مثل 500 Server Error)
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }
            return $request->expectsJson();
        });

    })->create();
