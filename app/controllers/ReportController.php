<?php
declare(strict_types=1);

final class ReportController
{
    public function index(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $pdo = Database::pdo();

        // 1. Get total revenue (sum of fares for confirmed bookings)
        $revenue = (float) $pdo->query(
            "SELECT SUM(r.fare) 
             FROM bookings bk 
             JOIN trips t ON t.id = bk.trip_id 
             JOIN routes r ON r.id = t.route_id 
             WHERE bk.status = 'confirmed'"
        )->fetchColumn();

        // 2. Get bookings per route (for the chart)
        $routeStats = $pdo->query(
            "SELECT r.route_name, COUNT(bk.id) as total_bookings
             FROM routes r
             LEFT JOIN trips t ON t.route_id = r.id
             LEFT JOIN bookings bk ON bk.trip_id = t.id AND bk.status = 'confirmed'
             GROUP BY r.id
             ORDER BY total_bookings DESC"
        )->fetchAll();

        // 3. Get recent bookings for the table
        $recentBookings = $pdo->query(
            "SELECT bk.booking_ref, bk.seat_number, bk.booked_at,
                    u.full_name, r.route_name, b.plate_number
             FROM bookings bk
             JOIN users u ON u.id = bk.user_id
             JOIN trips t ON t.id = bk.trip_id
             JOIN routes r ON r.id = t.route_id
             JOIN buses b ON b.id = t.bus_id
             WHERE bk.status = 'confirmed'
             ORDER BY bk.booked_at DESC
             LIMIT 10"
        )->fetchAll();

        require VIEW_PATH . '/admin/reports.php';
    }

    public function exportCsv(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';

        $pdo = Database::pdo();
        
        // Get ALL bookings for the CSV
        $stmt = $pdo->query(
            "SELECT bk.booking_ref, u.full_name AS student_name, u.email,
                    r.route_name, b.plate_number, t.trip_date, t.departure_time,
                    bk.seat_number, bk.status, bk.booked_at
             FROM bookings bk
             JOIN users u ON u.id = bk.user_id
             JOIN trips t ON t.id = bk.trip_id
             JOIN routes r ON r.id = t.route_id
             JOIN buses b ON b.id = t.bus_id
             ORDER BY bk.id DESC"
        );
        
        $bookings = $stmt->fetchAll();

        // Set headers to force download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=bookings_report_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');

        // Add CSV Headers
        fputcsv($output, [
            'Booking Ref', 'Student Name', 'Email', 'Route', 
            'Bus Plate', 'Date', 'Departure', 'Seat', 'Status', 'Booked At'
        ]);

        // Add rows
        foreach ($bookings as $row) {
            $safeCell = static function (mixed $value): string {
                $value = (string) $value;
                return preg_match('/^[\s]*[=+@-]/u', $value) ? "'" . $value : $value;
            };
            fputcsv($output, [
                $safeCell($row['booking_ref']), $safeCell($row['student_name']), $safeCell($row['email']),
                $safeCell($row['route_name']), $safeCell($row['plate_number']), $safeCell($row['trip_date']),
                $safeCell($row['departure_time']), $safeCell($row['seat_number']), $safeCell($row['status']), $safeCell($row['booked_at'])
            ]);
        }

        fclose($output);
        exit;
    }
}