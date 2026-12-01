<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

// 1. RBAC: Must be logged in
requireRole(['student', 'teacher']);

// 2. Validate File ID
$fileId = (int) ($_GET['id'] ?? 0);
if ($fileId <= 0) {
    http_response_code(400);
    die("Invalid file request.");
}

// 3. Fetch file details and course ownership
$stmt = $pdo->prepare("SELECT m.*, c.teacher_id FROM course_materials m JOIN courses c ON m.course_id = c.id WHERE m.id = ?");
$stmt->execute([$fileId]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    die("File not found.");
}

// 4. AUTHORIZATION CHECK (Crucial for Section 5.6)
$canDownload = false;

if ($_SESSION['user_role'] === 'teacher') {
    // Teachers can only download materials from their own courses
    if ((int) $file['teacher_id'] === (int) $_SESSION['user_id']) {
        $canDownload = true;
    }
} elseif ($_SESSION['user_role'] === 'student') {
    // Students can only download materials from courses they are enrolled in
    $checkEnroll = $pdo->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $checkEnroll->execute([$_SESSION['user_id'], $file['course_id']]);
    if ($checkEnroll->fetch()) {
        $canDownload = true;
    }
}

// 5. Block unauthorized access
if (!$canDownload) {
    http_response_code(403);
    die("<h3>403 Forbidden</h3><p>You do not have permission to access this file.</p><a href='dashboard.php'>Back to Dashboard</a>");
}

// 6. Serve the file securely
$filePath = __DIR__ . '/../uploads/' . $file['stored_filename'];

if (!file_exists($filePath)) {
    http_response_code(404);
    die("File missing from server.");
}

// Send headers to force download/view in browser
header('Content-Description: File Transfer');
header('Content-Type: ' . $file['file_type']);
header('Content-Disposition: inline; filename="' . $file['original_filename'] . '"');
header('Content-Length: ' . $file['file_size']);
header('Cache-Control: must-revalidate');
header('Pragma: public');

// Clear output buffer and read file
ob_clean();
flush();
readfile($filePath);
exit;
?>