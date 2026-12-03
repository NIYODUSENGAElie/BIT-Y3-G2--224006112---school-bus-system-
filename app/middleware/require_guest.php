<?php
declare(strict_types=1);

// Guests only — logged-in users get bounced to their dashboard
if (Auth::check()) {
    Response::redirect(Auth::homeFor(Auth::role()));
}