<?php

declare(strict_types=1);

// Production uses MySQL. SQLite is an optional local-only smoke-test driver.
$config = [
    'driver' => getenv('DB_DRIVER') ?: 'mysql',
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => (int) (getenv('DB_PORT') ?: 3306),
    'database' => getenv('DB_DATABASE') ?: 'biophilo',
    'username' => getenv('DB_USERNAME') ?: '',
    'password' => getenv('DB_PASSWORD') ?: '',
    'sqlite_path' => getenv('DB_SQLITE_PATH') ?: dirname(__DIR__) . '/storage/biophilo.sqlite',
    'charset' => 'utf8mb4',
];

// Keep real credentials in this private, gitignored file, never in public/.
$localFile = __DIR__ . '/database.local.php';
if (is_file($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        $config = array_merge($config, $local);
    }
}

return $config;
