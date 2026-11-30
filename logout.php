<?php
require_once __DIR__ . '/includes/functions.php';

// Logout only works via POST with a valid CSRF token, so other sites cannot log a user out silently.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
    redirect(is_logged_in() ? 'dashboard.php' : 'index.php');
}

$_SESSION = [];                                   // clear all session data
if (ini_get('session.use_cookies')) {             // delete the session cookie in the browser
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();                                // destroy the session on the server

session_start();                                  // fresh session just to show the message
session_regenerate_id(true);
flash('success', 'You have been logged out securely.');
redirect('login.php');
