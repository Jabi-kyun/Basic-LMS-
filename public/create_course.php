<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole(['teacher']);

$message = "";
$error = "";
$title = "";
$description = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? ''))
        die("Invalid security request.");
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title))
        $error = "Course title is required.";
    elseif (strlen($title) > 100)
        $error = "Course title must be under 100 characters.";
    elseif (strlen($description) > 5000)
        $error = "Description must be under 5000 characters.";
    else {
        try {
            $courseCode = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
            $stmt = $pdo->prepare("INSERT INTO courses (title, description, teacher_id, course_code) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $_SESSION['user_id'], $courseCode]);
            $message = "Course created successfully! Share this code with students: " . htmlspecialchars($courseCode);
            $title = "";
            $description = "";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Failed to create course. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course - Mini LMS</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 95%;
            max-width: 900px;
            margin: 30px auto;
            flex: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        h2 {
            color: #2c3e50;
            margin: 0;
        }

        .back-link {
            color: #95a5a6;
            text-decoration: none;
            font-size: 0.9em;
        }

        .back-link:hover {
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: bold;
            font-size: 0.9em;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1em;
            font-family: inherit;
        }

        input:focus,
        textarea:focus {
            border-color: #3498db;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn {
            padding: 12px 24px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #34495e;
        }

        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 0.9em;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .char-count {
            font-size: 0.8em;
            color: #95a5a6;
            margin-top: 5px;
            text-align: right;
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="header">
            <h2>Create New Course</h2>
            <a href="dashboard.php" class="back-link">&larr; Back to Dashboard</a>
        </div>
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="POST" action="create_course.php">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="form-group">
                <label for="title">Course Title</label>
                <input type="text" id="title" name="title" maxlength="100"
                    value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="e.g., Introduction to Web Development" required>
                <div class="char-count">Max 100 characters</div>
            </div>
            <div class="form-group">
                <label for="description">Course Description</label>
                <textarea id="description" name="description" maxlength="5000"
                    placeholder="Describe the course objectives, syllabus, and requirements..."><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                <div class="char-count">Max 5000 characters</div>
            </div>
            <button type="submit" class="btn">Create Course</button>
        </form>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>