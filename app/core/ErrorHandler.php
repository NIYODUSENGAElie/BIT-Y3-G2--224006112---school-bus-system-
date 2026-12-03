<?php
declare(strict_types=1);

final class ErrorHandler
{
    public static function register(): void
    {
        set_exception_handler(function (Throwable $e): void {
            // Log the error
            $logDir = STORAGE_PATH . '/logs';
            if (!is_dir($logDir)) mkdir($logDir, 0775, true);
            $line = sprintf("[%s] ERROR %s in %s:%d\n", date('c'), $e->getMessage(), $e->getFile(), $e->getLine());
            file_put_contents($logDir . '/app.log', $line, FILE_APPEND);

            // Show safe error to user
            http_response_code(500);
            if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                header('Content-Type: application/json');
                echo json_encode(['ok' => false, 'error' => 'Internal Server Error']);
            } else {
                echo '<h1 style="text-align:center;margin-top:50px;">Something went wrong</h1>';
                echo '<p style="text-align:center;">Please try again later.</p>';
            }
        });

        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
    }
}