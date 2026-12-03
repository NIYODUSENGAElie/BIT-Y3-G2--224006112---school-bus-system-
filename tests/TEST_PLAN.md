# Manual Test Plan (Day 10)

Run with Apache and MySQL started, the schema imported, `.env` configured and the seeder completed.

| ID | Area | Test action | Expected result |
|---|---|---|---|
| T01 | Home | Open `/` while logged out | Home page loads; Login and Register are visible |
| T02 | Registration | Register a new student with valid data | Account is stored; browser redirects to Login with a success message |
| T03 | Validation | Submit registration with invalid email / short password / mismatched confirmation | Server rejects input and shows field errors |
| T04 | Authentication | Login with an incorrect password | Generic invalid-credentials message; no session is created |
| T05 | Authentication | Login as each seeded role | Each role reaches its own dashboard |
| T06 | Authorization | Open `/admin/dashboard` as a student | Access is denied or redirected; admin content is not shown |
| T07 | Student search | Search a date with trips | Matching trips and remaining seat counts are displayed |
| T08 | Live search | Change route/date or type in quick filter | Fetch updates trip results without a full page reload |
| T09 | Booking | Select a free seat and confirm | Booking is stored and a booking reference is shown |
| T10 | Booking validation | Submit without selecting a seat | Browser blocks submission; server also rejects invalid seat number |
| T11 | Seat integrity | Try to book a seat already taken in another session | Server rejects duplicate active seat booking |
| T12 | Duplicate booking | Try to book a second seat on the same trip as the same student | Server rejects duplicate user-trip booking |
| T13 | Cancellation | Cancel an owned confirmed booking | Status becomes cancelled; seat becomes available again |
| T14 | Ownership | Attempt to cancel another student's booking | Operation is rejected |
| T15 | Driver | Login as driver and open assigned bus | Assigned bus and today's trips are displayed |
| T16 | GPS | Submit valid latitude/longitude/speed | Location row is inserted and success message appears |
| T17 | GPS validation | Submit latitude 200 or longitude 300 | Server rejects the coordinates |
| T18 | Tracking API | Call `/api/tracking` while logged out | JSON 401 response |
| T19 | Tracking authorization | Student requests a bus not associated with a confirmed booking | JSON 403 response |
| T20 | Tracking UI | Submit GPS then open the permitted tracking page | Map marker appears/updates when a location exists |
| T21 | Admin CRUD | Create, edit and delete a route | Changes persist; invalid fields are rejected |
| T22 | Admin CRUD | Create, edit and delete a bus | Changes persist; foreign-key constraints are respected |
| T23 | Admin CRUD | Create, edit and deactivate a user | Changes persist; deactivated user cannot log in |
| T24 | Admin CRUD | Create, edit and delete a trip | Changes persist; invalid bus/route values are rejected |
| T25 | Reports | Open reports and export CSV | Summary loads and CSV downloads with expected headings |
| T26 | CSRF | Remove or alter a POST form token | Server rejects the request with 403 |
| T27 | SQL injection | Enter SQL-like strings in search/form fields | Input is treated as data; database structure is unchanged |
| T28 | Output escaping | Enter HTML/script-like text in a permitted text field | Text is displayed as text and does not execute |
| T29 | Regression | Logout and log in again | Session and CSRF token are regenerated; forms continue to work |
| T30 | Responsive UI | Open pages at desktop and mobile widths | Layout remains usable without horizontal page overflow |

Record actual results, date, browser and any error message in `REGRESSION_CHECKLIST.md`.
