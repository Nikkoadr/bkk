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
        // Di balik ingress / load balancer (k8s), percayai header X-Forwarded-*
        // supaya IP client asli dipakai rate limit dan skema HTTPS terdeteksi.
        // Batasi ke CIDR ingress Anda jika pod tidak bisa diakses langsung.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'QrCode' => SimpleSoftwareIO\QrCode\Facades\QrCode::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
