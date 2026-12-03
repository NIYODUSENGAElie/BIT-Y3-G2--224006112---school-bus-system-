<?php
/**
 * Flash messages (one-shot session messages).
 * Usage: Flash::set('success', 'Saved!');  Flash::get();
 */
declare(strict_types=1);

final class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function get(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }

    public static function render(): string
    {
        $html = '';
        foreach (self::get() as $f) {
            $type = htmlspecialchars($f['type'], ENT_QUOTES, 'UTF-8');
            $msg  = htmlspecialchars($f['message'], ENT_QUOTES, 'UTF-8');
            $html .= "<div class=\"alert alert-{$type} alert-dismissible fade show\" role=\"alert\">"
                   . $msg
                   . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>'
                   . '</div>';
        }
        return $html;
    }
}