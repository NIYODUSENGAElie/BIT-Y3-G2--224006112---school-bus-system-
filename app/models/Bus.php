<?php
declare(strict_types=1);

final class Bus
{
    public static function all(): array
    {
        return Database::pdo()->query(
            "SELECT b.*, r.route_name, u.full_name AS driver_name
             FROM buses b
             LEFT JOIN routes r ON r.id = b.route_id
             LEFT JOIN users  u ON u.id = b.driver_id
             ORDER BY b.plate_number"
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare("SELECT * FROM buses WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function plateExists(string $plate, ?int $ignoreId = null): bool
    {
        $sql = "SELECT 1 FROM buses WHERE plate_number = :p";
        $args = [':p' => $plate];
        if ($ignoreId !== null) {
            $sql .= " AND id <> :id";
            $args[':id'] = $ignoreId;
        }
        $sql .= " LIMIT 1";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($args);
        return (bool) $stmt->fetchColumn();
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO buses (plate_number, model, capacity, driver_id, route_id, status)
             VALUES (:p, :m, :cap, :drv, :rte, :st)"
        );
        $stmt->execute([
            ':p'   => $d['plate_number'],
            ':m'   => $d['model'],
            ':cap' => $d['capacity'],
            ':drv' => $d['driver_id'],
            ':rte' => $d['route_id'],
            ':st'  => $d['status'],
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            "UPDATE buses
             SET plate_number=:p, model=:m, capacity=:cap,
                 driver_id=:drv, route_id=:rte, status=:st
             WHERE id=:id"
        );
        $stmt->execute([
            ':p'   => $d['plate_number'],
            ':m'   => $d['model'],
            ':cap' => $d['capacity'],
            ':drv' => $d['driver_id'],
            ':rte' => $d['route_id'],
            ':st'  => $d['status'],
            ':id'  => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare("DELETE FROM buses WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public static function isInUse(int $id): bool
    {
        $stmt = Database::pdo()->prepare(
            "SELECT COUNT(*) FROM trips WHERE bus_id = :id"
        );
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** For form dropdowns */
    public static function driversList(): array
    {
        return Database::pdo()->query(
            "SELECT id, full_name FROM users WHERE role='driver' AND is_active=1 ORDER BY full_name"
        )->fetchAll();
    }

    public static function routesList(): array
    {
        return Database::pdo()->query(
            "SELECT id, route_name FROM routes WHERE is_active=1 ORDER BY route_name"
        )->fetchAll();
    }
}