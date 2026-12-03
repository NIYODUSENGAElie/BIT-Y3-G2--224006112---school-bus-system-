# Regression Test Record

Mark each item only after testing it in the browser against the local database.

| Test ID | Pass / Fail | Notes / screenshot filename |
|---|---|---|
| T01–T06 Authentication and access | | |
| T07–T08 Search and Fetch updates | | |
| T09–T14 Booking and cancellation | | |
| T15–T17 Driver and GPS validation | | |
| T18–T20 Tracking API and map | | |
| T21–T24 Administrator CRUD | | |
| T25 Reports and CSV | | |
| T26–T28 Security checks | | |
| T29 Session / CSRF regression | | |
| T30 Responsive layout | | |

## PHP syntax check

Windows CMD (run from the project root):

```bat
for /r %f in (*.php) do @C:\xampp\php\php.exe -l "%f"
```

## JavaScript syntax check

If Node.js is installed, run from the project root:

```bat
node --check public\assets\js\main.js
node --check public\assets\js\booking.js
node --check public\assets\js\trip-search.js
node --check public\assets\js\tracking.js
```

## Sign-off

- Tester:
- Date:
- PHP version:
- MySQL/MariaDB version:
- Browser:
- Total passed:
- Total failed:
- Outstanding issues:
