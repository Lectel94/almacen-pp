<?php
// app/Http/Middleware/IntrusionDetectionMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IntrusionDetectionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $cacheKey = "intrusion_detection:{$ip}";

        // 🔒 1. Tracking de intentos por IP
        $attempts = Cache::get($cacheKey, 0);

        // Patrones de alto riesgo (autobloqueo inmediato)
        $highRiskPatterns = [
            '/eval\(base64_decode/i',
            '/system\(\$_GET/i',
            '/shell_exec\(\$_POST/i',
            '/phpinfo\(\)/i',
            '/\.\.\/\.\.\//', // Path traversal doble
        ];

        $allInput = $request->all();
        $allInput['full_url'] = $request->fullUrl();
        $inputString = json_encode($allInput);

        foreach ($highRiskPatterns as $pattern) {
            if (preg_match($pattern, $inputString)) {
                $attempts = 10; // Bloqueo inmediato
                Log::emergency('HIGH RISK INTRUSION ATTEMPT', [
                    'ip' => $ip,
                    'pattern' => $pattern,
                    'input' => substr($inputString, 0, 500),
                ]);
                break;
            }
        }

        // 🔒 2. Incrementar contador de intentos sospechosos
        $suspicious = false;

        // Verificar muchos parámetros (posible fuzzing)
        if (count($request->all()) > 50) {
            $suspicious = true;
            $attempts++;
        }

        // Verificar user-agent anómalo
        $ua = $request->header('User-Agent');
        if (!$ua || strlen($ua) > 500) {
            $suspicious = true;
            $attempts++;
        }

        // 🔒 3. Si hay muchos intentos, bloquear temporalmente
        if ($attempts >= 5) {
            $blockMinutes = min(60 * 24, pow(2, $attempts - 5)); // Escala exponencial
            Cache::put($cacheKey, $attempts, now()->addMinutes($blockMinutes));

            Log::warning('IP TEMPORARILY BLOCKED', [
                'ip' => $ip,
                'attempts' => $attempts,
                'block_minutes' => $blockMinutes,
                'reason' => 'Multiple suspicious activities',
            ]);

            abort(429, 'Too many suspicious requests. Try again later.');
        }

        // 🔒 4. Guardar intento actual
        if ($suspicious) {
            Cache::put($cacheKey, $attempts, now()->addHours(1));
        }

        return $next($request);
    }
}
