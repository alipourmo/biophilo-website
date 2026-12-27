<?php

declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $directories = [__DIR__, dirname(__DIR__) . '/app/Models', dirname(__DIR__) . '/app/Controllers'];
    foreach ($directories as $directory) {
        $file = $directory . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/Helpers.php';
// Layouts use Brand while rendering both normal and error pages. Load it
// explicitly so view rendering does not depend on autoload timing.
require_once __DIR__ . '/Brand.php';

function biophilo_bootstrap(): array
{
    $app = require dirname(__DIR__) . '/config/app.php';
    $databaseConfig = require dirname(__DIR__) . '/config/database.php';
    $GLOBALS['biophilo_app'] = $app;
    $script = '/' . ltrim(str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    $base = preg_replace('#/(?:index|setup)\.php$#', '', $script);
    if ($base === $script) {
        $base = dirname($script);
    }
    $base = rtrim($base, '/');
    $GLOBALS['biophilo_base'] = $base === '/' ? '' : $base;
    View::init($app['base_path']);

    if (session_status() !== PHP_SESSION_ACTIVE) {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    $db = new Database($databaseConfig);
    $GLOBALS['db'] = $db;
    return [$app, $db];
}
