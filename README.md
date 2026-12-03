# School Bus Tracking & Booking System

**Programme:** Business Information Technology (BIT)  
**Institution:** University of Rwanda  
**Course alignment:** SPMS Web Programming, Day 1–Day 10  
**Backend:** PHP 8.1+ / PDO  
**Database:** MySQL 8+ or MariaDB 10.4+  
**Frontend:** HTML5, CSS3, Bootstrap 5, Vanilla JavaScript  
**Map:** Leaflet.js + OpenStreetMap

## 1. Project overview

This is one integrated three-tier web application. Students can register, search trips, select seats, make and cancel bookings, and track buses assigned to their confirmed trips. Drivers can view their assigned bus and submit GPS coordinates. Administrators can manage users, routes, buses and trips, monitor buses, and export reports.

The application is based on the supplied School Bus Tracking & Booking System project. It is not a separate SPMS demo project; the SPMS Day 1–10 concepts are applied to the school-bus domain.

## 2. Requirements

- XAMPP with PHP 8.1 or later and MySQL/MariaDB
- PHP extensions: `pdo`, `pdo_mysql`, `mbstring`, `json`, `openssl`
- Apache `mod_rewrite` enabled
- A modern browser and an internet connection for Bootstrap/Leaflet CDN assets and OpenStreetMap tiles

## 3. Installation on Windows / XAMPP

1. Extract the folder `school-bus-system` into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
4. Create/import the database by selecting **Import** and choosing `database/schema.sql`. The script creates/uses `school_bus_db` and recreates its tables. **Importing this schema deletes existing tables with the same names in that database. Back up your database first.**
5. Copy `.env.example` to `.env` in the project root. For a normal XAMPP installation, the defaults are:

   ```ini
   APP_ENV=local
   APP_URL=http://localhost/school-bus-system/public
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=school_bus_db
   DB_USER=root
   DB_PASS=
   ```

6. Seed demo accounts and sample data from Windows CMD:

   ```bat
   cd C:\xampp\htdocs\school-bus-system
   C:\xampp\php\php.exe database\seed.php
   ```

7. Open `http://localhost/school-bus-system/public/`.

> If you install the folder under a different name or path, update `APP_URL` in `.env` to match it.

## 4. Demo accounts

All three demo accounts use the password `Password@123` after the seeder has completed.

| Role | Email |
|---|---|
| Administrator | `admin@ur.ac.rw`, ` |
| Administrator | `niyodunga@gmail.com`, ` |
| Driver | `driver@ur.ac.rw` |
| Student | `alice@ur.ac.rw` |

Change demo passwords before using the application outside a local classroom demonstration. Do not deploy the demo credentials to a public server.

## 5. Main user workflows

### Student
1. Register or sign in.
2. Open **Search Trips**, choose a date and optional route, and review available seats.
3. Select a trip, choose a free seat, and confirm the booking.
4. Review or cancel a booking from **My Bookings**.
5. Open **Track Bus** to view the latest location for a bus on a confirmed booking.

### Driver
1. Sign in with the driver account.
2. Open the driver dashboard to see the assigned bus and today's trips.
3. Open **Broadcast Location** and submit a manual GPS coordinate or use the demo simulation.

### Administrator
1. Sign in with the administrator account.
2. Manage routes, buses, users and trips.
3. Monitor bus locations and open reports / CSV export.

## 6. Project structure

```text
school-bus-system/
├── app/
│   ├── config/       # Environment configuration and PDO connection
│   ├── controllers/  # HTTP request handling
│   ├── core/         # Auth, CSRF, validation, response, security helpers
│   ├── middleware/   # Authentication and role checks
│   ├── models/       # Database access and domain operations
│   ├── Services/     # Reusable application use cases
│   └── routes/       # Route table
├── database/        # MySQL schema and demo seeder
├── docs/            # Architecture, ERD, security and SPMS day mapping
├── public/          # Web document root, front controller and assets
├── storage/logs/    # Application logs (not for public access)
├── tests/           # Manual test plans and regression checklist
├── views/            # HTML/PHP presentation templates
├── .env.example
└── README.md
```

## 7. Security notes

- Passwords are stored using PHP `password_hash()` and checked with `password_verify()`.
- Database operations use PDO prepared statements.
- POST forms use CSRF tokens; login rotates the session ID and CSRF token.
- User input is validated on the server and output is escaped in PHP templates.
- Role middleware protects student, driver and administrator pages.
- The tracking JSON endpoint checks the caller's role and restricts students/drivers to buses they are permitted to view.
- GPS latitude, longitude and speed are range-checked before insertion.
- Keep `.env`, SQL files and logs outside the public document root. Never upload `.env` to a public repository.

This is a teaching project. Review HTTPS, rate limiting, audit logging, backup policy, privacy consent and production server configuration before any real-world deployment.

## 8. Verification

Use `tests/TEST_PLAN.md` and `tests/REGRESSION_CHECKLIST.md`. PHP syntax can be checked from Windows CMD with:

```bat
for /r %f in (*.php) do @C:\xampp\php\php.exe -l "%f"
```

Run the tests in a browser with Apache and MySQL running. A successful PHP syntax check alone does not prove that database queries, permissions, maps or all workflows work at runtime.

## 9. Course alignment

See `docs/SPMS_DAY1_TO_DAY10_MAPPING.md` for a day-by-day mapping between the supplied SPMS Web Programming materials and this School Bus application. See `docs/ARCHITECTURE.md`, `docs/ERD.md` and `docs/SECURITY.md` for technical detail.
