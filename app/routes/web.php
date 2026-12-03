<?php
declare(strict_types=1);

return [
    [ 'GET',  '/',                  'home' ],

    // ---------- Auth ----------
    [ 'GET',  '/login',             'AuthController@showLogin' ],
    [ 'POST', '/login',             'AuthController@login' ],
    [ 'GET',  '/register',          'AuthController@showRegister' ],
    [ 'POST', '/register',          'AuthController@register' ],
    [ 'POST', '/logout',            'AuthController@logout' ],

    // ---------- Role dashboards ----------
    [ 'GET',  '/admin/dashboard',   'AdminController@dashboard' ],
    [ 'GET',  '/student/dashboard', 'StudentController@dashboard' ],
    [ 'GET',  '/driver/dashboard',  'DriverController@dashboard' ],

    // ---------- Admin: Routes ----------
    [ 'GET',  '/admin/routes',              'RouteController@index' ],
    [ 'GET',  '/admin/routes/create',       'RouteController@create' ],
    [ 'POST', '/admin/routes',              'RouteController@store' ],
    [ 'GET',  '/admin/routes/{id}/edit',    'RouteController@edit' ],
    [ 'POST', '/admin/routes/{id}/update',  'RouteController@update' ],
    [ 'POST', '/admin/routes/{id}/delete',  'RouteController@destroy' ],

    // ---------- Admin: Buses ----------
    [ 'GET',  '/admin/buses',               'BusController@index' ],
    [ 'GET',  '/admin/buses/create',        'BusController@create' ],
    [ 'POST', '/admin/buses',               'BusController@store' ],
    [ 'GET',  '/admin/buses/{id}/edit',     'BusController@edit' ],
    [ 'POST', '/admin/buses/{id}/update',   'BusController@update' ],
    [ 'POST', '/admin/buses/{id}/delete',   'BusController@destroy' ],

    // ---------- Admin: Users ----------
    [ 'GET',  '/admin/users',               'UserController@index' ],
    [ 'GET',  '/admin/users/create',        'UserController@create' ],
    [ 'POST', '/admin/users',               'UserController@store' ],
    [ 'GET',  '/admin/users/{id}/edit',     'UserController@edit' ],
    [ 'POST', '/admin/users/{id}/update',   'UserController@update' ],
    [ 'POST', '/admin/users/{id}/toggle',   'UserController@toggle' ],
    [ 'POST', '/admin/users/{id}/delete',   'UserController@destroy' ],

    // ---------- Admin: Trips ----------
    [ 'GET',  '/admin/trips',               'TripController@index' ],
    [ 'GET',  '/admin/trips/create',        'TripController@create' ],
    [ 'POST', '/admin/trips',               'TripController@store' ],
    [ 'GET',  '/admin/trips/{id}/edit',     'TripController@edit' ],
    [ 'POST', '/admin/trips/{id}/update',   'TripController@update' ],
    [ 'POST', '/admin/trips/{id}/delete',   'TripController@destroy' ],

    // ---------- Student: Search & Booking ----------
    [ 'GET',  '/student/search',                'BookingController@search' ],
    [ 'GET',  '/student/book/{id}',             'BookingController@bookForm' ],
    [ 'POST', '/student/book/{id}',             'BookingController@store' ],
    [ 'GET',  '/student/bookings',              'BookingController@myBookings' ],
    [ 'POST', '/student/bookings/{id}/cancel',  'BookingController@cancel' ],
    
    // ---------- Student & Admin: Tracking ----------
    [ 'GET',  '/student/tracking',              'TrackingController@studentMap' ],
    [ 'GET',  '/admin/tracking',                'TrackingController@adminMap' ],

    // ---------- Driver: Tracking ----------
    [ 'GET',  '/driver/location',               'DriverController@locationForm' ],
    [ 'POST', '/driver/location',               'DriverController@updateLocation' ],

    // ---------- API Endpoints ----------
    [ 'GET',  '/api/tracking',                  'TrackingController@apiLatest' ],
    [ 'GET',  '/api/trips',                     'BookingController@apiSearch' ],

    // ---------- Admin: Reports ----------
    [ 'GET',  '/admin/reports',                 'ReportController@index' ],
    [ 'GET',  '/admin/reports/export',          'ReportController@exportCsv' ],

];