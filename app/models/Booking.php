<?php
declare(strict_types=1);

final class Booking
{
    /** Generate a unique booking reference: SBB-YYYYMMDD-XXXX */
    public static function generateRef(): string
    {
        do {
            $ref = 'SBB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        } while (self::refExists($ref));
        return $ref;
    }

    public static function refExists(string $ref): bool
    {
        $stmt = Database::pdo()->prepare('SELECT 1 FROM bookings WHERE booking_ref = :r LIMIT 1');
        $stmt->execute([':r' => $ref]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Create a booking safely (transaction + unique constraint protects us).
     * Throws RuntimeException on seat already taken / duplicate user.
     */
    public static function create(int $userId, int $tripId, int $seatNumber): string
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            // Lock the trip row to serialise concurrent bookings
            $stmt = $pdo->prepare(
                "SELECT t.id, b.capacity
                 FROM trips t JOIN buses b ON b.id = t.bus_id
                 WHERE t.id = :id AND t.status IN ('scheduled','ongoing')
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $tripId]);
            $trip = $stmt->fetch();
            if (!$trip) {
                throw new RuntimeException('Trip not available for booking.');
            }

            if ($seatNumber < 1 || $seatNumber > (int) $trip['capacity']) {
                throw new RuntimeException('Invalid seat number.');
            }

            // Seat already taken?
            $stmt = $pdo->prepare(
                "SELECT 1 FROM bookings
                 WHERE trip_id = :t AND seat_number = :s AND status = 'confirmed' LIMIT 1"
            );
            $stmt->execute([':t' => $tripId, ':s' => $seatNumber]);
            if ($stmt->fetchColumn()) {
                throw new RuntimeException('That seat is already taken. Pick another.');
            }

            // Already booked this trip?
            $stmt = $pdo->prepare(
                "SELECT 1 FROM bookings
                 WHERE trip_id = :t AND user_id = :u AND status = 'confirmed' LIMIT 1"
            );
            $stmt->execute([':t' => $tripId, ':u' => $userId]);
            if ($stmt->fetchColumn()) {
                throw new RuntimeException('You already have a booking on this trip.');
            }

            $ref = self::generateRef();
            $stmt = $pdo->prepare(
                "INSERT INTO bookings (booking_ref, user_id, trip_id, seat_number, status)
                 VALUES (:ref, :u, :t, :s, 'confirmed')"
            );
            $stmt->execute([
                ':ref' => $ref,
                ':u'   => $userId,
                ':t'   => $tripId,
                ':s'   => $seatNumber,
            ]);

            $pdo->commit();
            return $ref;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT bk.*, t.trip_date, t.departure_time, t.arrival_time,
                    r.route_name, r.origin, r.destination, r.fare,
                    b.plate_number
             FROM bookings bk
             JOIN trips  t ON t.id = bk.trip_id
             JOIN routes r ON r.id = t.route_id
             JOIN buses  b ON b.id = t.bus_id
             WHERE bk.user_id = :u
             ORDER BY t.trip_date DESC, t.departure_time DESC, bk.id DESC"
        );
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT bk.*, t.trip_date, t.departure_time
             FROM bookings bk JOIN trips t ON t.id = bk.trip_id
             WHERE bk.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Cancel a booking. Owner check unless $isAdmin.
     * Requires the generated-column indexes from the migration (see Step 6 header).
     */
    public static function cancel(int $id, int $userId, bool $isAdmin = false): bool
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $booking = $stmt->fetch();
        if (!$booking) return false;

        if (!$isAdmin && (int) $booking['user_id'] !== $userId) return false;
        if ($booking['status'] !== 'confirmed') return false;

        $stmt = Database::pdo()->prepare(
            "UPDATE bookings SET status='cancelled' WHERE id=:id"
        );
        return $stmt->execute([':id' => $id]);
    }

    /** Return int[] of taken seat numbers for a trip (confirmed only). */
    public static function takenSeats(int $tripId): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT seat_number FROM bookings
             WHERE trip_id = :t AND status = 'confirmed'"
        );
        $stmt->execute([':t' => $tripId]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }
}