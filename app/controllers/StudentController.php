<?php
declare(strict_types=1);

final class StudentController
{
    public function dashboard(): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';

        $pdo = Database::pdo();
        $uid = Auth::id();

        $myBookings = $pdo->prepare(
            "SELECT bk.booking_ref, bk.seat_number, bk.status, bk.booked_at,
                    t.trip_date, t.departure_time,
                    r.route_name, r.origin, r.destination,
                    b.plate_number
             FROM bookings bk
             JOIN trips  t ON t.id = bk.trip_id
             JOIN routes r ON r.id = t.route_id
             JOIN buses  b ON b.id = t.bus_id
             WHERE bk.user_id = :uid
             ORDER BY t.trip_date DESC, t.departure_time DESC
             LIMIT 5"
        );
        $myBookings->execute([':uid' => $uid]);
        $bookings = $myBookings->fetchAll();

        $availableTrips = $pdo->query(
            "SELECT t.id, t.trip_date, t.departure_time,
                    r.route_name, r.origin, r.destination, r.fare,
                    b.capacity,
                    b.capacity - COALESCE(SUM(CASE WHEN bk.status='confirmed' THEN 1 ELSE 0 END), 0) AS seats_left
             FROM trips t
             JOIN routes r ON r.id = t.route_id
             JOIN buses  b ON b.id = t.bus_id
             LEFT JOIN bookings bk ON bk.trip_id = t.id
             WHERE t.trip_date >= CURDATE() AND t.status IN ('scheduled','ongoing')
             GROUP BY t.id
             HAVING seats_left > 0
             ORDER BY t.trip_date, t.departure_time
             LIMIT 6"
        )->fetchAll();

        require VIEW_PATH . '/student/dashboard.php';
    }
}