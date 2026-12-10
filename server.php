<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * This file allows us to emulate Apache's "mod_rewrite" functionality from the
 * built-in PHP web server.
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Hapus header X-Powered-By & Server
if (!headers_sent() && function_exists('header_remove')) {
    header_remove('X-Powered-By');
    header_remove('Server');
}

// Header keamanan dasar untuk semua request
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

// Untuk aset statis (CSS, JS, gambar, dll), pasang CSP statis lalu serahkan ke PHP built-in server
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; font-src 'self' data:; img-src 'self' data: blob:; frame-ancestors 'self'; object-src 'none'; base-uri 'self'; form-action 'self'");
    return false;
}

// Untuk route Laravel (HTML/API), CSP dengan nonce ditangani oleh SecurityHeaders middleware
require_once __DIR__.'/public/index.php';
