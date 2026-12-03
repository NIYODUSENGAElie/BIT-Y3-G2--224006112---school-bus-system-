# Bus Tracking Test Cases

1. Login as driver and open Broadcast Location. Confirm only the assigned bus is shown.
2. Submit valid latitude, longitude and speed. Expect a row in `bus_locations`.
3. Submit latitude outside -90..90, longitude outside -180..180, negative speed or speed above 250. Expect server rejection.
4. Use Simulate Movement and confirm a GPS ping is inserted.
5. Login as admin and open Live Bus Tracking. Confirm the latest marker for each active bus is displayed and refreshed by Fetch.
6. Login as student with a confirmed booking and open Track Bus. Confirm the booked bus is selectable and visible.
7. Login as student without a confirmed booking for a bus and request its `bus_id` directly from `/api/tracking`. Expect JSON HTTP 403.
8. Request `/api/tracking` while logged out. Expect JSON HTTP 401.
9. Request tracking as a driver for a bus not assigned to that driver. Expect JSON HTTP 403.
10. Confirm marker popups display bus text safely; server-provided strings are not inserted as raw HTML.
