<?php
// Start session to get the name
session_start();

// Unset all session variables
$_SESSION = array();

// EXPLICITLY delete the cookie with matching parameters from session.php
// These MUST match ini_set calls in config/session.php exactly
setcookie(
    'LMS_SECURE_SESS',  // Exact session name from session.php
    '',                  // Empty value
    time() - 42000,      // Expired in the past
    '/',                 // Path: root of the site (matches default)
    '',                  // Domain: empty string (matches default)
    false,               // Secure: FALSE (because we are on HTTP localhost)
    true                 // HttpOnly: TRUE (matches session.php)
);

// Destroy server-side session
session_destroy();

// Redirect
header("Location: http://localhost/lms-project/public/login.php");
exit;
?>