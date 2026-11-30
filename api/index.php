<?php

// Entrypoint serverless Vercel (runtime vercel-php).
// Filesystem Vercel read-only kecuali /tmp, jadi siapkan folder storage di sana.
foreach (['/tmp/storage/framework/views', '/tmp/storage/framework/cache', '/tmp/storage/logs'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

require __DIR__.'/../public/index.php';
