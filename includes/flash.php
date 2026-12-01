<?php
// Prevent direct access
if (!defined('SECURE_ACCESS')) {
    // If accessed directly, just exit (we will define this constant in our main files)
    // For simplicity in this project, we'll just rely on session_start being called first.
}

function setFlashMessage($type, $message)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash_message'] = ['type' => $type, 'text' => $message];
}

function getFlashMessage()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['flash_message'])) {
        $msg = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']); // Clear it so it only shows once
        return $msg;
    }
    return null;
}
?>