<?php
declare(strict_types=1);

final class User
{
    // ---------- Auth (from Step 2) ----------
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql  = 'SELECT 1 FROM users WHERE email = :email';
        $args = [':email' => $email];
        if ($ignoreId !== null) { $sql .= ' AND id <> :id'; $args[':id'] = $ignoreId; }
        $sql .= ' LIMIT 1';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($args);
        return (bool) $stmt->fetchColumn();
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO users (full_name, email, phone, password_hash, role, is_active)
             VALUES (:full_name, :email, :phone, :hash, :role, :active)'
        );
        $stmt->execute([
            ':full_name' => $d['full_name'],
            ':email'     => $d['email'],
            ':phone'     => $d['phone'],
            ':hash'      => $d['password_hash'],
            ':role'      => $d['role'] ?? 'student',
            ':active'    => $d['is_active'] ?? 1,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function updatePassword(int $id, string $plainPassword): void
    {
        $stmt = Database::pdo()->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
        $stmt->execute([':h' => password_hash($plainPassword, PASSWORD_DEFAULT), ':id' => $id]);
    }

    // ---------- Admin management ----------
    public static function all(): array
    {
        return Database::pdo()->query(
            "SELECT id, full_name, email, phone, role, is_active, created_at
             FROM users ORDER BY created_at DESC"
        )->fetchAll();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE users SET full_name=:n, email=:e, phone=:p, role=:r, is_active=:a
             WHERE id=:id'
        );
        $stmt->execute([
            ':n'  => $d['full_name'],
            ':e'  => $d['email'],
            ':p'  => $d['phone'],
            ':r'  => $d['role'],
            ':a'  => $d['is_active'],
            ':id' => $id,
        ]);
    }

    public static function toggleActive(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE users SET is_active = 1 - is_active WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    /** True if user has any bookings OR is a driver assigned to a bus. */
    public static function isInUse(int $id): bool
    {
        $stmt = Database::pdo()->prepare(
            "SELECT (SELECT COUNT(*) FROM bookings WHERE user_id=:id)
                  + (SELECT COUNT(*) FROM buses   WHERE driver_id=:id)"
        );
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function countByRole(string $role): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM users WHERE role=:r');
        $stmt->execute([':r' => $role]);
        return (int) $stmt->fetchColumn();
    }
}