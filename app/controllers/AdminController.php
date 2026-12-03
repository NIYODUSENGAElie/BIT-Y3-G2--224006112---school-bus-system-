<?php
declare(strict_types=1);

final class AdminController
{
    public function dashboard(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $pdo = Database::pdo();

        $stats = [
            'users'        => (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'students'     => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
            'drivers'      => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role='driver'")->fetchColumn(),
            'routes'       => (int) $pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn(),
            'buses'        => (int) $pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn(),
            'trips_today'  => (int) $pdo->query("SELECT COUNT(*) FROM trips WHERE trip_date = CURDATE()")->fetchColumn(),
            'bookings'     => (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed'")->fetchColumn(),
        ];

        $upcomingTrips = $pdo->query(
            "SELECT t.id, t.trip_date, t.departure_time, r.route_name, b.plate_number, b.capacity
             FROM trips t
             JOIN routes r ON r.id = t.route_id
             JOIN buses  b ON b.id = t.bus_id
             WHERE t.trip_date >= CURDATE() AND t.status <> 'cancelled'
             ORDER BY t.trip_date, t.departure_time
             LIMIT 8"
        )->fetchAll();

        require VIEW_PATH . '/admin/dashboard.php';
    }
}