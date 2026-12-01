<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole(['student', 'teacher']);

$courseId = (int) ($_GET['id'] ?? 0);
if ($courseId <= 0)
    die("Invalid course ID. <a href='dashboard.php'>Back to Dashboard</a>");

$stmt = $pdo->prepare("SELECT c.*, u.email as teacher_email FROM courses c JOIN users u ON c.teacher_id = u.id WHERE c.id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch();
if (!$course)
    die("Course not found. <a href='dashboard.php'>Back to Dashboard</a>");

$isEnrolled = false;
if ($_SESSION['user_role'] === 'student') {
    $stmt = $pdo->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$_SESSION['user_id'], $courseId]);
    $isEnrolled = (bool) $stmt->fetch();
}

$stmt = $pdo->prepare("SELECT * FROM course_materials WHERE course_id = ? ORDER BY FIELD(material_type, 'lecture', 'reading', 'assignment'), uploaded_at DESC");
$stmt->execute([$courseId]);
$materials = $stmt->fetchAll();
$uploadMsg = $_GET['upload'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($course['title']); ?> - Details</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            flex: 1;
            width: 95%;
        }

        h1 {
            color: #2c3e50;
        }

        .meta {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .description {
            line-height: 1.6;
            margin-bottom: 30px;
            background: #fafafa;
            padding: 15px;
            border-radius: 4px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #34495e;
        }

        .btn-back {
            background: #95a5a6;
            margin-right: 10px;
        }

        .btn-view {
            padding: 6px 14px;
            font-size: 0.85em;
            background: #3498db;
        }

        .btn-view:hover {
            background: #2980b9;
        }

        .success {
            color: #2ecc71;
            font-weight: bold;
            font-size: 1.1em;
            vertical-align: middle;
        }

        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .section-divider {
            border-top: 1px solid #eee;
            margin-top: 30px;
            padding-top: 20px;
        }

        .material-list {
            list-style: none;
            padding: 0;
        }

        .material-item {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .material-name {
            font-weight: bold;
            color: #2c3e50;
            word-break: break-word;
        }

        .material-info {
            font-size: 0.85em;
            color: #7f8c8d;
            margin-top: 4px;
        }

        .activity-text {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border-left: 3px solid #3498db;
            margin-top: 5px;
            font-size: 0.95em;
            color: #34495e;
            white-space: pre-wrap;
        }

        input[type="text"],
        input[type="url"],
        input[type="file"],
        input[type="datetime-local"],
        select,
        textarea {
            margin-bottom: 10px;
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        .helper-text {
            font-size: 0.8em;
            color: #95a5a6;
            margin-top: 5px;
        }

        h4.category-title {
            color: #2c3e50;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 1em;
        }

        .hidden {
            display: none;
        }

        @media (min-width: 900px) {
            .material-list {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .material-item {
                border: 1px solid #eee;
                border-radius: 8px;
            }
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <h1><?php echo htmlspecialchars($course['title']); ?></h1>
        <p class="meta">Instructor: <?php echo htmlspecialchars($course['teacher_email']); ?></p>

        <?php if ($uploadMsg === 'success'): ?>
            <div class="alert alert-success">Resource added successfully!</div>
        <?php elseif ($uploadMsg === 'error'): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['msg'] ?? 'Failed to add resource.'); ?></div>
        <?php endif; ?>

        <div class="description">
            <h3>Course Description</h3>
            <?php echo nl2br(htmlspecialchars($course['description'])); ?>
        </div>

        <?php if ($_SESSION['user_role'] === 'teacher' && (int) $course['teacher_id'] === (int) $_SESSION['user_id']): ?>
            <div class="section-divider">
                <h3>Add Course Resource</h3>
                <form method="POST" action="upload_material.php" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <input type="hidden" name="course_id" value="<?php echo $courseId; ?>">
                    <label style="font-size:0.9em; font-weight:bold; color:#34495e;">Category:</label>
                    <select name="material_type" required>
                        <option value="lecture">📚 Lecture</option>
                        <option value="reading">📖 Reading</option>
                        <option value="assignment">📝 Assignment</option>
                    </select>
                    <label
                        style="font-size:0.9em; font-weight:bold; color:#34495e; margin-top:10px; display:block;">Resource
                        Type:</label>
                    <select name="resource_format" id="resource_format" required onchange="toggleResourceFields()">
                        <option value="file">📁 File Upload</option>
                        <option value="link">🔗 External Link</option>
                        <option value="activity">📋 Text Activity / Instructions</option>
                    </select>
                    <div id="file_field">
                        <label
                            style="font-size:0.9em; font-weight:bold; color:#34495e; margin-top:10px; display:block;">Select
                            File:</label>
                        <input type="file" name="material" accept=".pdf,.txt,.doc,.docx">
                        <p class="helper-text">Allowed: PDF, TXT, DOC, DOCX (Max 5MB)</p>
                    </div>
                    <div id="link_field" class="hidden">
                        <label style="font-size:0.9em; font-weight:bold; color:#34495e; margin-top:10px; display:block;">URL
                            Link:</label>
                        <input type="url" name="resource_link" placeholder="https://example.com/resource">
                        <p class="helper-text">Must start with http:// or https://</p>
                    </div>
                    <div id="activity_field" class="hidden">
                        <label
                            style="font-size:0.9em; font-weight:bold; color:#34495e; margin-top:10px; display:block;">Activity
                            Instructions:</label>
                        <textarea name="resource_text"
                            placeholder="Enter the instructions or details for this activity..."></textarea>
                    </div>
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed #ddd;">
                        <label style="font-size:0.9em; font-weight:bold; color:#34495e; display:block;">Optional Due Date
                            (For Assignments):</label>
                        <input type="datetime-local" name="due_date" style="width: auto;">
                        <p class="helper-text">Leave blank if no deadline applies.</p>
                    </div>
                    <button type="submit" class="btn" style="margin-top: 10px;">Add Resource</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (!empty($materials)): ?>
            <div class="section-divider">
                <h3>Course Resources</h3>
                <?php
                $types = ['lecture' => ['icon' => '📚', 'label' => 'Lectures'], 'reading' => ['icon' => '📖', 'label' => 'Readings'], 'assignment' => ['icon' => '📝', 'label' => 'Assignments']];
                foreach ($types as $typeKey => $typeInfo):
                    $filtered = array_filter($materials, fn($m) => $m['material_type'] === $typeKey);
                    if (empty($filtered))
                        continue;
                    ?>
                    <h4 class="category-title"><?php echo $typeInfo['icon']; ?>         <?php echo $typeInfo['label']; ?></h4>
                    <ul class="material-list">
                        <?php foreach ($filtered as $mat): ?>
                            <li class="material-item">
                                <div style="flex: 1;">
                                    <div class="material-name">
                                        <?php if ($mat['resource_format'] === 'link'): ?>🔗
                                            <?php echo htmlspecialchars($mat['original_filename']); ?>
                                        <?php elseif ($mat['resource_format'] === 'activity'): ?>📋
                                            <?php echo htmlspecialchars($mat['original_filename']); ?>
                                        <?php else: ?>📄 <?php echo htmlspecialchars($mat['original_filename']); ?><?php endif; ?>
                                    </div>
                                    <?php if ($mat['resource_format'] === 'activity'): ?>
                                        <div class="activity-text"><?php echo nl2br(htmlspecialchars($mat['resource_content'])); ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="material-info">
                                            <?php if ($mat['resource_format'] === 'file'): ?>                    <?php echo round($mat['file_size'] / 1024, 1); ?>
                                                KB • <?php endif; ?>
                                            <?php echo htmlspecialchars($mat['uploaded_at']); ?>
                                            <?php if (!empty($mat['due_date'])): ?>
                                                <br><span style="color: #e74c3c; font-weight: bold; font-size: 0.9em;">⏰ Due:
                                                    <?php echo date('M j, Y \a\t g:i A', strtotime($mat['due_date'])); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div style="display:flex; gap:8px; align-items:center;">
                                    <?php if ($mat['resource_format'] === 'file'): ?>
                                        <a href="download_material.php?id=<?php echo (int) $mat['id']; ?>" class="btn btn-view">⬇️
                                            View</a>
                                    <?php elseif ($mat['resource_format'] === 'link'): ?>
                                        <a href="<?php echo htmlspecialchars($mat['resource_content']); ?>" target="_blank"
                                            rel="noopener noreferrer" class="btn btn-view">🔗 Open</a>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="section-divider">
                <p class="helper-text">No resources have been posted yet.</p>
            </div>
        <?php endif; ?>

        <div style="margin-top: 30px;">
            <a href="dashboard.php" class="btn btn-back">&larr; Back to Dashboard</a>
            <?php if ($_SESSION['user_role'] === 'student'): ?>
                <?php if ($isEnrolled): ?>
                    <span class="success">✓ You are enrolled in this course</span>
                <?php else: ?>
                    <form method="POST" action="enroll.php" style="display:inline; margin-left: 10px;">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="course_code" value="<?php echo htmlspecialchars($course['course_code']); ?>">
                        <button type="submit" class="btn">Enroll Now</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function toggleResourceFields() {
            const format = document.getElementById('resource_format').value;
            document.getElementById('file_field').classList.toggle('hidden', format !== 'file');
            document.getElementById('link_field').classList.toggle('hidden', format !== 'link');
            document.getElementById('activity_field').classList.toggle('hidden', format !== 'activity');
            document.querySelector('input[name="material"]').required = (format === 'file');
            document.querySelector('input[name="resource_link"]').required = (format === 'link');
            document.querySelector('textarea[name="resource_text"]').required = (format === 'activity');
        }
        toggleResourceFields();
    </script>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>