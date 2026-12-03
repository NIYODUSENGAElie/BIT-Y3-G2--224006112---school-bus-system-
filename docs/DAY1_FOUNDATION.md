# Day 1 — Introduction to Client/Server Computing and Web Programming

## Application example

The School Bus Tracking & Booking System is a dynamic web application. A student uses a browser (client) to search for a bus trip. The browser sends an HTTP request to Apache. PHP processes the request, reads or writes data through PDO, and MySQL stores persistent records. PHP returns an HTML page or JSON response to the browser.

## Client and server responsibilities

- **Client:** displays HTML/CSS, runs JavaScript, collects user input, sends HTTP requests and renders responses.
- **Web/application server:** receives requests, runs PHP, validates input, enforces roles, executes business rules and generates responses.
- **Database server:** stores users, routes, buses, trips, bookings and location history.

## Static and dynamic pages

A static page is served as a fixed document. A dynamic page is generated using request data, session state and database records. This system is dynamic because the available trips, seats, bookings, user dashboards and bus locations change as database data changes.

## HTTP examples used in the system

- `GET /student/search` displays trip search results.
- `POST /login` submits login credentials.
- `POST /student/book/{id}` creates a booking.
- `POST /student/bookings/{id}/cancel` cancels a booking.
- `GET /api/tracking?bus_id=...` returns JSON location data.

## Two-tier and three-tier architecture

The browser-to-server view can be described as a two-tier client/server interaction. The application itself uses three logical tiers: browser/presentation, PHP application/business logic, and MySQL data storage. See `ARCHITECTURE.md` for the request-flow diagram.
