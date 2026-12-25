<?php

declare(strict_types=1);

$config = [
    'name' => 'Biophilo',
    'base_path' => dirname(__DIR__),
    'debug' => filter_var(getenv('APP_DEBUG') ?: '0', FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim(getenv('APP_URL') ?: '', '/'),
    'max_upload_size' => 5 * 1024 * 1024,
    'allowed_image_types' => [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ],
];

$localFile = __DIR__ . '/app.local.php';
if (is_file($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        $config = array_merge($config, $local);
    }
}

return $config;
