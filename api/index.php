<?php

error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '1');

$publicRoot = realpath(__DIR__ . '/../Upload_Code/public');
$requestPath = urldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
if ($publicRoot && $requestPath !== '/' && $requestPath !== '') {
    $candidate = realpath($publicRoot . '/' . ltrim($requestPath, '/'));
    if ($candidate && is_file($candidate) && str_starts_with($candidate, $publicRoot)) {
        $extension = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        $mimes = [
            'css' => 'text/css; charset=utf-8',
            'js' => 'application/javascript; charset=utf-8',
            'json' => 'application/json',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            'map' => 'application/json',
            'webp' => 'image/webp',
            'mp3' => 'audio/mpeg',
        ];
        header('Content-Type: ' . ($mimes[$extension] ?? 'application/octet-stream'));
        header('Cache-Control: public, max-age=86400');
        readfile($candidate);
        exit;
    }
}

$storagePath = '/tmp/storage';
$directories = [
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
    __DIR__ . '/../Upload_Code/bootstrap/cache',
];

$tmpEnv = '/tmp/.env';
if (!is_file($tmpEnv)) {
    $envSources = [
        __DIR__ . '/../Upload_Code/.env',
        __DIR__ . '/../Upload_Code/.env.example',
        __DIR__ . '/../.env',
        __DIR__ . '/../.env.example',
    ];
    foreach ($envSources as $envSource) {
        if (is_file($envSource) && @copy($envSource, $tmpEnv)) {
            break;
        }
    }
    if (!is_file($tmpEnv)) {
        @file_put_contents($tmpEnv, '');
    }
}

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

if (!getenv('APP_KEY')) {
    $appKey = 'base64:EcVsHj05di9xJfH9zcExUggbTbKZhx8tKcpgqZqT2oU=';
    putenv('APP_KEY=' . $appKey);
    $_ENV['APP_KEY'] = $appKey;
    $_SERVER['APP_KEY'] = $appKey;
}

$defaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'true',
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'CACHE_STORE' => 'array',
    'CACHE_DRIVER' => 'array',
    'SESSION_DRIVER' => 'cookie',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'stderr',
    'LOG_STACK' => 'stderr',
    'HTTPS_FORCE' => 'true',
    'ASSET_URL' => '',
];

foreach ($defaults as $key => $value) {
    if (getenv($key) === false || getenv($key) === '') {
        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

try {
    require __DIR__ . '/../Upload_Code/public/index.php';
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo $e->getMessage() . PHP_EOL . $e->getFile() . ':' . $e->getLine();
}
