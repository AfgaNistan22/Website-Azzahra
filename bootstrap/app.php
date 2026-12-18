
<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\NonAdminMiddleware;
use App\Http\Middleware\PelangganMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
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
        $middleware->append(SecurityHeadersMiddleware::class);

        $middleware->alias([
            'admin'     => AdminMiddleware::class,
            'pelanggan' => PelangganMiddleware::class,
            'nonadmin'  => NonAdminMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'whatsapp/webhook',
        ]);

        // Konfigurasi HTTPS untuk Railway
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
