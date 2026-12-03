<?php
declare(strict_types=1);

final class Route
{
    public static function all(): array
    {
        return Database::pdo()
            ->query("SELECT r.*,
                     (SELECT COUNT(*) FROM buses b WHERE b.route_id = r.id) AS bus_count,
                     (SELECT COUNT(*) FROM trips t WHERE t.route_id = r.id) AS trip_count
                     FROM routes r
                     ORDER BY r.route_name")
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare("SELECT * FROM routes WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO routes (route_name, origin, destination, distance_km, fare, is_active)
             VALUES (:n, :o, :dst, :km, :fare, :active)"
        );
        $stmt->execute([
            ':n'      => $d['route_name'],
            ':o'      => $d['origin'],
            ':dst'    => $d['destination'],
            ':km'     => $d['distance_km'],
            ':fare'   => $d['fare'],
            ':active' => $d['is_active'],
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            "UPDATE routes
             SET route_name=:n, origin=:o, destination=:dst,
                 distance_km=:km, fare=:fare, is_active=:active
             WHERE id=:id"
        );
        $stmt->execute([
            ':n'      => $d['route_name'],
            ':o'      => $d['origin'],
            ':dst'    => $d['destination'],
            ':km'     => $d['distance_km'],
            ':fare'   => $d['fare'],
            ':active' => $d['is_active'],
            ':id'     => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare("DELETE FROM routes WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public static function isInUse(int $id): bool
    {
        $stmt = Database::pdo()->prepare(
            "SELECT (SELECT COUNT(*) FROM buses WHERE route_id=:id)
                  + (SELECT COUNT(*) FROM trips WHERE route_id=:id)"
        );
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}