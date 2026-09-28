<?php

$storagePath = '/tmp/storage';
$directories = [
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
];

foreach ($directories as $directory) {
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

if (empty(getenv('APP_URL')) && getenv('VERCEL_URL')) {
    $appUrl = 'https://' . getenv('VERCEL_URL');
    putenv('APP_URL=' . $appUrl);
    $_ENV['APP_URL'] = $appUrl;
    $_SERVER['APP_URL'] = $appUrl;
}

require __DIR__ . '/../public/index.php';
