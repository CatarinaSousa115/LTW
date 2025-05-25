<?php
session_start();

$role = '';
if (isset($_SESSION['user_id'])) {
    $db = new SQLite3('../../database/database.db');
    $stmt = $db->prepare('SELECT role FROM User WHERE id = :id');
    if ($stmt) {
        $stmt->bindValue(':id', $_SESSION['user_id'], SQLITE3_INTEGER);
        $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
        $roles = $result ? explode(',', $result['role']) : [];
        $isTutor = in_array('tutor', $roles);
        $isTutee = in_array('tutee', $roles);
        $isAdmin = in_array('admin', $roles);
        $isBoth = in_array('both', $roles);
        $inProbation = in_array('probation', $roles);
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
            <?php if ($inProbation): ?>
                <!-- Show only the logout button for users with probation role -->
                <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
            <?php elseif ($isTutee): ?>
                <!-- Show tutee-specific functionality -->
                <nav class="pages" id="menu-logged-in">
                    <a href="/private/dashboard.php">Dashboard</a>
                    <a href="/public/pages/sessionsPage.php">Sessions</a>
                    <a href="/public/pages/tutorsPage.php">Tutors</a>
                    <a href="/private/tutee/schedule.php">Schedule</a>
                    <a href="/private/tutee/payments.php">Payments</a>
                    <a href="/public/pages/applyPage.php">Apply</a>
                    <a href="/private/tutee/inbox.php">Inbox</a>
                    <a href="/private/tutee/profile.php" class="button-link">Profile</a>
                    <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php elseif ($isBoth): ?>
                <nav class="pages" id="menu-logged-in">
                    <a href="/private/dashboard.php">Dashboard</a>
                    <a href="/public/pages/sessionsPage.php">Sessions</a>
                    <a href="/public/pages/tutorsPage.php">Tutors</a>
                    <a href="/private/tutee/schedule.php">Schedule</a>
                    <a href="/private/mySessions.php">My Sessions</a>
                    <a href="/private/tutee/payments.php">Payments</a>
                    <a href="/private/tutee/inbox.php">Inbox</a>
                    <a href="/private/tutee/profile.php" class="button-link">Profile</a>
                    <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php elseif ($isAdmin): ?>
                <nav class="pages" id="menu-logged-in">
                    <a href="/private/dashboard.php">Dashboard</a>
                    <a href="/public/pages/sessionsPage.php">Sessions</a>
                    <a href="/public/pages/tutorsPage.php">Tutors</a>
                    <a href="">Payments</a>
                    <a href="/private/tutee/inbox.php">Inbox</a>
                    <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php else: ?>
                <!-- Functionality for Tutor -->
                <nav class="pages" id="menu-logged-in">
                    <a href="/private/dashboard.php">Dashboard</a>
                    <a href="/private/tutee/schedule.php">Schedule</a>
                    <a href="/private/mySessions.php">My Sessions</a>
                    <a href="/private/tutee/payments.php">Payments</a>
                    <?php if ($isAdmin): ?>
                        <!-- ADMIN HEADER -->
                    <?php endif; ?>
                    <a href="/private/tutee/inbox.php">Inbox</a>
                    <a href="/private/tutee/profile.php" class="button-link">Profile</a>
                    <a href="/public/pages/logout.php" id="logout-btn" class="logout-btn">Logout</a>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <nav class="pages" id="menu-logged-out">
                <a href="/public/pages/sessionsPage.php" id="nav-tutors">Sessions</a>
                <a href="/public/pages/tutorsPage.php" id="nav-tutors">Tutors</a>
                <a href="/public/pages/aboutPage.php">About</a>
                <a href="/public/pages/applyPage.php">Apply</a>
                <a href="/public/pages/login.php" id="login-btn" class="button-link">Login</a>
            </nav>
        <?php endif; ?>
    </div>
    <button id="mobile-menu">☰</button>
</header>