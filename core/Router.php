<?php

declare(strict_types=1);

final class Router
{
    private array $routes = [];
    private string $basePath = '';

    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function get(string $pattern, callable $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, callable $handler): void
    {
        $parts = preg_split('/(\{[A-Za-z_][A-Za-z0-9_]*\})/', $pattern, -1, PREG_SPLIT_DELIM_CAPTURE);
        $regex = '';
        foreach ($parts as $part) {
            if (preg_match('/^\{([A-Za-z_][A-Za-z0-9_]*)\}$/', $part, $match)) {
                $name = $match[1];
                $partRegex = $name === 'id' ? '[0-9]+' : '[^/]+';
                $regex .= '(?P<' . $name . '>' . $partRegex . ')';
            } else {
                $regex .= preg_quote($part, '#');
            }
        }
        $this->routes[] = [
            'method' => $method,
            'pattern' => '#^' . $regex . '/?$#u',
            'handler' => $handler,
        ];
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = $this->requestPath();
        $allowed = false;

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                if (preg_match($route['pattern'], $path)) {
                    $allowed = true;
                }
                continue;
            }
            if (preg_match($route['pattern'], $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = rawurldecode($value);
                    }
                }
                try {
                    call_user_func($route['handler'], ...array_values($params));
                    return;
                } catch (HttpException $error) {
                    $this->error($error->status(), $error->getMessage());
                    return;
                } catch (Throwable $error) {
                    error_log('Biophilo request error: ' . $error->getMessage() . "\n" . $error->getTraceAsString());
                    $this->error(500, 'خطای غیرمنتظره‌ای در سرور رخ داد.');
                    return;
                }
            }
        }

        if ($allowed) {
            $this->error(405, 'این روش درخواست مجاز نیست.');
            return;
        }
        $this->error(404, 'صفحه درخواست‌شده پیدا نشد.');
    }

    private function requestPath(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $script = '/' . ltrim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/');
        $base = preg_replace('#/(?:index|setup)\.php$#', '', $script);
        if ($base === $script) {
            $base = dirname($script);
        }
        $base = rtrim($base, '/');
        $this->basePath = $base;
        $GLOBALS['biophilo_base'] = $base;

        if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
            $path = substr($path, strlen($base)) ?: '/';
        }
        if (isset($_GET['route']) && is_string($_GET['route'])) {
            $path = '/' . ltrim($_GET['route'], '/');
        }
        return '/' . ltrim($path, '/');
    }

    private function error(int $status, string $message): void
    {
        http_response_code($status);
        $titles = [403 => 'دسترسی مجاز نیست', 404 => 'صفحه پیدا نشد', 405 => 'روش درخواست مجاز نیست', 500 => 'خطای سرور'];
        View::page('pages.error', [
            'title' => $titles[$status] ?? 'خطا',
            'status' => $status,
            'message' => $message,
        ]);
    }
}
