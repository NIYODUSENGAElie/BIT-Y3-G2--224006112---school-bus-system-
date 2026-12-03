# Security Controls and Review Notes

## Controls in this project

1. **Authentication:** passwords are hashed with `password_hash()` and verified with `password_verify()`.
2. **Session protection:** the session cookie is HttpOnly and SameSite=Lax; the session ID is regenerated after login/logout.
3. **Authorization:** role middleware protects role-specific routes. The tracking API must also authorize the requested bus, not merely rely on the page being protected.
4. **CSRF:** state-changing forms include a session token and validate it on POST.
5. **SQL injection:** use PDO prepared statements for user-controlled values.
6. **Output encoding:** use `e()` / `htmlspecialchars()` when inserting untrusted text into HTML.
7. **Validation:** validate on the server even if the browser also validates fields.
8. **Configuration:** `.env` contains local configuration and must not be committed or exposed.
9. **Errors:** log technical details server-side; do not display stack traces in production.
10. **GPS validation:** latitude must be -90..90, longitude -180..180, and speed must be non-negative and within a reasonable bound.

## Before real deployment

- Set `APP_ENV=production`, use HTTPS and a strong database account with least-privilege permissions.
- Change all demo passwords and disable/remove demo accounts.
- Store secrets outside the web root and restrict file permissions.
- Configure backups, log rotation, monitoring, rate limiting and security updates.
- Obtain appropriate consent and define retention rules for driver/student location data.
- Review all authorization rules and test them using separate student, driver and admin accounts.
