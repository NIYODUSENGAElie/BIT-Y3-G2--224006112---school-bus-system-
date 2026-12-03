<?php
declare(strict_types=1);

/**
 * Usage at top of a route handler file:
 *   $roles = ['admin'];
 *   require APP_PATH . '/middleware/require_role.php';
 */
if (!Auth::check()) {
    Flash::set('warning', 'Please log in to continue.');
    Response::redirect('login');
}

if (!in_array(Auth::role(), $roles ?? [], true)) {
    Response::abort(403, 'You are not allowed to access this page.');
}