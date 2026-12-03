# Booking Test Cases

1. Login as a student and open Search Trips.
2. Change route/date and confirm the asynchronous search refreshes results without a full page navigation.
3. Type part of a route name or bus plate in Quick Filter and confirm the visible results update.
4. Open a trip with free seats and select one seat. Confirm the selected state and seat number update.
5. Submit without selecting a seat. Expect browser-side feedback; server must reject seat number 0 if a request is manually sent.
6. Confirm a valid booking. Expect a unique reference and a row in `bookings`.
7. Attempt a duplicate active booking for the same trip/user. Expect rejection.
8. Attempt to book a seat already taken by another student. Expect rejection.
9. Cancel an owned confirmed booking. Expect status `cancelled` and the seat becomes available.
10. Try to cancel another student's booking. Expect rejection.
11. Try to book a seat number above bus capacity. Expect rejection.
12. Verify refresh after POST does not create a duplicate booking (Post-Redirect-Get).
