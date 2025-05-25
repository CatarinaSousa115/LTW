<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();

$user_id = get_user_id();
$user_role = get_user_role();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="/public/style/header.css" />
    <link rel="stylesheet" href="/public/style/dashboard.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

</head>

<body>
    <div id="header-placeholder"></div>

    <h1 id="Dashboard">Dashboard</h1>

    <div id="clock-box">
        <div class="container">
            <div class="clock">
                <div id="day"></div>
                <div class="wrapper">
                    <div id="time"></div>
                    <div id="midday"></div>
                </div>
            </div>
        </div>
    </div>


    <?php if ($user_role == 'admin'): ?>
        <ul>
            <div class="dashboard-section">
                <h2 class="dashboard-title">Control Panel</h2>

                <div class="card-grid">
                    <a href="/private/admin/role_elevator.php" class="card-box">
                        <h2>Manage Users</h2>
                    </a>
                    <a href="/private/admin/manage_sessions.php" class="card-box">
                        <h2>Manage Sessions</h2>
                    </a>
                    <a href="/private/admin/application_reviewer.php" class="card-box">
                        <h2>Review Applications</h2>
                    </a>

                    <a href="/private/admin/manage_reviews.php" class="card-box">
                        <h2>Manage Reviews</h2>
                    </a>

                </div>
            </div>
        </ul>
    <?php endif; ?>

    <?php if ($user_role == 'tutor'): ?>

        <div class="dashboard-section">
            <h2 class="dashboard-title">Tools</h2>

            <div class="card-grid">
                <a href="/private/tutee/schedule.php" class="card-box">
                    <h2>My Schedule</h2>
                </a>
                <a href="/public/pages/tutorsPage.php" class="card-box">
                    <h2>Payments</h2>
                </a>
                <a href="/private/tutee/inbox.php" class="card-box">
                    <h2>Inbox</h2>
                </a>

                <a href="/private/tutee/profile.php" class="card-box">
                    <h2>Edit Profile</h2>
                </a>

            </div>
        </div>


    <?php endif; ?>

    <?php if ($user_role == 'tutee'): ?>
        <ul>
            <div class="dashboard-section">
                <h2 class="dashboard-title">Tools</h2>

                <div class="card-grid">
                    <a href="/private/tutee/schedule.php" class="card-box">
                        <h2>My Schedule</h2>
                    </a>
                    <a href="/public/pages/tutorsPage.php" class="card-box">
                        <h2>Book a Tutor</h2>
                    </a>
                    <a href="/private/tutee/inbox.php" class="card-box">
                        <h2>Inbox</h2>
                    </a>

                    <a href="/private/tutee/profile.php" class="card-box">
                        <h2>Edit Profile</h2>
                    </a>

                </div>
            </div>
        </ul>
    <?php endif; ?>

    <?php if ($user_role == 'both'): ?>
        <ul>
            <div class="dashboard-section">
                <h2 class="dashboard-title">Tools</h2>

                <div class="card-grid">
                    <a href="/private/tutee/schedule.php" class="card-box">
                        <h2>My Schedule</h2>
                    </a>
                    <a href="/public/pages/tutorsPage.php" class="card-box">
                        <h2>Payments</h2>
                    </a>
                    <a href="/private/tutee/inbox.php" class="card-box">
                        <h2>Inbox</h2>
                    </a>

                    <a href="/private/tutee/profile.php" class="card-box">
                        <h2>Edit Profile</h2>
                    </a>

                </div>
            </div>
        </ul>
    <?php endif; ?>

    <script>
        fetch('/public/pages/header.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('header-placeholder').innerHTML = data;

                const script = document.createElement('script');
                script.src = '/public/js/header.js';
                script.onload = () => {
                    if (typeof initHeaderEvents === 'function') {
                        initHeaderEvents();
                    } else {
                        console.error("initHeaderEvents not found!");
                    }
                };
                document.body.appendChild(script);
            })
            .catch(err => console.error("Header load error:", err));
    </script>
    <script src="/public/js/clock.js"></script>

</body>

</html>