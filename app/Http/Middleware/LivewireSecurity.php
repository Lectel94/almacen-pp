<?php
// app/Http/Middleware/LivewireSecurity.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class LivewireSecurity
{
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ SOLO aplicar a rutas Livewire
        if ($request->is('livewire/*') || $request->hasHeader('X-Livewire')) {

            // 🔒 1. RATE LIMITING por IP (30 requests/minuto)
            $ipKey = 'livewire_ip:' . $request->ip();
            $maxPerMinute = 30;

            if (RateLimiter::tooManyAttempts($ipKey, $maxPerMinute)) {
                Log::warning('Livewire rate limit exceeded', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl()
                ]);
                abort(429, 'Too many requests. Please wait.');
            }
            RateLimiter::hit($ipKey, 60); // 1 minuto

            // 🔒 2. Validar headers REQUERIDOS
            $requiredHeaders = ['X-CSRF-TOKEN'];
            foreach ($requiredHeaders as $header) {
                if (!$request->hasHeader($header) && !$request->has($header)) {
                    Log::warning('Missing Livewire security header', [
                        'header' => $header,
                        'ip' => $request->ip()
                    ]);
                    abort(419, 'Security validation failed');
                }
            }

            // 🔒 3. Tamaño máximo de request (100KB)
            if ($request->method() === 'POST' && strlen($request->getContent()) > 100000) {
                abort(413, 'Request too large');
            }

            // 🔒 4. Validar referer (mismo dominio) - OPCIONAL
            $referer = $request->header('referer');
            $appUrl = config('app.url');
            if ($referer && $appUrl && !str_contains($referer, parse_url($appUrl, PHP_URL_HOST))) {
                Log::warning('External referer to Livewire', [
                    'referer' => $referer,
                    'expected' => $appUrl,
                    'ip' => $request->ip()
                ]);
                // No abortamos, solo logueamos para no romper funcionalidad
            }

            // 🔒 5. Bloquear métodos no permitidos
            $allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
            if (!in_array($request->method(), $allowedMethods)) {
                abort(405, 'Method not allowed');
            }
        }

        return $next($request);
    }
}
