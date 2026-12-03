<?php
declare(strict_types=1);

use App\Services\TripSearchService;

final class BookingController
{
    // ---------------- SEARCH ----------------
    public function search(): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';

        $routeId = (int) ($_GET['route_id'] ?? 0);
        $date    = (string) ($_GET['date'] ?? date('Y-m-d'));

        $routes = Database::pdo()->query(
            "SELECT id, route_name FROM routes WHERE is_active = 1 ORDER BY route_name"
        )->fetchAll();
        $trips = TripSearchService::search($date, $routeId);

        require VIEW_PATH . '/student/search.php';
    }

    // JSON endpoint for asynchronous trip search (Day 9 Fetch API exercise).
    public function apiSearch(): void
    {
        if (!Auth::check()) {
            Response::json(['status' => 'error', 'message' => 'Authentication required.'], 401);
        }
        if (!Auth::isStudent()) {
            Response::json(['status' => 'error', 'message' => 'Forbidden.'], 403);
        }

        $date = trim((string) ($_GET['date'] ?? date('Y-m-d')));
        $routeId = filter_var($_GET['route_id'] ?? 0, FILTER_VALIDATE_INT);
        $dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$dateObject || $dateObject->format('Y-m-d') !== $date || $routeId === false || $routeId < 0) {
            Response::json(['status' => 'error', 'message' => 'Invalid date or route filter.'], 400);
        }

        Response::json(['status' => 'success', 'data' => TripSearchService::search($date, (int) $routeId)]);
    }

    // ---------------- BOOK ----------------
    public function bookForm(int $tripId): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';

        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            "SELECT t.id, t.trip_date, t.departure_time, t.arrival_time, t.status,
                    r.route_name, r.origin, r.destination, r.fare,
                    b.plate_number, b.capacity
             FROM trips t
             JOIN routes r ON r.id = t.route_id
             JOIN buses  b ON b.id = t.bus_id
             WHERE t.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $tripId]);
        $trip = $stmt->fetch();
        if (!$trip || !in_array($trip['status'], ['scheduled','ongoing'], true)) {
            Flash::set('danger', 'This trip is not available for booking.');
            Response::redirect('student/search');
        }

        $takenSeats = Booking::takenSeats($tripId);

        // Has this user already booked this trip?
        $stmt = $pdo->prepare(
            "SELECT 1 FROM bookings
             WHERE trip_id=:t AND user_id=:u AND status='confirmed' LIMIT 1"
        );
        $stmt->execute([':t' => $tripId, ':u' => Auth::id()]);
        $alreadyBooked = (bool) $stmt->fetchColumn();

        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);

        require VIEW_PATH . '/student/book.php';
    }

    public function store(int $tripId): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $seat = (int) ($_POST['seat_number'] ?? 0);
        if ($seat < 1) {
            Flash::set('danger', 'Please select a seat before confirming.');
            Response::redirect("student/book/{$tripId}");
        }

        try {
            $ref = Booking::create(Auth::id(), $tripId, $seat);
            Flash::set('success', "Booking confirmed! Reference: {$ref}");
            Response::redirect('student/bookings');
        } catch (RuntimeException $e) {
            Flash::set('danger', $e->getMessage());
            Response::redirect("student/book/{$tripId}");
        } catch (Throwable $e) {
            error_log('[BOOK] ' . $e->getMessage());
            Flash::set('danger', 'Booking failed. Try again.');
            Response::redirect("student/book/{$tripId}");
        }
    }

    // ---------------- MY BOOKINGS ----------------
    public function myBookings(): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';

        $bookings = Booking::forUser(Auth::id());
        require VIEW_PATH . '/student/my_bookings.php';
    }

    public function cancel(int $id): void
    {
        $roles = ['student'];
        require APP_PATH . '/middleware/require_role.php';
        CSRF::checkOrFail();

        $ok = Booking::cancel($id, Auth::id(), false);
        Flash::set(
            $ok ? 'success' : 'danger',
            $ok ? 'Booking cancelled.' : 'Cannot cancel this booking.'
        );
        Response::redirect('student/bookings');
    }
}