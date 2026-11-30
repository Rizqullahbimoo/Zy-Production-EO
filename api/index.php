<?php

// Entrypoint serverless Vercel (runtime vercel-php).
// Filesystem Vercel read-only kecuali /tmp, jadi siapkan folder storage di sana.
foreach (['/tmp/storage/framework/views', '/tmp/storage/framework/cache', '/tmp/storage/logs'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Tanpa ini Symfony menganggap "/api" (folder entrypoint) sebagai base URL,
// sehingga request /api/paket terbaca sebagai /paket dan route API tidak cocok.
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__.'/../public/index.php';
