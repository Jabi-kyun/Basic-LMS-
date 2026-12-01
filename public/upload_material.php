<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

requireRole(['teacher']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("<h3>Method Not Allowed</h3><p><a href='dashboard.php'>&larr; Back to Dashboard</a>");
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    die("<h3>Security Error</h3><p>Invalid security token.</p><a href='dashboard.php'>&larr; Back to Dashboard</a>");
}

$courseId = (int) ($_POST['course_id'] ?? 0);
if ($courseId <= 0)
    die("<h3>Invalid Request</h3><a href='dashboard.php'>&larr; Back to Dashboard</a>");

$stmt = $pdo->prepare("SELECT id FROM courses WHERE id = ? AND teacher_id = ?");
$stmt->execute([$courseId, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    http_response_code(403);
    die("<h3>Forbidden</h3><p>You do not own this course.</p><a href='dashboard.php'>&larr; Back to Dashboard</a>");
}

$materialType = $_POST['material_type'] ?? 'lecture';
if (!in_array($materialType, ['lecture', 'reading', 'assignment'], true))
    $materialType = 'lecture';

$resourceFormat = $_POST['resource_format'] ?? 'file';
if (!in_array($resourceFormat, ['file', 'link', 'activity'], true))
    $resourceFormat = 'file';

$originalFilename = "Resource";
$fileType = "text/plain";
$fileSize = 0;
$resourceContent = "";

try {
    if ($resourceFormat === 'file') {
        $file = $_FILES['material'] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK)
            throw new Exception("File upload failed.");
        if ($file['size'] > 5 * 1024 * 1024)
            throw new Exception("File too large. Maximum size is 5MB.");

        $allowedTypes = ['application/pdf', 'text/plain', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detectedType = $finfo->file($file['tmp_name']);

        if ($detectedType === 'application/octet-stream') {
            $ext_check = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $extToMime = ['pdf' => 'application/pdf', 'txt' => 'text/plain', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            if (isset($extToMime[$ext_check]))
                $detectedType = $extToMime[$ext_check];
            else
                throw new Exception("Unsafe file extension: ." . htmlspecialchars($ext_check));
        }
        if (!in_array($detectedType, $allowedTypes, true))
            throw new Exception("Invalid file type: " . htmlspecialchars($detectedType));

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $storedName = bin2hex(random_bytes(32)) . '.' . $ext;
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0750, true);

        $destination = $uploadDir . $storedName;
        if (!move_uploaded_file($file['tmp_name'], $destination))
            throw new Exception("Failed to save file.");

        $originalFilename = $file['name'];
        $fileType = $detectedType;
        $fileSize = $file['size'];
        $resourceContent = $storedName;

    } elseif ($resourceFormat === 'link') {
        $url = trim($_POST['resource_link'] ?? '');
        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $url))
            throw new Exception("Invalid URL. Must start with http:// or https://");
        $originalFilename = parse_url($url, PHP_URL_HOST) ?: "External Link";
        $resourceContent = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');

    } elseif ($resourceFormat === 'activity') {
        $text = trim($_POST['resource_text'] ?? '');
        if (empty($text))
            throw new Exception("Activity instructions cannot be empty.");
        $originalFilename = "Group Activity / Instructions";
        $resourceContent = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    // SECURE DUE DATE VALIDATION
    $dueDate = trim($_POST['due_date'] ?? '');
    if (!empty($dueDate)) {
        try {
            $dt = new DateTime($dueDate);
            $dueDate = $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            $dueDate = null; // Fallback if invalid format
        }
    } else {
        $dueDate = null;
    }

    // Insert into database with due_date
    $stmt = $pdo->prepare("INSERT INTO course_materials (course_id, original_filename, stored_filename, file_type, file_size, uploaded_by, material_type, resource_format, resource_content, due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$courseId, $originalFilename, ($resourceFormat === 'file' ? $resourceContent : ''), $fileType, $fileSize, $_SESSION['user_id'], $materialType, $resourceFormat, $resourceContent, $dueDate]);

    header("Location: course_details.php?id=" . $courseId . "&upload=success");
    exit;

} catch (Exception $e) {
    if (isset($destination) && file_exists($destination))
        unlink($destination);
    error_log($e->getMessage());
    header("Location: course_details.php?id=" . $courseId . "&upload=error&msg=" . urlencode($e->getMessage()));
    exit;
}
?>