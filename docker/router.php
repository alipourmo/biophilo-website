<?php

declare(strict_types=1);

// Router for the PHP development server, mirroring public/.htaccess:
// serve existing files directly and send every other request to the front controller.
$publicDir = realpath(__DIR__ . '/../public');
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$decodedPath = rawurldecode($requestPath);
$candidate = realpath($publicDir . '/' . ltrim($decodedPath, '/'));

// Match Apache's protection of dotfiles such as public/.htaccess.
$isHidden = preg_match('#(?:^|/)\.#', $decodedPath) === 1;

if (!$isHidden && $candidate !== false && is_file($candidate) && str_starts_with($candidate, $publicDir . DIRECTORY_SEPARATOR)) {
    return false;
}

// The front controller uses SCRIPT_NAME to work out the application base path.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicDir . '/index.php';

require $publicDir . '/index.php';
