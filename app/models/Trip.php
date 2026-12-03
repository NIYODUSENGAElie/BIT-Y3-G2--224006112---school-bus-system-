<?php
declare(strict_types=1);

final class Trip
{
    public static function all(): array
    {
        return Database::pdo()->query(
            "SELECT t.*, r.route_name, r.origin, r.destination, r.fare,
                    b.plate_number, b.capacity,
                    (SELECT COUNT(*) FROM bookings bk
                      WHERE bk.trip_id=t.id AND bk.status='confirmed') AS booked
             FROM trips t
             JOIN routes r ON r.id = t.route_id
             JOIN buses  b ON b.id = t.bus_id
             ORDER BY t.trip_date DESC, t.departure_time DESC"
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare("SELECT * FROM trips WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO trips (bus_id, route_id, trip_date, departure_time, arrival_time, status)
             VALUES (:b, :r, :dt, :dep, :arr, :st)"
        );
        $stmt->execute([
            ':b'   => $d['bus_id'],
            ':r'   => $d['route_id'],
            ':dt'  => $d['trip_date'],
            ':dep' => $d['departure_time'],
            ':arr' => $d['arrival_time'],
            ':st'  => $d['status'],
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            "UPDATE trips
             SET bus_id=:b, route_id=:r, trip_date=:dt,
                 departure_time=:dep, arrival_time=:arr, status=:st
             WHERE id=:id"
        );
        $stmt->execute([
            ':b'   => $d['bus_id'],
            ':r'   => $d['route_id'],
            ':dt'  => $d['trip_date'],
            ':dep' => $d['departure_time'],
            ':arr' => $d['arrival_time'],
            ':st'  => $d['status'],
            ':id'  => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare("DELETE FROM trips WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public static function hasActiveBookings(int $id): bool
    {
        $stmt = Database::pdo()->prepare(
            "SELECT 1 FROM bookings WHERE trip_id = :id AND status = 'confirmed' LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    /** Detect conflicting schedule on the same bus (excluding current trip when editing). */
    public static function busConflict(int $busId, string $date, string $dep, string $arr, ?int $ignoreId = null): bool
    {
        $sql = "SELECT 1 FROM trips
                WHERE bus_id = :b AND trip_date = :d AND status <> 'cancelled'
                  AND (departure_time < :arr AND arrival_time > :dep)";
        $args = [':b' => $busId, ':d' => $date, ':dep' => $dep, ':arr' => $arr];
        if ($ignoreId !== null) { $sql .= " AND id <> :id"; $args[':id'] = $ignoreId; }
        $sql .= " LIMIT 1";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($args);
        return (bool) $stmt->fetchColumn();
    }

    // ---------- For form dropdowns ----------
    public static function busesList(): array
    {
        return Database::pdo()->query(
            "SELECT id, plate_number, capacity FROM buses
             WHERE status = 'active' ORDER BY plate_number"
        )->fetchAll();
    }

    public static function routesList(): array
    {
        return Database::pdo()->query(
            "SELECT id, route_name FROM routes WHERE is_active = 1 ORDER BY route_name"
        )->fetchAll();
    }
}