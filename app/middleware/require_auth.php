<?php
declare(strict_types=1);

// Logged-in only
if (!Auth::check()) {
    Flash::set('warning', 'Please log in to continue.');
    Response::redirect('login');
}