<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
requireRole(['student', 'teacher']);

$nameStmt = $pdo->prepare("SELECT full_name, profile_picture FROM users WHERE id = ?");
$nameStmt->execute([$_SESSION['user_id']]);
$userRow = $nameStmt->fetch();
$displayName = $userRow['full_name'] ? $userRow['full_name'] : $_SESSION['user_email'];
$profilePic = $userRow['profile_picture'] ?? null;

$courses = [];
if ($_SESSION['user_role'] === 'teacher') {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE teacher_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $courses = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Mini LMS</title>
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
            margin-top: 0;
        }

        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
        }

        .role-teacher {
            background: #3498db;
        }

        .role-student {
            background: #2ecc71;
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

        .course-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .course-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .course-title {
            font-size: 1.1em;
            font-weight: bold;
            color: #2c3e50;
        }

        .course-title a {
            color: #2c3e50;
            text-decoration: none;
        }

        .course-title a:hover {
            text-decoration: underline;
        }

        .course-meta {
            font-size: 0.85em;
            color: #7f8c8d;
            margin-top: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #95a5a6;
        }

        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .user-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .avatar-large {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            background: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6em;
            font-weight: bold;
            overflow: hidden;
            flex-shrink: 0;
        }

        .avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-header h1 {
            margin: 0;
            font-size: 1.5em;
        }

        @media (min-width: 900px) {
            .course-list {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }

            .course-item {
                border: 1px solid #eee;
                border-radius: 8px;
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="user-header">
            <?php if ($profilePic && file_exists(__DIR__ . '/../uploads/profiles/' . $profilePic)): ?>
                <div class="avatar-large"><img src="../uploads/profiles/<?php echo htmlspecialchars($profilePic); ?>"
                        alt="Profile"></div>
            <?php else: ?>
                <div class="avatar-large"><?php echo strtoupper(substr($displayName, 0, 1)); ?></div>
            <?php endif; ?>
            <div>
                <h1>Welcome, <?php echo htmlspecialchars($displayName); ?>!</h1>
                <span
                    class="role-badge role-<?php echo htmlspecialchars($_SESSION['user_role']); ?>"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span>
            </div>
        </div>

        <?php if ($_SESSION['user_role'] === 'teacher'): ?>
            <div style="margin: 20px 0; padding: 15px; background: #ecf0f1; border-radius: 6px;">
                <a href="create_course.php" class="btn">+ Create New Course</a>
            </div>
            <h2>Your Courses</h2>
            <?php if (empty($courses)): ?>
                <div class="empty-state">You haven't created any courses yet.</div>
            <?php else: ?>
                <ul class="course-list">
                    <?php foreach ($courses as $course): ?>
                        <li class="course-item">
                            <div class="course-title"><a
                                    href="course_details.php?id=<?php echo (int) $course['id']; ?>"><?php echo htmlspecialchars($course['title']); ?></a>
                            </div>
                            <div class="course-meta">Code: <strong><?php echo htmlspecialchars($course['course_code']); ?></strong>
                            </div>
                            <div class="course-meta"><?php echo htmlspecialchars($course['description']); ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        <?php elseif ($_SESSION['user_role'] === 'student'): ?>
            <?php
            $flash = getFlashMessage();
            if ($flash):
                $alertClass = ($flash['type'] === 'error') ? 'alert-danger' : 'alert-success';
                ?>
                <div class="alert <?php echo $alertClass; ?>"><?php echo htmlspecialchars($flash['text']); ?></div>
            <?php endif; ?>

            <h2>Enroll in a Course</h2>
            <p style="color: #7f8c8d;">Enter the unique course code provided by your teacher.</p>
            <form method="POST" action="enroll.php"
                style="display: flex; gap: 10px; max-width: 400px; margin-bottom: 30px;">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="text" name="course_code" placeholder="e.g., A3F9B2"
                    style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 1em; text-transform: uppercase;"
                    required maxlength="20">
                <button type="submit" class="btn">Join Course</button>
            </form>

            <h2>Your Enrolled Courses</h2>
            <?php
            $stmt = $pdo->prepare("SELECT c.*, u.email as teacher_email FROM courses c JOIN enrollments e ON c.id = e.course_id JOIN users u ON c.teacher_id = u.id WHERE e.user_id = ? ORDER BY c.created_at DESC");
            $stmt->execute([$_SESSION['user_id']]);
            $enrolledCourses = $stmt->fetchAll();
            ?>
            <?php if (empty($enrolledCourses)): ?>
                <div class="empty-state">You are not enrolled in any courses yet.</div>
            <?php else: ?>
                <ul class="course-list">
                    <?php foreach ($enrolledCourses as $course): ?>
                        <li class="course-item">
                            <div class="course-title"><a
                                    href="course_details.php?id=<?php echo (int) $course['id']; ?>"><?php echo htmlspecialchars($course['title']); ?></a>
                            </div>
                            <div class="course-meta">Instructor: <?php echo htmlspecialchars($course['teacher_email']); ?></div>
                            <div class="course-meta">Code: <strong><?php echo htmlspecialchars($course['course_code']); ?></strong>
                            </div>
                            <span style="color:#2ecc71;font-weight:bold;margin-top:8px;display:inline-block;">✓ Enrolled</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>