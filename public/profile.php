<?php
define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$message = "";
$error = "";
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? ''))
        die("Invalid security token.");
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    if (empty($fullName) || empty($email))
        $error = "Name and Email are required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $error = "Invalid email format.";
    else {
        try {
            $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $checkEmail->execute([$email, $userId]);
            if ($checkEmail->fetch())
                throw new Exception("Email is already in use by another account.");

            $profilePicPath = $user['profile_picture'];
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['profile_pic'];
                if ($file['size'] > 2 * 1024 * 1024)
                    throw new Exception("Image too large. Maximum size is 2MB.");
                $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $detectedMime = $finfo->file($file['tmp_name']);
                if (!in_array($detectedMime, $allowedMimes, true))
                    throw new Exception("Invalid image type. Only JPG, PNG, and GIF allowed.");

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFilename = bin2hex(random_bytes(16)) . '.' . $ext;
                $uploadDir = __DIR__ . '/../uploads/profiles/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0750, true);
                $destination = $uploadDir . $newFilename;
                if (!move_uploaded_file($file['tmp_name'], $destination))
                    throw new Exception("Failed to save image.");
                if ($profilePicPath && file_exists($uploadDir . $profilePicPath))
                    unlink($uploadDir . $profilePicPath);
                $profilePicPath = $newFilename;
            }

            $sql = "UPDATE users SET full_name = ?, email = ?, profile_picture = ?";
            $params = [$fullName, $email, $profilePicPath];
            if (!empty($newPassword)) {
                if (strlen($newPassword) < 6)
                    throw new Exception("Password must be at least 6 characters.");
                $hash = password_hash($newPassword, PASSWORD_BCRYPT);
                $sql .= ", password_hash = ?";
                $params[] = $hash;
            }
            $sql .= " WHERE id = ?";
            $params[] = $userId;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            $_SESSION['user_email'] = $email;
            $message = "Profile updated successfully!";
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Profile - Mini LMS</title>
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
            max-width: 800px;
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

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            background: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
            font-weight: bold;
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
        input[type="email"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn {
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #34495e;
        }

        .btn-back {
            background: #95a5a6;
            margin-right: 10px;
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

        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
        }

        .role-teacher {
            background: #3498db;
        }

        .role-student {
            background: #2ecc71;
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h1>My Profile</h1>
            <a href="dashboard.php" class="btn btn-back">&larr; Back</a>
        </div>
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <div class="profile-header">
            <?php if (!empty($user['profile_picture']) && file_exists(__DIR__ . '/../uploads/profiles/' . $user['profile_picture'])): ?>
                <img src="../uploads/profiles/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile"
                    class="avatar">
            <?php else: ?>
                <div class="avatar"><?php echo strtoupper(substr($user['full_name'] ?: $user['email'], 0, 1)); ?></div>
            <?php endif; ?>
            <div>
                <h2 style="margin:0; font-size:1.2em;"><?php echo htmlspecialchars($user['full_name'] ?: 'User'); ?>
                </h2>
                <span
                    class="role-badge role-<?php echo htmlspecialchars($user['role']); ?>"><?php echo htmlspecialchars($user['role']); ?></span>
            </div>
        </div>
        <form method="POST" action="profile.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                    value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                    required>
            </div>
            <div class="form-group">
                <label for="profile_pic">Profile Picture (Max 2MB)</label>
                <input type="file" id="profile_pic" name="profile_pic" accept="image/jpeg,image/png,image/gif">
                <small style="color:#7f8c8d;">Allowed: JPG, PNG, GIF</small>
            </div>
            <div class="form-group">
                <label for="new_password">New Password (Leave blank to keep current)</label>
                <input type="password" id="new_password" name="new_password" minlength="6">
            </div>
            <button type="submit" class="btn">Save Changes</button>
        </form>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>