<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withBroadcasting(       
        __DIR__ . '/../routes/channels.php'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'shopify.hmac' => \App\Http\Middleware\VerifyShopifyHmac::class,
            'verify.shopify.webhook' => \App\Http\Middleware\VerifyWebhookHmac::class,
            'attach.shop' => \App\Http\Middleware\AttachShop::class,
            'identify.webhook.shop' => \App\Http\Middleware\IdentifyShopFromWebhook::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
            'api/webhooks/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();
