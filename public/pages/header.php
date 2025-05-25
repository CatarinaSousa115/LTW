<?php
session_start();

$role = '';
if (isset($_SESSION['user_id'])) {
    $db = new SQLite3('../../database/database.db');
    $stmt = $db->prepare('SELECT role, application_status FROM User WHERE id = :id');
    if ($stmt) {
        $stmt->bindValue(':id', $_SESSION['user_id'], SQLITE3_INTEGER);
        $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
        $roles = $result ? explode(',', $result['role']) : [];
        $applicationStatus = $result['application_status'] ?? '';

        $isTutor = in_array('tutor', $roles);
        $isTutee = in_array('tutee', $roles);
        $isAdmin = in_array('admin', $roles);
        $hasMultipleRoles = count($roles) > 1;
    }
}
?>

<header class="header">
    <link rel="stylesheet" href="/public/style/header.css" />

    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/private/index.php" id="logo">EUREKA</a>
    <?php else: ?>
        <a href="/index.html" id="logo">EUREKA</a>
    <?php endif; ?>

    <div class="top-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <nav class="pages" id="menu-logged-in">
                <a href="/private/dashboard.php">Dashboard</a>

                <a href="/public/pages/sessionsPage.php">Sessions</a>
                <a href="/public/pages/tutorsPage.php">Tutors</a>
                <a href="/private/tutee/schedule.php">Schedule</a>

                <?php if ($isTutee): ?>
                    <a href="">Payments</a>
                    <a href="/public/pages/applyPage.php">Apply</a>
                <?php endif; ?>

                <?php if ($isBoth): ?>
                    <a href="">Payments</a>
                <?php endif; ?>

                <?php if ($isAdmin): ?>
                    <a href="/public/pages/applyPage.php">Apply</a>
                    <a href="">Payments</a>
                    <a href="/public/pages/aboutPage.php">About</a>
                <?php endif; ?>

                <a href="/private/tutee/inbox.php">Inbox</a>
                <a href="/private/tutee/profile.php" class="button-link">Profile</a>
                <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
            </nav>
        <?php else: ?>
            <nav class="pages" id="menu-logged-out">
                <a href="/public/pages/sessionsPage.php" id="nav-tutors">Sessions</a>
                <a href="/public/pages/tutorsPage.php" id="nav-tutors">Tutors</a>
                <a href="/public/pages/aboutPage.php">About</a>
                <a href="/public/pages/applyPage.php">Apply</a>
                <a href="/public/pages/login.php" id="login-btn" class="button-link">Login</a>
            </nav>
        <?php endif; ?>

        <button id="mobile-menu">☰</button>
    </div>
</header>