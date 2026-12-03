<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Inisialisasi CSP Nonce bawaan Laravel (Vite)
        $nonce = Vite::useCspNonce();

        // 2. Hapus header X-Powered-By dan Server pada level native PHP
        if (!headers_sent() && function_exists('header_remove')) {
            header_remove('X-Powered-By');
            header_remove('Server');
        }

        $response = $next($request);

        self::applySecurityHeaders($request, $response, $nonce);

        return $response;
    }

    /**
     * Terapkan seluruh header keamanan OWASP pada response HTTP (termasuk response error).
     */
    public static function applySecurityHeaders(Request $request, Response $response, ?string $nonce = null): void
    {
        $nonce = $nonce ?: (Vite::cspNonce() ?: Vite::useCspNonce());

        // Hapus header kebocoran informasi server
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');
        if (!headers_sent() && function_exists('header_remove')) {
            header_remove('X-Powered-By');
            header_remove('Server');
        }

        // Security Headers Standar OWASP
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Aktifkan HSTS jika diakses melalui HTTPS
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Content-Security-Policy (CSP)
        $csp = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com http://localhost:5173 http://127.0.0.1:5173",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
            "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob:",
            "connect-src 'self' http://localhost:5173 http://127.0.0.1:5173 ws://localhost:5173 ws://127.0.0.1:5173",
            "frame-ancestors 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ];

        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        // Pastikan seluruh cookie (termasuk XSRF-TOKEN) memiliki flag HttpOnly=true
        foreach ($response->headers->getCookies() as $cookie) {
            if (! $cookie->isHttpOnly()) {
                $response->headers->setCookie($cookie->withHttpOnly(true));
            }
        }

        // Pencegahan "Big Redirect" pada response 3xx
        if ($response->isRedirection()) {
            $response->setContent('');
        }
    }
}
