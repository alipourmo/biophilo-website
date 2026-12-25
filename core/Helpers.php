<?php

declare(strict_types=1);

if (!function_exists('e')) {
    function e($value): string
    {
        if (!is_scalar($value) && $value !== null) {
            return '';
        }
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $base = $GLOBALS['biophilo_base'] ?? '';
        $path = '/' . ltrim($path, '/');
        $base = rtrim($base, '/');
        $pathOnly = preg_split('/[?#]/', $path, 2)[0];
        if ($base !== '' && ($pathOnly === $base || str_starts_with($pathOnly, $base . '/'))) {
            return $path;
        }
        return $base . $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('absolute_url')) {
    function absolute_url(string $path = ''): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $configured = rtrim((string) ($GLOBALS['biophilo_app']['url'] ?? ''), '/');
        if ($configured !== '') {
            // APP_URL may be an origin or the public application root. Avoid
            // duplicating a request base path in either configuration style.
            $configuredPath = trim((string) parse_url($configured, PHP_URL_PATH), '/');
            $base = trim((string) ($GLOBALS['biophilo_base'] ?? ''), '/');
            if ($configuredPath === '') {
                return $configured . url($path);
            }
            $relative = ltrim($path, '/');
            $relativePath = preg_split('/[?#]/', $relative, 2)[0];
            $suffix = substr($relative, strlen($relativePath));
            if ($base !== '' && ($relativePath === $base || str_starts_with($relativePath, $base . '/'))) {
                $relativePath = ltrim(substr($relativePath, strlen($base)), '/');
            }
            if ($relativePath === $configuredPath || str_starts_with($relativePath, $configuredPath . '/')) {
                $relativePath = ltrim(substr($relativePath, strlen($configuredPath)), '/');
            }
            return $configured . '/' . $relativePath . $suffix;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? '') === '443');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        // HTTP_HOST is used only for the canonical fallback; APP_URL is recommended in production.
        $host = is_string($host) ? preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $host) : '';
        $host = $host ?: 'localhost';
        return $scheme . '://' . $host . url($path);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('flash')) {
    function flash(string $key, $value = null)
    {
        if (func_num_args() > 1) {
            $_SESSION['flash'][$key] = $value;
            return null;
        }
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = '')
    {
        $value = $_POST[$key] ?? $default;
        return is_scalar($value) ? $value : $default;
    }
}

if (!function_exists('format_date')) {
    function format_date($date, string $fallback = '—'): string
    {
        if (!$date) {
            return $fallback;
        }
        $timestamp = is_numeric($date) ? (int) $date : strtotime((string) $date);
        return $timestamp ? date('Y/m/d', $timestamp) : (string) $date;
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = '')
    {
        if (!isset($GLOBALS['settings']) && isset($GLOBALS['db'])) {
            $GLOBALS['settings'] = [];
            if ($GLOBALS['db']->tableExists('site_settings')) {
                $rows = $GLOBALS['db']->fetchAll('SELECT setting_key, setting_value FROM site_settings');
                foreach ($rows as $row) {
                    $GLOBALS['settings'][$row['setting_key']] = $row['setting_value'];
                }
            }
        }
        return $GLOBALS['settings'][$key] ?? $default;
    }
}

if (!function_exists('site_name')) {
    function site_name(): string
    {
        return setting('site_title', 'Biophilo | پل علوم زیستی');
    }
}

if (!function_exists('nav_active')) {
    function nav_active(string $path): string
    {
        $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = $GLOBALS['biophilo_base'] ?? '';
        if ($base !== '' && str_starts_with($current, $base)) {
            $current = substr($current, strlen($base)) ?: '/';
        }
        return $current === $path || ($path !== '/' && str_starts_with($current, rtrim($path, '/') . '/')) ? 'active' : '';
    }
}

if (!function_exists('media_url')) {
    function media_url($path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return asset('img/placeholder.svg');
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if (str_starts_with($path, 'assets/') || str_starts_with($path, 'uploads/')) {
            return url($path);
        }
        return asset('img/' . ltrim($path, '/'));
    }
}

if (!function_exists('article_type_label')) {
    function article_type_label(string $value): string
    {
        return [
            'educational' => 'آموزشی', 'specialist' => 'تخصصی', 'research-analysis' => 'تحلیل پژوهش',
            'tutorial' => 'راهنمای ابزار', 'review' => 'مرور علمی', 'news' => 'خبر علمی',
        ][$value] ?? $value;
    }
}

