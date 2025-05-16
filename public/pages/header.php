<?php session_start(); ?>
<header class="header">
    <a href="../index.html" id="logo">EUREKA</a>
    <link rel="stylesheet" href="../style/header.css" />

    <div class="top-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Menu para usuários LOGADOS -->
            <nav class="pages" id="menu-logged-in">
                <a href="/pages/findTutors.html" id="nav-tutors">Tutors</a>
                <a href="/private/tutee/schedule.php">Schedule</a>
                <a href="/pages/inbox.php">Inbox</a>
                <a href="/pages/profile.html" id="profile" class="button-link">Profile</a>
                <a href="/pages/logout.php" id="logout-btn" class="button-link">Logout</a> <!-- depois mudar de sitio -->
            </nav>
        <?php else: ?>
            <!-- Menu para visitantes (não logados) -->
            <nav class="pages" id="menu-logged-out">
                <a href="/pages/tutorsPage.html" id="nav-tutors">Tutors</a>
                <a href="/pages/aboutPage.html">About</a>
                <a href="/pages/applyPage.html">Apply</a>
                <a href="/pages/login.php" id="login-btn" class="button-link">Login</a>
            </nav>
        <?php endif; ?>

        <button id="mobile-menu">☰</button>
    </div>
</header>