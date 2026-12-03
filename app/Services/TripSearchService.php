<?php
declare(strict_types=1);

namespace App\Services;

use Database;

/**
 * Reusable trip search rules shared by the HTML page and JSON API.
 */
final class TripSearchService
{
    public static function search(string $date, int $routeId = 0): array
    {
        $sql = "SELECT t.id, t.trip_date, t.departure_time, t.arrival_time, t.status,
                       r.id AS route_id, r.route_name, r.origin, r.destination, r.fare,
                       b.plate_number, b.capacity,
                       b.capacity - (
                           SELECT COUNT(*) FROM bookings bk
                           WHERE bk.trip_id = t.id AND bk.status = 'confirmed'
                       ) AS seats_left
                FROM trips t
                JOIN routes r ON r.id = t.route_id
                JOIN buses b ON b.id = t.bus_id
                WHERE t.trip_date = :date
                  AND t.status IN ('scheduled','ongoing')
                  AND r.is_active = 1
                  AND b.status = 'active'";

        $params = [':date' => $date];
        if ($routeId > 0) {
            $sql .= ' AND r.id = :route';
            $params[':route'] = $routeId;
        }
        $sql .= ' ORDER BY t.departure_time';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}




