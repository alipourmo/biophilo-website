<?php

declare(strict_types=1);

// Optional local development only. Production installation uses schema.sql + seed.sql in phpMyAdmin.
$path = $argv[1] ?? dirname(__DIR__) . '/storage/biophilo.sqlite';
$directory = dirname($path);
if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
    fwrite(STDERR, "Could not create SQLite directory.\n");
    exit(1);
}
if (file_exists($path)) {
    fwrite(STDERR, "Refusing to overwrite an existing SQLite database: $path\n");
    exit(1);
}
try {
    $pdo = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sqlite.sql'));
    $pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));
    echo "SQLite demo database initialized: $path\n";
    echo "Next: create the administrator through public/setup.php.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'SQLite initialization failed: ' . $error->getMessage() . "\n");
    exit(1);
}
