# SQL Reference Used by the Application (Day 5–Day 6)

The examples use the actual school-bus schema. Run them in phpMyAdmin after importing `database/schema.sql`.

## CREATE TABLE

The complete DDL is in `database/schema.sql`. A short example of a primary key and foreign key is:

```sql
CREATE TABLE example_trip_note (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    note VARCHAR(255) NOT NULL,
    CONSTRAINT fk_note_trip FOREIGN KEY (trip_id)
        REFERENCES trips(id) ON DELETE CASCADE
);
```

Do not create this example table unless you are practising; it is not required by the running application.

## INSERT

```sql
INSERT INTO routes (route_name, origin, destination, distance_km, fare)
VALUES ('Huye - Kigali', 'Huye', 'Kigali', 132, 3500);
```

## SELECT with WHERE and ORDER BY

```sql
SELECT id, route_name, origin, destination, fare
FROM routes
WHERE is_active = 1
ORDER BY route_name ASC;
```

## JOIN

```sql
SELECT t.id, t.trip_date, r.route_name, b.plate_number
FROM trips AS t
JOIN routes AS r ON r.id = t.route_id
JOIN buses AS b ON b.id = t.bus_id
WHERE t.trip_date >= CURDATE()
ORDER BY t.trip_date, t.departure_time;
```

## UPDATE

```sql
UPDATE buses
SET status = 'maintenance'
WHERE id = 1;
```

## DELETE

```sql
DELETE FROM bus_locations
WHERE recorded_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

Run destructive statements only against a practice database and only after backing up important data.

## Aggregate functions

```sql
SELECT COUNT(*) AS confirmed_bookings
FROM bookings
WHERE status = 'confirmed';

SELECT SUM(r.fare) AS estimated_confirmed_revenue
FROM bookings AS bk
JOIN trips AS t ON t.id = bk.trip_id
JOIN routes AS r ON r.id = t.route_id
WHERE bk.status = 'confirmed';
```

## Prepared statements in PHP

Application queries bind user-supplied values instead of concatenating them into SQL:

```php
$stmt = Database::pdo()->prepare(
    'SELECT id, route_name FROM routes WHERE id = :id'
);
$stmt->execute([':id' => $routeId]);
$route = $stmt->fetch();
```
