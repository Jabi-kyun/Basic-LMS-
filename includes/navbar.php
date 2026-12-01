<?php
// Ensure user is logged in before showing navbar
if (!isset($_SESSION['user_id'])) {
    return;
}
?>
<style>
    /* Shared Navbar Styles */
    .app-header {
        background: #2c3e50;
        color: white;
        padding: 15px 0;
        margin-bottom: 30px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .header-content {
        max-width: 900px;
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
    }

    .app-logo:hover {
        color: #ecf0f1;
    }

    .nav-links-top a {
        color: #ecf0f1;
        text-decoration: none;
        font-weight: bold;
        margin-left: 20px;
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

    /* Shared Footer Styles */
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
            <a href="profile.php">My Profile</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </div>
</header>