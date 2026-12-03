<?php
/**
 * HTTP response helpers (redirects + JSON).
 */
declare(strict_types=1);

final class Response
{
    public static function redirect(string $path, int $code = 302): never
    {
        $url = str_starts_with($path, 'http') ? $path : APP_URL . '/' . ltrim($path, '/');
        header('Location: ' . $url, true, $code);
        exit;
    }

    public static function json(mixed $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function abort(int $code, string $message = ''): never
    {
        http_response_code($code);
        $view = VIEW_PATH . "/errors/{$code}.php";
        if (is_file($view)) {
            require $view;
        } else {
            echo "Error {$code} " . htmlspecialchars($message);
        }
        exit;
    }
}