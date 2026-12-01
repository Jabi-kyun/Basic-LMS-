<?php
// Ensure session is started before checking
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../config/session.php';
}

/**
 * Enforces Role-Based Access Control (RBAC)
 * @param array $allowed_roles Array of roles permitted to access this page
 */
function requireRole(array $allowed_roles): void {
    // 1. Check if user is authenticated at all
    if (!isset($_SESSION['user_id'])) {
        header("Location: /lms-project/public/login.php");
        exit;
    }

    // 2. Check if user's role is in the allowed list
    if (!in_array($_SESSION['user_role'], $allowed_roles, true)) {
        http_response_code(403); // Forbidden
        die("<h1>403 Forbidden</h1><p>You do not have permission to access this resource.</p>");
    }
}

/**
 * Generates a CSRF token and stores it in the session
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates the submitted CSRF token
 */
function validateCsrfToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}