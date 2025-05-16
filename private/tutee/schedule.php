<?php
// Prototype just for testing
session_start();

// Mock user login (for testing only)
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'tutee';

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tutee') {
    header("Location: /pages/login.html");
    exit();
}

// Dummy schedule data
$sessions = [
    [
        'subject' => 'Math',
        'tutor' => 'Jane Doe',
        'date' => 'May 16, 2025',
        'time' => '2:00 PM – 3:00 PM',
        'link' => '#',
    ],
    [
        'subject' => 'History',
        'tutor' => 'John Smith',
        'date' => 'May 18, 2025',
        'time' => '1:00 PM – 2:00 PM',
        'link' => '#',
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule</title>
    <link rel="stylesheet" href="/public/style/header.css" />
    <link rel="stylesheet" href="/public/style/schedule.css" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
   
</head>
<body>

    <div id="header-placeholder"></div>

    <h1>📅 My Schedule</h1>

    <?php foreach ($sessions as $session): ?>
        <div class="session">
            <h3><?= htmlspecialchars($session['subject']) ?></h3>
            <p><strong>Tutor:</strong> <?= htmlspecialchars($session['tutor']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($session['date']) ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($session['time']) ?></p>
            <a class="btn" href="<?= htmlspecialchars($session['link']) ?>">Join Session</a>
        </div>
    <?php endforeach; ?>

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

</body>
</html>
