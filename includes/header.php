<?php
if (!defined('SECURE_ACCESS')) {
    exit;
}
if (!isset($_SESSION['user_id'])) {
    return;
}

$nameStmt = $pdo->prepare("SELECT full_name, profile_picture FROM users WHERE id = ?");
$nameStmt->execute([$_SESSION['user_id']]);
$userRow = $nameStmt->fetch();
$displayName = $userRow['full_name'] ? $userRow['full_name'] : $_SESSION['user_email'];
$profilePic = $userRow['profile_picture'] ?? null;
?>

<style>
    .app-header {
        background: #2c3e50;
        color: white;
        padding: 15px 0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .header-content {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .app-logo {
        font-size: 1.2em;
        font-weight: bold;
        color: white;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .app-logo:hover {
        color: #ecf0f1;
    }

    .nav-links-top {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav-links-top a {
        color: #ecf0f1;
        text-decoration: none;
        font-weight: bold;
        font-size: 0.9em;
        transition: color 0.2s;
    }

    .nav-links-top a:hover {
        color: #3498db;
    }

    .nav-links-top .logout {
        color: #e74c3c;
    }

    .nav-links-top .logout:hover {
        color: #c0392b;
    }

    .header-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        background: #3498db;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9em;
        font-weight: bold;
        overflow: hidden;
        flex-shrink: 0;
        text-decoration: none !important;
        border: 2px solid #ecf0f1;
    }

    .header-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .header-avatar span {
        color: white;
    }

    .app-footer {
        text-align: center;
        padding: 20px;
        color: #95a5a6;
        font-size: 0.85em;
        margin-top: 40px;
        border-top: 1px solid #eee;
    }
</style>

<header class="app-header">
    <div class="header-content">
        <a href="dashboard.php" class="app-logo">🎓 Mini LMS</a>
        <nav class="nav-links-top">
            <?php if ($profilePic && file_exists(__DIR__ . '/../uploads/profiles/' . $profilePic)): ?>
                <a href="profile.php" class="header-avatar"><img
                        src="../uploads/profiles/<?php echo htmlspecialchars($profilePic); ?>" alt="Profile"></a>
            <?php else: ?>
                <a href="profile.php"
                    class="header-avatar"><span><?php echo strtoupper(substr($displayName, 0, 1)); ?></span></a>
            <?php endif; ?>
            <a href="profile.php">My Profile</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </div>
</header>