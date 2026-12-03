<?php
/**
 * Application configuration
 * Loads .env, defines constants used across the app.
 */
declare(strict_types=1);

// ---------- Load .env ----------
$envFile = dirname(__DIR__, 2) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val, " \t\n\r\0\x0B\"'");
        $_ENV[$key] = $val;
        putenv("$key=$val");
    }
}

// ---------- Helper to read env ----------
function env(string $key, mixed $default = null): mixed
{
    $val = $_ENV[$key] ?? getenv($key);
    return ($val === false || $val === null || $val === '') ? $default : $val;
}

// ---------- App constants ----------
define('APP_NAME',     env('APP_NAME', 'School Bus System'));
define('APP_ENV',      env('APP_ENV', 'production'));
define('APP_URL',      rtrim((string) env('APP_URL', 'http://localhost/school-bus-system/public'), '/'));
define('APP_TIMEZONE', env('APP_TIMEZONE', 'Africa/Kigali'));

define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'school_bus_db'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));

define('SESSION_NAME',     env('SESSION_NAME', 'SBB_SESSION'));
define('SESSION_LIFETIME', (int) env('SESSION_LIFETIME', 7200));

// ---------- Paths ----------
define('BASE_PATH', dirname(__DIR__, 2));           // project root
define('APP_PATH',  BASE_PATH . '/app');
define('VIEW_PATH', BASE_PATH . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');

// ---------- Runtime ----------
date_default_timezone_set(APP_TIMEZONE);

if (APP_ENV === 'local') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

// Log PHP errors to storage/logs/app.log
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/app.log');

// ---------- Session (secure defaults) ----------
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    ]);
    session_start();
}

// ---------- PSR-4 autoloader for namespaced App\ classes ----------
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = APP_PATH . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// ---------- Backward-compatible autoloader for existing global classes ----------
spl_autoload_register(function (string $class): void {
    $paths = [
        APP_PATH . '/core/'        . $class . '.php',
        APP_PATH . '/models/'      . $class . '.php',
        APP_PATH . '/controllers/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
