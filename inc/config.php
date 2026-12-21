<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Istanbul');

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('VG_SESSION');
    session_start();
}

define('SITE_ROOT', dirname(__DIR__));
define('DATA_DIR', SITE_ROOT . '/data');
define('UPLOAD_DIR', SITE_ROOT . '/uploads');

if (!is_dir(DATA_DIR)) { @mkdir(DATA_DIR, 0755, true); }
if (!is_dir(UPLOAD_DIR)) { @mkdir(UPLOAD_DIR, 0755, true); }

$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if (str_ends_with($scriptName, '/yonetim')) {
    $scriptName = substr($scriptName, 0, -8);
}
define('BASE_URL', rtrim($scriptName === '/' ? '' : $scriptName, '/'));

define('APP_NAME', 'VizeGalata');
define('APP_VERSION', '2.5 Pro');

require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

ensure_seed_data();
