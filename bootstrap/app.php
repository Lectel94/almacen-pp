<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middlewares\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // ✅ 1. Middleware GLOBAL para TODAS las rutas web
        // Se aplica automáticamente a todas las rutas en routes/web.php
        $middleware->web(append: [
            \App\Http\Middleware\CorsSecurity::class,           // CORS seguro
            \App\Http\Middleware\BlockMaliciousRequests::class, // Bloqueo básico
            \App\Http\Middleware\IntrusionDetectionMiddleware::class, // Detección
        ]);

        $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        'not.invited' => \App\Http\Middleware\CheckRoleNotInvited::class,
        'lang' => \App\Http\Middleware\SetLocale::class,


        // 🛡️ TUS MIDDLEWARES DE SEGURIDAD
        'livewire.secure' => \App\Http\Middleware\LivewireSecurity::class,
        'block.malicious' => \App\Http\Middleware\BlockMaliciousRequests::class,
        'intrusion.detect' => \App\Http\Middleware\IntrusionDetectionMiddleware::class,
        'cors.secure' => \App\Http\Middleware\CorsSecurity::class,

        ]);


    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [SetLocale::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ============================================
        // 🚨 MANEJO PERSONALIZADO DE ERRORES DE SEGURIDAD
        // ============================================

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            $statusCode = $e->getStatusCode();

            // Errores de seguridad (403, 419, 429)
            if (in_array($statusCode, [403, 419, 429])) {
                // Log del intento bloqueado
                \Illuminate\Support\Facades\Log::warning('Security exception blocked', [
                    'code' => $statusCode,
                    'message' => $e->getMessage(),
                    'ip' => request()->ip(),
                    'url' => request()->fullUrl(),
                    'user_agent' => request()->userAgent(),
                ]);

                // Vista personalizada para errores de seguridad
                return response()->view('errors.security', [
                    'code' => $statusCode,
                    'message' => 'Access restricted for security reasons',
                    'timestamp' => now()->toDateTimeString(),
                ], $statusCode);
            }
        });
    })->create();
