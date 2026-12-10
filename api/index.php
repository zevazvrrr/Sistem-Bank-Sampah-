<?php

// Pastikan direktori cache /tmp tersedia pada environment serverless Vercel (read-only filesystem)
foreach (['/tmp/views', '/tmp/cache'] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Teruskan semua request ke entry point standar Laravel
require __DIR__ . '/../public/index.php';
