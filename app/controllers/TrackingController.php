<?php
declare(strict_types=1);

final class TrackingController
{
    // JSON endpoint for the live map. Every role is restricted to permitted buses.
    public function apiLatest(): void
    {
        if (!Auth::check()) {
            Response::json(['status' => 'error', 'message' => 'Authentication required.'], 401);
        }

        $role = Auth::role();
        if ($role === 'admin') {
            Response::json(['status' => 'success', 'data' => BusLocation::latestForAllBuses()]);
        }

        $busId = filter_var($_GET['bus_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$busId || $busId < 1) {
            Response::json(['status' => 'error', 'message' => 'A valid bus_id is required.'], 400);
        }

        $pdo = Database::pdo();
        if ($role === 'student') {
            $stmt = $pdo->prepare(
                "SELECT 1 FROM bookings bk
                 JOIN trips t ON t.id = bk.trip_id
                 WHERE bk.user_id = :uid AND bk.status = 'confirmed' AND t.bus_id = :bus AND t.trip_date >= CURDATE()
                 LIMIT 1"
            );
            $stmt->execute([':uid' => Auth::id(), ':bus' => $busId]);
        } elseif ($role === 'driver') {
            $stmt = $pdo->prepare('SELECT 1 FROM buses WHERE id = :bus AND driver_id = :uid LIMIT 1');
            $stmt->execute([':bus' => $busId, ':uid' => Auth::id()]);
        } else {
            Response::json(['status' => 'error', 'message' => 'Forbidden.'], 403);
        }

        if (!$stmt->fetchColumn()) {
            Response::json(['status' => 'error', 'message' => 'You are not allowed to view this bus.'], 403);
        }

        $location = BusLocation::latestForBus($busId);
        Response::json(['status' => 'success', 'data' => $location ? [$location] : []]);
    }

    // Admin Map view
    public function adminMap(): void
    {
        $roles = ['admin'];
        require APP_PATH . '/middleware/require_role.php';
        require VIEW_PATH . '/admin/tracking.php';
    }

    // Student Map view
    public function studentMap(): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';

        // Get buses related to this student's confirmed bookings (today/future)
        $stmt = Database::pdo()->prepare(
            "SELECT DISTINCT b.id, b.plate_number, r.route_name
             FROM bookings bk
             JOIN trips t ON t.id = bk.trip_id
             JOIN buses b ON b.id = t.bus_id
             JOIN routes r ON r.id = t.route_id
             WHERE bk.user_id = :uid AND bk.status = 'confirmed'"
        );
        $stmt->execute([':uid' => Auth::id()]);
        $myBuses = $stmt->fetchAll();

        require VIEW_PATH . '/student/tracking.php';
    }
}