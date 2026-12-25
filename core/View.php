<?php

declare(strict_types=1);

final class View
{
    private static string $basePath;

    public static function init(string $basePath): void
    {
        self::$basePath = rtrim($basePath, DIRECTORY_SEPARATOR);
    }

    public static function render(string $template, array $data = []): string
    {
        $viewFile = self::$basePath . '/resources/views/' . str_replace('.', '/', $template) . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found: ' . $template);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            include $viewFile;
            return ob_get_clean();
        } catch (Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }

    public static function page(string $template, array $data = [], string $layout = 'layouts.app'): void
    {
        $data['content'] = self::render($template, $data);
        echo self::render($layout, $data);
    }
}
