# Build Verification Notes

## Checks completed while preparing this archive

- All PHP source files passed `php -l` syntax checks.
- All JavaScript source files passed `node --check` syntax checks.
- `composer.json` parsed as valid JSON.
- The archive does not include a local `.env`, application log contents or the legacy admin password reset helper.
- The SQL schema and PHP seeder were reviewed together; the seeder generates password hashes at runtime instead of relying on a placeholder hash in SQL.

## Checks still required on the user's XAMPP installation

This build environment does not have the user's MySQL/MariaDB service or XAMPP browser setup. Therefore database import, login, CRUD, booking concurrency, map tile loading and full browser workflows have not been certified here. Run every test in `tests/TEST_PLAN.md` and record the results in `tests/REGRESSION_CHECKLIST.md` after installing the archive locally.
