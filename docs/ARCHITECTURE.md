# Application Architecture

## Three-tier request flow

```text
Browser (HTML, CSS, JavaScript)
        |
        | HTTP GET / POST
        v
Apache + public/index.php (front controller)
        |
        v
app/routes/web.php -> Controller -> Core / Middleware
        |
        v
Model (PDO prepared statements)
        |
        v
MySQL / MariaDB
        |
        v
Controller -> PHP View -> HTML response
```

## Layer responsibilities

- **Presentation layer:** `views/` and `public/assets/` render pages and handle browser interactions.
- **Routing / entry layer:** `public/index.php` resolves the request and dispatches a route from `app/routes/web.php`.
- **Controller layer:** `app/controllers/` handles HTTP input, role checks, validation, calls models and chooses a response.
- **Data layer:** `app/models/` encapsulates entity persistence using the shared PDO connection; `app/Services/` contains reusable use-case logic such as the namespaced `App\Services\TripSearchService` shared by HTML and JSON endpoints.
- **Cross-cutting support:** `app/core/` contains authentication, CSRF, validation, flash messages, response helpers, security headers and error handling. `app/middleware/` checks login and roles.
- **Configuration:** `app/config/` loads environment settings and creates the PDO connection.

## Synchronous and asynchronous flows

Normal page navigation uses an HTTP request followed by a complete HTML response. The live tracking page uses Fetch to request `/api/tracking`, receives JSON, and updates Leaflet markers without replacing the page.

## Design boundaries

Controllers should not render untrusted values without escaping. SQL values must be bound through prepared statements. Views should focus on presentation rather than running complex queries. New business rules should be placed in models or a dedicated service class when the rule is reused by multiple controllers.
