# Authentication Test Cases

1. Register with valid name, email, phone and matching password confirmation. Expect account creation and redirect to login.
2. Register with malformed email, short password or mismatched confirmation. Expect server-side validation errors.
3. Submit an already registered email. Expect duplicate-email message and no duplicate row.
4. Confirm that a failed registration does not repopulate password fields or retain passwords in session old-input values.
5. Login with a valid account for each role. Expect role-specific dashboard.
6. Login with wrong password. Expect generic invalid-credentials response.
7. Deactivate a user as admin and try to log in as that user. Expect access denied.
8. Submit login/register/logout without a valid CSRF token. Expect HTTP 403.
9. Logout and log in again. Expect session ID and CSRF token rotation.
10. Try to open a role-protected page as another role. Expect HTTP 403 or safe login redirect.
