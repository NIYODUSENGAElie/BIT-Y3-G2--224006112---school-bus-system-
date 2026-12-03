<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once APP_PATH . '/config/db.php';

// Register Security and Error Handler
Security::headers();
ErrorHandler::register();

// ... rest of the file (routing logic)

// ---------- Global helpers ----------
function e(mixed $v): string   { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function url(string $p = ''): string { return APP_URL . '/' . ltrim($p, '/'); }
function asset(string $p): string    { return APP_URL . '/assets/' . ltrim($p, '/'); }
function old(string $key, mixed $default = ''): mixed { return $_SESSION['_old'][$key] ?? $default; }

// ---------- Resolve method & path ----------
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$base   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
if ($base !== '' && str_starts_with($uri, $base)) {
    $uri = substr($uri, strlen($base));
}
$uri = '/' . trim($uri, '/');
if ($uri === '//' || $uri === '') $uri = '/';

// ---------- Route matching (supports {id}) ----------
$routes  = require APP_PATH . '/routes/web.php';
$matched = null;
$params  = [];

foreach ($routes as [$m, $pattern, $handler]) {
    if (strcasecmp($m, $method) !== 0) continue;

    // Convert /admin/routes/{id}/edit → #^/admin/routes/(\d+)/edit$#
    $regex = '#^' . preg_replace(
        '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
        '([^/]+)',
        $pattern
    ) . '$#';

    if (preg_match($regex, $uri, $mm)) {
        $matched = $handler;
        $params  = array_slice($mm, 1);
        break;
    }
}

if ($matched === null) Response::abort(404, "Page not found: $uri");

// ---------- Dispatch ----------
try {
    if (is_string($matched)) {
        switch ($matched) {
            case 'home':
                require VIEW_PATH . '/layouts/header.php';
                require VIEW_PATH . '/home.php';
                require VIEW_PATH . '/layouts/footer.php';
                exit;

        }
    }

    if (is_string($matched) && str_contains($matched, '@')) {
        [$class, $methodName] = explode('@', $matched, 2);
        if (!class_exists($class)) throw new RuntimeException("Controller not found: $class");
        $c = new $class();
        if (!method_exists($c, $methodName)) throw new RuntimeException("Method not found: $class@$methodName");
        // Pass matched params as method args (cast numeric ids to int)
        $c->{$methodName}(...array_map(
            fn($p) => ctype_digit($p) ? (int) $p : $p,
            $params
        ));
        exit;
    }

    if (is_callable($matched)) { $matched(); exit; }

    Response::abort(500, 'Invalid route handler.');
} catch (Throwable $ex) {
    error_log('[APP] ' . $ex->getMessage() . "\n" . $ex->getTraceAsString());
    if (APP_ENV === 'local') {
        http_response_code(500);
        echo '<pre style="padding:20px;background:#111;color:#f88;">';
        echo e($ex->getMessage()) . "\n\n" . e($ex->getTraceAsString());
        echo '</pre>';
    } else {
        Response::abort(500, 'Internal server error.');
    }
}