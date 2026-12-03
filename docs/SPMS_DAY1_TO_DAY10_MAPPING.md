# SPMS Web Programming: Day 1–Day 10 Mapping

This document maps the supplied SPMS course sequence to the existing School Bus Tracking & Booking System. The course's SPMS is a Student Project Management System; this application uses the same web-programming concepts in a school transport domain. It does not claim that school-bus entities are SPMS entities.

## Day 1 — Introduction to Client/Server Computing and Web Programming

**Course concepts:** client/server roles, web applications, static and dynamic pages, HTTP request/response, HTTP methods, browsers, web servers, and two-tier versus three-tier architecture.

**Application evidence:** a browser requests routes from Apache; `public/index.php` is the front controller; PHP controllers and models process the request; PDO communicates with MySQL; PHP views generate HTML. The app is dynamic because user, trip, booking and location data are read from the database. Navigation and forms use GET and POST.

**Files:** `public/index.php`, `app/routes/web.php`, `app/controllers/`, `app/models/`, `views/`, `app/config/db.php`.

## Day 2 — Client-Side Web Programming with HTML, CSS and JavaScript

**Course concepts:** JavaScript fundamentals, variables, data types, expressions, events, client-side validation, DOM manipulation, and client-side benefits/limitations.

**Application evidence:** HTML forms and Bootstrap/CSS provide the interface; JavaScript handles seat selection, user events, alert behavior and map refresh. Browser validation improves usability, while PHP validation remains authoritative because client-side code can be bypassed.

**Files:** `public/assets/js/main.js`, `public/assets/js/booking.js`, `public/assets/js/tracking.js`, `views/student/book.php`, `public/assets/css/style.css`.

## Day 3 — Dynamic HTML and Interactive Web Applications

**Course concepts:** DHTML as HTML + CSS + JavaScript + DOM, event handling, dynamic creation/update/removal of interface elements, and interactive UI behavior.

**Application evidence:** seat buttons are generated from the bus capacity and taken-seat data; clicking a free seat updates the selected state and the DOM without reloading the page. The tracking page updates map markers dynamically when new JSON data arrives. Server-side CRUD forms remain the source of truth for persistent records.

**Files:** `views/student/book.php`, `public/assets/js/booking.js`, `public/assets/js/tracking.js`, `views/admin/`.

## Day 4 — Server-Side Web Programming with PHP

**Course concepts:** server-side execution, PHP request processing, GET/POST, superglobals, server-side validation and dynamic HTML.

**Application evidence:** the front controller reads the request method and URI, routes to a controller, reads `$_GET`/`$_POST`, validates input, calls models and renders PHP views. Login, registration, booking, cancellation, CRUD and GPS update actions are processed on the server.

**Files:** `public/index.php`, `app/controllers/`, `app/core/Validator.php`, `views/auth/`, `views/student/`, `views/admin/`.

## Day 5 — Web Database Design: ER Modelling and Relational Modelling

**Course concepts:** entities, attributes, relationships, primary/foreign keys, relational schemas, and normalization through 1NF, 2NF and 3NF.

**Application evidence:** the database uses `users`, `routes`, `buses`, `trips`, `bookings` and `bus_locations`. Primary and foreign keys model relationships. A booking links one user to one trip and one seat; generated columns and unique indexes prevent duplicate active seat and user-trip bookings.

**Files:** `database/schema.sql`, `docs/ERD.md`, `app/models/`.

## Day 6 — SQL and Relational Data Manipulation

**Course concepts:** CREATE, INSERT, SELECT, WHERE, ORDER BY, UPDATE, DELETE, constraints, joins, aggregate queries and prepared statements.

**Application evidence:** schema DDL creates tables and constraints; the seeder inserts demo data; models/controllers use SELECT, INSERT, UPDATE, DELETE, JOIN, COUNT and prepared statements for application workflows and reports.

**Files:** `database/schema.sql`, `database/seed.php`, `app/models/`, `app/controllers/ReportController.php`.

## Day 7 — Developing the Web Database Application

**Course concepts:** browser-based CRUD, prepared INSERT/UPDATE/DELETE, server validation, preserving feedback, Post-Redirect-Get (PRG), safe deletion and systematic testing.

**Application evidence:** administrators manage routes, buses, users and trips through web forms; students create/cancel bookings; forms use CSRF tokens and server validation; controllers redirect after POST and display flash messages. Database constraints protect relationships and active seat uniqueness.

**Files:** `app/controllers/`, `app/models/`, `app/core/CSRF.php`, `app/core/Flash.php`, `views/admin/`, `views/student/`, `tests/`.

## Day 8 — Multi-Tier Architecture and MVC Refactoring

**Course concepts:** presentation, business and data layers; models, views, controllers and services; front controller; autoloading; incremental refactoring and regression testing.

**Application evidence:** `public/index.php` is the front controller; route definitions map HTTP requests to controllers; controllers coordinate application flow; models contain database operations; views render presentation; core and middleware classes provide shared services. A reusable `App\Services\TripSearchService` demonstrates namespaces and PSR-4 autoloading and is shared by the HTML and JSON trip-search flows. Existing legacy controllers/models remain global classes and are loaded by a backward-compatible class loader; a full namespace migration can be done incrementally without changing observable routes.

**Files:** `public/index.php`, `app/routes/web.php`, `app/controllers/`, `app/models/`, `app/Services/`, `app/core/`, `app/middleware/`, `views/`, `composer.json`.

## Day 9 — Synchronous and Asynchronous Web Application Development

**Course concepts:** synchronous page navigation, AJAX, Fetch API, JSON, promises, async/await, HTTP status codes, loading/error states, debouncing, cancellation and CSRF-safe asynchronous actions.

**Application evidence:** normal navigation and form submissions provide synchronous fallbacks. The bus tracking interface uses Fetch to retrieve JSON and update map markers without a full page reload. The API returns JSON and appropriate HTTP status codes. The browser refreshes tracking data periodically and reports fetch failures in the console/live status.

**Files:** `app/controllers/TrackingController.php`, `app/models/BusLocation.php`, `app/routes/web.php`, `public/assets/js/tracking.js`, `views/student/tracking.php`, `views/admin/tracking.php`.

## Day 10 — Complete Multi-Tier Application, Testing, Security and Deployment

**Course concepts:** integration, manual and regression testing, validation, prepared statements, output escaping, CSRF, error handling, configuration, deployment and demonstration.

**Application evidence:** security helpers, role middleware, CSRF checks, prepared statements, output escaping, environment-based configuration, application logging, schema/seeder, installation guide and test plans are provided. Runtime acceptance tests must still be completed on the target XAMPP installation.

**Files:** `.env.example`, `app/core/`, `app/middleware/`, `app/config/`, `database/`, `docs/SECURITY.md`, `tests/`, `README.md`.

## Important distinction

The Day mapping describes how the existing school-bus application demonstrates the supplied course concepts. Some teaching exercises in the SPMS PDFs use student projects, supervisors and project categories; those SPMS-specific entities are not inserted into this transport application because they do not belong to its requirements.
