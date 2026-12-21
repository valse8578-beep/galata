<?php
declare(strict_types=1);

function vg_db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }

    $host = getenv('VG_DB_HOST') ?: '127.0.0.1';
    $db   = getenv('VG_DB_NAME') ?: 'vize_panel';
    $user = getenv('VG_DB_USER') ?: 'root';
    $pass = getenv('VG_DB_PASS') !== false ? (string)getenv('VG_DB_PASS') : '';

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 2,
    ];

    try {
        $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, $options);
        return $pdo;
    } catch (Throwable $e) {
        try {
            $init = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, $options);
            $schemaFile = SITE_ROOT . '/schema.sql';
            if (is_file($schemaFile)) {
                $init->exec((string)file_get_contents($schemaFile));
            }
            $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, $options);
            return $pdo;
        } catch (Throwable $ex) {
            $pdo = null;
            return null;
        }
    }
}
