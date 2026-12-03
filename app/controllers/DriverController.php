<?php
declare(strict_types=1);

final class DriverController
{
    public function dashboard(): void
    {
        $roles = ['driver'];
        require APP_PATH . '/middleware/require_role.php';

        $pdo = Database::pdo();
        $uid = Auth::id();

        $stmt = $pdo->prepare(
            "SELECT b.*, r.route_name, r.origin, r.destination
             FROM buses b
             LEFT JOIN routes r ON r.id = b.route_id
             WHERE b.driver_id = :uid LIMIT 1"
        );
        $stmt->execute([':uid' => $uid]);
        $bus = $stmt->fetch() ?: null;

        $trips = [];
        if ($bus) {
            $stmt = $pdo->prepare(
                "SELECT t.*, r.route_name,
                        (SELECT COUNT(*) FROM bookings bk
                          WHERE bk.trip_id=t.id AND bk.status='confirmed') AS booked
                 FROM trips t JOIN routes r ON r.id=t.route_id
                 WHERE t.bus_id=:bid AND t.trip_date=CURDATE()
                 ORDER BY t.departure_time"
            );
            $stmt->execute([':bid' => $bus['id']]);
            $trips = $stmt->fetchAll();
        }

        require VIEW_PATH . '/driver/dashboard.php';
    }

    // Show the Broadcast Location UI
    public function locationForm(): void
    {
        $roles = ['driver'];
        require APP_PATH . '/middleware/require_role.php';

        $stmt = Database::pdo()->prepare("SELECT * FROM buses WHERE driver_id = :uid LIMIT 1");
        $stmt->execute([':uid' => Auth::id()]);
        $bus = $stmt->fetch();

        require VIEW_PATH . '/driver/location.php';
    }

    // Handle the form submission
    public function updateLocation(): void
    {
        $roles = ['driver'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $stmt = Database::pdo()->prepare("SELECT * FROM buses WHERE driver_id = :uid LIMIT 1");
        $stmt->execute([':uid' => Auth::id()]);
        $bus = $stmt->fetch();

        if (!$bus) {
            Flash::set('danger', 'You have no assigned bus.');
            Response::redirect('driver/dashboard');
        }

        // If manual coordinates sent
        if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
            $rawLat = trim((string) $_POST['latitude']);
            $rawLng = trim((string) $_POST['longitude']);
            $rawSpeed = trim((string) ($_POST['speed_kmh'] ?? '0'));
            if (!is_numeric($rawLat) || !is_numeric($rawLng) || !is_numeric($rawSpeed)) {
                Flash::set('danger', 'Latitude, longitude and speed must be numeric values.');
                Response::redirect('driver/location');
            }
            $lat = (float) $rawLat;
            $lng = (float) $rawLng;
            $spd = (float) $rawSpeed;
            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180 || $spd < 0 || $spd > 250) {
                Flash::set('danger', 'Coordinates or speed are outside the allowed range.');
                Response::redirect('driver/location');
            }

            BusLocation::record((int) $bus['id'], $lat, $lng, $spd);
            Flash::set('success', 'Location updated on the map!');
        } 
        // If simulation button clicked
        elseif (isset($_POST['simulate'])) {
            // Simulate movement near Kigali (-1.9441, 30.0619)
            $lat = -1.9441 + (rand(-100, 100) / 1000); // moves up/down slightly
            $lng = 30.0619 + (rand(-100, 100) / 1000); // moves left/right slightly
            $spd = rand(30, 80);
            
            BusLocation::record((int) $bus['id'], $lat, $lng, $spd);
            Flash::set('success', 'Simulated GPS ping sent!');
        }

        Response::redirect('driver/location');
    }
}