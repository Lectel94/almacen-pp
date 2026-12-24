<?php
// app/Http/Middleware/BlockMaliciousRequests.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BlockMaliciousRequests
{
    // Patrones de ataques comunes
    private $maliciousPatterns = [
        // SQL Injection
        '/union.*select/i',
        '/insert.*into/i',
        '/drop.*table/i',
        '/delete.*from/i',
        '/update.*set/i',
        '/select.*from/i',
        '/or.*1=1/i',
        '/--/',
        '/\/\*/',

        // XSS y JavaScript
        '/<script/i',
        '/javascript:/i',
        '/onload=/i',
        '/onerror=/i',
        '/onclick=/i',
        '/alert\(/i',
        '/document\./i',
        '/window\./i',
        '/eval\(/i',

        // Shell commands
        '/system\(/i',
        '/shell_exec\(/i',
        '/exec\(/i',
        '/passthru\(/i',
        '/proc_open\(/i',
        '/popen\(/i',
        '/`.*`/',

        // Path traversal
        '/\.\.\//',
        '/\.\.\\\/',
        '/etc\/passwd/i',
        '/proc\/self/i',

        // PHP exploits
        '/phpinfo\(/i',
        '/base64_decode/i',
        '/gzinflate/i',
        '/str_rot13/i',
    ];

    // User Agents maliciosos conocidos
    private $maliciousUserAgents = [
        'sqlmap', 'nikto', 'wikto', 'acunetix', 'nessus',
        'w3af', 'paros', 'dirbuster', 'gobuster', 'hydra',
        'metasploit', 'nmap', 'havij', 'zap', 'burp',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $blockReason = null;

        // 🔒 1. Verificar User-Agent malicioso
        $userAgent = $request->header('User-Agent');
        if ($userAgent) {
            foreach ($this->maliciousUserAgents as $maliciousUA) {
                if (stripos($userAgent, $maliciousUA) !== false) {
                    $blockReason = "Malicious User-Agent: {$maliciousUA}";
                    break;
                }
            }
        }

        // 🔒 2. Verificar Query String maliciosa
        if (!$blockReason) {
            $queryString = $request->getQueryString();
            if ($queryString) {
                foreach ($this->maliciousPatterns as $pattern) {
                    if (preg_match($pattern, $queryString)) {
                        $blockReason = "Malicious query string pattern: {$pattern}";
                        break;
                    }
                }
            }
        }

        // 🔒 3. Verificar POST data maliciosa
        if (!$blockReason && $request->method() === 'POST') {
            $postData = json_encode($request->all());
            foreach ($this->maliciousPatterns as $pattern) {
                if (preg_match($pattern, $postData)) {
                    $blockReason = "Malicious POST data pattern: {$pattern}";
                    break;
                }
            }
        }

        // 🔒 4. Verificar URL path malicioso
        if (!$blockReason) {
            $path = $request->path();
            $maliciousPaths = [
                '\.php$' => 'Direct PHP access',
                'wp-admin' => 'WordPress admin path',
                'adminer' => 'Adminer database tool',
                'phpmyadmin' => 'phpMyAdmin',
                '\.env' => 'Environment file',
                '\.git' => 'Git directory',
                '\.svn' => 'SVN directory',
            ];

            foreach ($maliciousPaths as $pattern => $reason) {
                if (preg_match("/{$pattern}/i", $path)) {
                    $blockReason = "Restricted path access: {$reason}";
                    break;
                }
            }
        }

        // 🔒 5. Si hay razón para bloquear, registrar y abortar
        if ($blockReason) {
            Log::critical('MALICIOUS REQUEST BLOCKED', [
                'ip' => $request->ip(),
                'user_agent' => $userAgent,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'reason' => $blockReason,
                'timestamp' => now()->toDateTimeString(),
            ]);

            // Devolver 403 sin dar información
            abort(403, 'Access Denied');
        }

        return $next($request);
    }
}
