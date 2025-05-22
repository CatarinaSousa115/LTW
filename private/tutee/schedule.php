<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

require_login();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT 
        TutoringSession.id,
        TutoringSession.title AS subject,
        TutoringSession.start_time,
        TutoringSession.end_time,
        User.name AS tutor
     FROM Subscription
     JOIN TutoringSession ON Subscription.session_id = TutoringSession.id
     JOIN User ON TutoringSession.user_id = User.id
     WHERE Subscription.user_id = ?
     ORDER BY TutoringSession.start_time ASC"
);
$stmt->execute([$user_id]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    <?php if (empty($sessions)): ?>
        <p>You have no upcoming sessions.</p>
    <?php else: ?>
        <?php foreach ($sessions as $session): ?>
            <div class="session">
                <h3><?= htmlspecialchars($session['subject']) ?></h3>
                <p><strong>Tutor:</strong> <?= htmlspecialchars($session['tutor']) ?></p>
                <p><strong>Date:</strong> <?= date('Y-m-d', strtotime($session['start_time'])) ?></p>
                <p><strong>Time:</strong> <?= date('H:i', strtotime($session['start_time'])) ?> - <?= date('H:i', strtotime($session['end_time'])) ?></p>
            </div>
        <?php endforeach; ?>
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

</body>
</html>