if (!function_exists('level_label')) {
    function level_label(string $value): string
    {
        return ['beginner' => 'مقدماتی', 'intermediate' => 'میان‌سطح', 'advanced' => 'پیشرفته'][$value] ?? $value;
    }
}

if (!function_exists('course_format_label')) {
    function course_format_label(string $value): string
    {
        return ['course' => 'دوره', 'workshop' => 'کارگاه', 'webinar' => 'وبینار'][$value] ?? $value;
    }
}

if (!function_exists('resource_type_label')) {
    function resource_type_label(string $value): string
    {
        return ['database' => 'پایگاه داده', 'tool' => 'ابزار آنلاین', 'software' => 'نرم‌افزار', 'educational' => 'منبع آموزشی', 'book' => 'کتاب', 'opportunity' => 'فرصت پژوهشی', 'job' => 'فرصت شغلی', 'event' => 'رویداد علمی'][$value] ?? $value;
    }
}

if (!function_exists('content_type_label')) {
    function content_type_label(string $value): string
    {
        return ['article' => 'مقاله', 'course' => 'دوره', 'learning_path' => 'مسیر یادگیری', 'resource' => 'منبع', 'expert' => 'پروفایل'][ $value] ?? $value;
    }
}

if (!function_exists('icon')) {
    function icon(string $name, string $class = ''): string
    {
        $paths = [
            'search' => '<circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
            'close' => '<path d="m6 6 12 12M18 6 6 18"></path>',
            'arrow' => '<path d="M19 12H5m6-6-6 6 6 6"></path>',
            'chevron' => '<path d="m6 9 6 6 6-6"></path>',
            'bookmark' => '<path d="M6 4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18l-6-4-6 4Z"></path>',
            'share' => '<circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><path d="m8.6 10.5 6.8-4M8.6 13.5l6.8 4"></path>',
            'clock' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
            'user' => '<circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path>',
            'users' => '<circle cx="9" cy="8" r="3"></circle><path d="M3 20a6 6 0 0 1 12 0M16 5a3 3 0 0 1 0 6M17 14a5 5 0 0 1 4 5"></path>',
            'book' => '<path d="M4 5a3 3 0 0 1 3-3h5v18H7a3 3 0 0 0-3 3ZM20 5a3 3 0 0 0-3-3h-5v18h5a3 3 0 0 1 3 3Z"></path>',
            'flask' => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3M8 15h8"></path>',
            'database' => '<ellipse cx="12" cy="5" rx="8" ry="3"></ellipse><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"></path>',
            'course' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m10 9 5 3-5 3Z"></path>',
            'resource' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"></path><path d="M4 5.5v14M8 7h8M8 11h6"></path>',
            'external' => '<path d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"></path>',
            'check' => '<path d="m5 12 4 4L19 6"></path>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path>',
            'logout' => '<path d="M10 17l5-5-5-5M15 12H3M15 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"></path>',
            'plus' => '<path d="M12 5v14M5 12h14"></path>',
            'edit' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>',
            'trash' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 15H6L5 6M10 11v6M14 11v6"></path>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle>',
            'upload' => '<path d="M12 16V4m-5 5 5-5 5 5M4 15v5h16v-5"></path>',
            'settings' => '<circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14H2.8v-4H3a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3v-.2h4V3a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4H21a1.7 1.7 0 0 0-1.6 1Z"></path>',
            'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect>',
            'tag' => '<path d="M20 13 13 20l-10-10V3h7Z"></path><circle cx="7.5" cy="7.5" r="1"></circle>',
            'folder' => '<path d="M3 5h6l2 3h10v11H3Z"></path>',
        ];
        $path = $paths[$name] ?? $paths['flask'];
        return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }
}

if (!function_exists('json_flags')) {
    function json_flags(): int
    {
        return JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
    }
}

if (!function_exists('truncate_text')) {
    function truncate_text(string $text, int $length = 150): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? $text);
        $lengthInChars = function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
        if ($lengthInChars <= $length) {
            return $text;
        }
        $shortened = function_exists('mb_substr') ? mb_substr($text, 0, $length) : substr($text, 0, $length);
        return rtrim($shortened) . '…';
    }
}
