<?php
// app/Http/Middleware/CorsSecurity.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsSecurity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 🔒 1. Dominios permitidos (SOLO los tuyos)
        $allowedOrigins = [
            'https://latinsflavors.com',
            'https://www.latinsflavors.com',
            // Agrega otros subdominios si los tienes
        ];

        // 🔒 2. Obtener origen de la request
        $origin = $request->header('Origin');

        // 🔒 3. Si el origen está permitido, agregar headers CORS
        if (in_array($origin, $allowedOrigins)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, X-CSRF-TOKEN');
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
            $response->headers->set('Access-Control-Max-Age', '86400'); // 24 horas
        }

        // 🔒 4. Para preflight requests (OPTIONS)
        if ($request->isMethod('OPTIONS')) {
            $response->setStatusCode(200);
        }

        return $response;
    }
}
