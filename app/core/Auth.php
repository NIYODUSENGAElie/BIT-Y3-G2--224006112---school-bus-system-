<?php
declare(strict_types=1);

final class Auth
{
    private const SESSION_KEY = '_auth_user';

    /** Store authenticated user in session (call after successful login). */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = [
            'id'        => (int) $user['id'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];
        CSRF::rotate();
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
        session_regenerate_id(true);
        CSRF::rotate();
    }

    public static function check(): bool
    {
        return !empty($_SESSION[self::SESSION_KEY]['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    public static function is(string $role): bool
    {
        return self::role() === $role;
    }

    public static function isAdmin(): bool  { return self::is('admin'); }
    public static function isDriver(): bool { return self::is('driver'); }
    public static function isStudent(): bool{ return self::is('student'); }

    /** Where to send a user right after login. */
    public static function homeFor(string $role): string
    {
        return match ($role) {
            'admin'  => 'admin/dashboard',
            'driver' => 'driver/dashboard',
            default  => 'student/dashboard',
        };
    }
}