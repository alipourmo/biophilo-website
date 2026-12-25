<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Bootstrap.php';

try {
    [$app, $db] = biophilo_bootstrap();
    $router = new Router();
    require $app['base_path'] . '/routes/web.php';
    $router->dispatch();
} catch (Throwable $error) {
    error_log('Biophilo bootstrap error: ' . $error->getMessage());
    http_response_code(500);
    if (class_exists('View')) {
        View::init($app['base_path'] ?? dirname(__DIR__));
        View::page('pages.error', [
            'title' => 'خطای اتصال',
            'status' => 500,
            'message' => 'اتصال به پایگاه داده یا راه‌اندازی برنامه ممکن نشد. تنظیمات را بررسی کنید.',
        ]);
    } else {
        echo 'Biophilo could not be started. Check the server configuration.';
    }
}
