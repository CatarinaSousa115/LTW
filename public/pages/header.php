<?php session_start(); ?>
<header class="header">
    <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/private/index.php" id="logo">EUREKA</a>
        <?php else: ?>
            <a href="/public/index.html" id="logo">EUREKA</a>
        <?php endif; ?>

    <link rel="stylesheet" href="../style/header.css" />

    <div class="top-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Menu para usuários LOGADOS -->
            <nav class="pages" id="menu-logged-in">
                <a href="/public/pages/findTutors.html" id="nav-tutors">Tutors</a>
                <a href="/private/tutee/schedule.php">Schedule</a>
                <a href="/private/tutee/inbox.php">Inbox</a>
                <a href="/private/tutee/profile.html" id="profile" class="button-link">Profile</a>
                <a href="/public/pages/logout.php" id="logout-btn" class="button-link">Logout</a> <!-- depois mudar de sitio -->
            </nav>
        <?php else: ?>
            <!-- Menu para visitantes (não logados) -->
            <nav class="pages" id="menu-logged-out">
                <a href="/public/pages/tutorsPage.html" id="nav-tutors">Tutors</a>
                <a href="/public/pages/aboutPage.html">About</a>
                <a href="/public/pages/applyPage.html">Apply</a>
                <a href="/public/pages/login.php" id="login-btn" class="button-link">Login</a>
            </nav>
        <?php endif; ?>

        <button id="mobile-menu">☰</button>
    </div>
</header>