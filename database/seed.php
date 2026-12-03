<?php
/**
 * Insert or refresh the local demonstration accounts and sample transport data.
 * Run from the project root with: php database/seed.php
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once APP_PATH . '/config/db.php';

$pdo = Database::pdo();
$passwordHash = password_hash('Password@123', PASSWORD_DEFAULT);

$pdo->beginTransaction();
try {
    $users = [
        ['System Admin', 'admin@ur.ac.rw', '0788000001', 'admin'],
        ['Driver Emmanuel', 'driver@ur.ac.rw', '0788000002', 'driver'],
        ['Student Alice', 'alice@ur.ac.rw', '0788000003', 'student'],
    ];

    $findUser = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $insertUser = $pdo->prepare(
        'INSERT INTO users (full_name, email, phone, password_hash, role, is_active)
         VALUES (:name, :email, :phone, :hash, :role, 1)'
    );
    $updateUser = $pdo->prepare(
        'UPDATE users SET full_name=:name, phone=:phone, password_hash=:hash, role=:role, is_active=1 WHERE email=:email'
    );

    $ids = [];
    foreach ($users as [$name, $email, $phone, $role]) {
        $findUser->execute([':email' => $email]);
        $id = $findUser->fetchColumn();
        $values = [':name' => $name, ':email' => $email, ':phone' => $phone, ':hash' => $passwordHash, ':role' => $role];
        if ($id) {
            $updateUser->execute($values);
            $ids[$role] = (int) $id;
        } else {
            $insertUser->execute($values);
            $ids[$role] = (int) $pdo->lastInsertId();
        }
    }

    $routeRows = [
        ['Kigali - Huye', 'Kigali', 'Huye', 132.00, 3500.00],
        ['Huye - Nyamagabe', 'Huye', 'Nyamagabe', 45.00, 1500.00],
    ];
    $findRoute = $pdo->prepare('SELECT id FROM routes WHERE route_name=:name LIMIT 1');
    $insertRoute = $pdo->prepare(
        'INSERT INTO routes (route_name, origin, destination, distance_km, fare, is_active)
         VALUES (:name, :origin, :destination, :distance, :fare, 1)'
    );
    $routeIds = [];
    foreach ($routeRows as [$name, $origin, $destination, $distance, $fare]) {
        $findRoute->execute([':name' => $name]);
        $id = $findRoute->fetchColumn();
        if (!$id) {
            $insertRoute->execute([':name' => $name, ':origin' => $origin, ':destination' => $destination, ':distance' => $distance, ':fare' => $fare]);
            $id = $pdo->lastInsertId();
        }
        $routeIds[$name] = (int) $id;
    }

    $busRows = [
        ['RAB 123 A', 'Toyota Coaster', 30, $ids['driver'], $routeIds['Kigali - Huye']],
        ['RAC 456 B', 'Yutong', 45, null, $routeIds['Huye - Nyamagabe']],
    ];
    $findBus = $pdo->prepare('SELECT id FROM buses WHERE plate_number=:plate LIMIT 1');
    $insertBus = $pdo->prepare(
        'INSERT INTO buses (plate_number, model, capacity, driver_id, route_id, status)
         VALUES (:plate, :model, :capacity, :driver, :route, \'active\')'
    );
    $updateBus = $pdo->prepare(
        'UPDATE buses SET model=:model, capacity=:capacity, driver_id=:driver, route_id=:route, status=\'active\' WHERE plate_number=:plate'
    );
    $busIds = [];
    foreach ($busRows as [$plate, $model, $capacity, $driverId, $routeId]) {
        $findBus->execute([':plate' => $plate]);
        $id = $findBus->fetchColumn();
        $values = [':plate' => $plate, ':model' => $model, ':capacity' => $capacity, ':driver' => $driverId, ':route' => $routeId];
        if ($id) {
            $updateBus->execute($values);
            $busIds[$plate] = (int) $id;
        } else {
            $insertBus->execute($values);
            $busIds[$plate] = (int) $pdo->lastInsertId();
        }
    }

    $tripRows = [
        [$busIds['RAB 123 A'], $routeIds['Kigali - Huye'], '07:00:00', '10:00:00'],
        [$busIds['RAC 456 B'], $routeIds['Huye - Nyamagabe'], '08:00:00', '09:30:00'],
    ];
    $findTrip = $pdo->prepare('SELECT id FROM trips WHERE bus_id=:bus AND trip_date=CURDATE() AND departure_time=:departure LIMIT 1');
    $insertTrip = $pdo->prepare(
        'INSERT INTO trips (bus_id, route_id, trip_date, departure_time, arrival_time, status)
         VALUES (:bus, :route, CURDATE(), :departure, :arrival, \'scheduled\')'
    );
    foreach ($tripRows as [$busId, $routeId, $departure, $arrival]) {
        $findTrip->execute([':bus' => $busId, ':departure' => $departure]);
        if (!$findTrip->fetchColumn()) {
            $insertTrip->execute([':bus' => $busId, ':route' => $routeId, ':departure' => $departure, ':arrival' => $arrival]);
        }
    }

    $pdo->commit();
    echo "Demo data is ready.\n";
    echo "Admin: admin@ur.ac.rw\nDriver: driver@ur.ac.rw\nStudent: alice@ur.ac.rw\n";
    echo "Password for all demo accounts: Password@123\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Seeding failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
