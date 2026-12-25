<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Bootstrap.php';

$basePath = dirname(__DIR__);
$lockFile = $basePath . '/storage/setup.lock';
$raceLockFile = $basePath . '/storage/setup-race.lock';
$error = null;
$success = false;
$raceLock = null;
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

try {
    [$app, $db] = biophilo_bootstrap();
    if (is_file($lockFile)) {
        http_response_code(403);
        $error = 'راه‌اندازی اولیه غیرفعال شده است. برای ایجاد مدیر جدید، فایل storage/setup.lock را پس از بررسی امن حذف کنید.';
    } elseif (!$db->tableExists('administrators')) {
        http_response_code(500);
        $error = 'جدول مدیران یافت نشد. ابتدا database/schema.sql را در phpMyAdmin وارد کنید.';
    } else {
        // Only the POST path needs the mutex. The count is checked again after
        // acquiring it so two first-time requests cannot both create an admin.
        if ($isPost) {
            $raceLock = @fopen($raceLockFile, 'c');
            if ($raceLock === false || !@flock($raceLock, LOCK_EX)) {
                throw new RuntimeException('Could not acquire the setup mutex.');
            }
        }

        if (is_file($lockFile)) {
            http_response_code(403);
            $error = 'راه‌اندازی اولیه غیرفعال شده است. برای ایجاد مدیر جدید، فایل storage/setup.lock را پس از بررسی امن حذف کنید.';
        } else {
            $count = (int) $db->value('SELECT COUNT(*) FROM administrators');
            if ($count > 0) {
                @file_put_contents($lockFile, date('c') . "\nAdministrator initialized.\n", LOCK_EX);
                http_response_code(403);
                $error = 'مدیر از پیش وجود دارد؛ این صفحه غیرفعال شد.';
            } elseif (!$isPost) {
                // An empty administrator table with no lock is the first-run form.
            } else {
                Security::requireCsrf();
                $username = trim((string) old('username'));
                $displayName = trim((string) old('display_name'));
                $password = (string) old('password');
                $confirmation = (string) old('password_confirmation');
                $displayNameLength = function_exists('mb_strlen') ? mb_strlen($displayName) : strlen($displayName);
                if ($username === '' || !preg_match('/^[A-Za-z0-9_.-]{3,190}$/', $username)) {
                    $error = 'نام کاربری باید ۳ تا ۱۹۰ نویسه لاتین، عدد یا نقطه باشد.';
                } elseif ($displayName === '' || $displayNameLength > 190) {
                    $error = 'نام نمایشی را وارد کنید و بیش از ۱۹۰ نویسه نباشد.';
                } elseif (strlen($password) < 12) {
                    $error = 'رمز عبور باید دست‌کم ۱۲ نویسه باشد.';
                } elseif (!hash_equals($password, $confirmation)) {
                    $error = 'تکرار رمز عبور مطابقت ندارد.';
                } else {
                    $db->insert('administrators', [
                        'username' => $username,
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                        'display_name' => $displayName,
                    ]);
                    @file_put_contents($lockFile, date('c') . "\nAdministrator initialized.\n", LOCK_EX);
                    session_regenerate_id(true);
                    $success = true;
                }
            }
        }
    }
} catch (HttpException $httpError) {
    http_response_code($httpError->status());
    $error = 'نشانه امنیتی فرم نامعتبر یا منقضی شده است. صفحه را تازه‌سازی کن و دوباره تلاش کن.';
} catch (Throwable $errorObject) {
    error_log('Biophilo setup error: ' . $errorObject->getMessage());
    http_response_code(500);
    $error = 'راه‌اندازی ممکن نشد. اتصال پایگاه داده و مجوزهای storage را بررسی کنید.';
} finally {
    if (is_resource($raceLock)) {
        @flock($raceLock, LOCK_UN);
        fclose($raceLock);
    }
}

View::init($basePath);
View::page('admin.setup', [
    'title' => 'راه‌اندازی اولیه | Biophilo',
    'description' => 'ایجاد حساب administrator',
    'error' => $error,
    'success' => $success,
    'canonical' => absolute_url('setup.php'),
], 'layouts.auth');
