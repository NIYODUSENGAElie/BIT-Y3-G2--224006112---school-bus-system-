<?php
declare(strict_types=1);

final class BusLocation
{
    // Insert a new location ping
    public static function record(int $busId, float $lat, float $lng, float $speed): void
    {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO bus_locations (bus_id, latitude, longitude, speed_kmh)
             VALUES (:b, :lat, :lng, :sp)"
        );
        $stmt->execute([
            ':b'   => $busId,
            ':lat' => $lat,
            ':lng' => $lng,
            ':sp'  => $speed
        ]);
    }

    // Get the very latest ping for a specific bus
    public static function latestForBus(int $busId): ?array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT * FROM bus_locations 
             WHERE bus_id = :b ORDER BY recorded_at DESC, id DESC LIMIT 1"
        );
        $stmt->execute([':b' => $busId]);
        return $stmt->fetch() ?: null;
    }

    // Get latest pings for ALL active buses (for Admin map)
    public static function latestForAllBuses(): array
    {
        // This query gets the latest location for each bus
        return Database::pdo()->query(
            "SELECT l.*, b.plate_number, b.model
             FROM bus_locations l
             JOIN buses b ON b.id = l.bus_id AND b.status = 'active'
             WHERE l.id IN (
                 SELECT MAX(id) FROM bus_locations GROUP BY bus_id
             )"
        )->fetchAll();
    }
}