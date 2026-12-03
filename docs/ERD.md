# Entity Relationship Model

## Entities and key attributes

- **users** (`id` PK): full_name, email (unique), phone, password_hash, role, is_active, created_at.
- **routes** (`id` PK): route_name, origin, destination, distance_km, fare, is_active, created_at.
- **buses** (`id` PK): plate_number (unique), model, capacity, driver_id (FK → users.id), route_id (FK → routes.id), status, created_at.
- **trips** (`id` PK): bus_id (FK → buses.id), route_id (FK → routes.id), trip_date, departure_time, arrival_time, status, created_at.
- **bookings** (`id` PK): booking_ref (unique), user_id (FK → users.id), trip_id (FK → trips.id), seat_number, status, booked_at.
- **bus_locations** (`id` PK): bus_id (FK → buses.id), latitude, longitude, speed_kmh, recorded_at.

## Relationships

- One user with the driver role may be assigned to zero or one bus in the current interface; a bus has zero or one assigned driver.
- One route can be associated with many buses and many trips.
- One bus can operate many trips.
- One user can create many bookings; each booking belongs to one user.
- One trip can have many bookings; each booking belongs to one trip.
- One bus can produce many GPS location records.

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : makes
    USERS o|--o| BUSES : drives
    ROUTES ||--o{ BUSES : assigned_to
    ROUTES ||--o{ TRIPS : serves
    BUSES ||--o{ TRIPS : operates
    TRIPS ||--o{ BOOKINGS : receives
    BUSES ||--o{ BUS_LOCATIONS : reports
```

## Normalization notes

- **1NF:** attributes store single values; repeating booking seats and GPS positions are represented as rows, not comma-separated lists.
- **2NF:** each table uses a single-column surrogate primary key, and non-key attributes describe that row's entity. Booking-specific attributes depend on the booking row.
- **3NF:** user profile data, route data, bus data, trip data, booking data and location history are separated. For example, route names are not copied into every booking; the trip references the route.

Unique constraints prevent duplicate emails, bus plate numbers, booking references, and active seat/user-trip combinations. Foreign keys enforce referential integrity.
