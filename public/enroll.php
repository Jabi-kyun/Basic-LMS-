<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Cache-Control: no-store, no-cache, must-revalidate");

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../includes/flash.php'; // Added flash helper

// RBAC: Only students can enroll
requireRole(['student']);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("<h3>Method Not Allowed</h3><p>This page only processes form submissions.</p><a href='dashboard.php'>&larr; Back to Dashboard</a>");
}

// Validate CSRF Token
if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlashMessage('error', 'Invalid security token.');
    header("Location: dashboard.php");
    exit;
}

// Input Validation: Sanitize and normalize course code
$courseCode = strtoupper(trim($_POST['course_code'] ?? ''));
if (empty($courseCode) || strlen($courseCode) > 20) {
    setFlashMessage('error', 'Invalid course code format.');
    header("Location: dashboard.php");
    exit;
}

try {
    // Look up course by code (prevents IDOR / enumeration)
    $stmt = $pdo->prepare("SELECT id FROM courses WHERE course_code = ?");
    $stmt->execute([$courseCode]);
    $course = $stmt->fetch();

    if (!$course) {
        setFlashMessage('error', "Course not found. Please check the code and try again.");
        header("Location: dashboard.php");
        exit;
    }

    $auth = new Auth($pdo);
    $auth->enrollStudent($_SESSION['user_id'], $course['id']);

    setFlashMessage('success', "Successfully enrolled in the course!");
    header("Location: dashboard.php");
    exit;
} catch (Exception $e) {
    setFlashMessage('error', $e->getMessage());
    header("Location: dashboard.php");
    exit;
}
?>