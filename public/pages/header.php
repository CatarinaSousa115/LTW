<?php
session_start();

$role = '';
if (isset($_SESSION['user_id'])) {
    $db = new SQLite3('../../database/database.db');
    $stmt = $db->prepare('SELECT role FROM User WHERE id = :id');
    if ($stmt) {
        $stmt->bindValue(':id', $_SESSION['user_id'], SQLITE3_INTEGER);
        $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
        $role = $result ? $result['role'] : '';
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
            <?php if ($role === 'tutor'): ?>
                <!-- Tutor Menu -->
                <nav class="pages" id="menu-logged-in">
                    <a href="/public/pages/sessionsPage.php" id="nav-tutors">Sessions</a>
                    <a href="/public/pages/tutorsPage.php" id="nav-tutors">Tutors</a>
                    <a href="/private/tutee/schedule.php">Schedule</a>
                    <a href="">Payments</a>
                    <a href="/private/tutee/inbox.php">Inbox</a>
                    <a href="/private/tutee/profile.php" class="button-link">Profile</a>
                    <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php elseif ($role === 'admin'): ?>
                <!-- Admin Menu -->
                <nav class="pages" id="menu-logged-in">
                  
                    <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php else: ?>
                <!-- Tutee or other user roles -->
                <nav class="pages" id="menu-logged-in">

                <a href="/public/pages/sessionsPage.php" id="nav-tutors">Sessions</a>
                <a href="/public/pages/tutorsPage.php" id="nav-tutors">Tutors</a>
                <a href="/public/pages/applyPage.php">Apply</a>
                <a href="/private/tutee/schedule.php">Schedule</a>
                <a href="">Payments</a>
                <a href="/private/tutee/inbox.php">Inbox</a>
                <a href="/private/tutee/profile.php" class="button-link">Profile</a>
                <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <!-- Not Logged In -->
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