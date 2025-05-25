<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();

$user_id = $_SESSION['user_id'];

if ($_SESSION['role'] === 'tutor' || $_SESSION['role'] === 'both') {
    $stmt = $pdo->prepare(
        "SELECT 
            TutoringSession.id,
            TutoringSession.title AS subject,
            TutoringSession.start_time,
            TutoringSession.end_time,
            TutoringSession.photo,
            Buyer.name AS tutee
         FROM TutoringSession
         LEFT JOIN Subscription ON TutoringSession.id = Subscription.session_id
         LEFT JOIN User AS Buyer ON Subscription.user_id = Buyer.id
         WHERE TutoringSession.user_id = :user_id AND TutoringSession.end_time >= datetime('now')
         ORDER BY start_time ASC"
    );
} else {
    $stmt = $pdo->prepare(
        "SELECT 
            TutoringSession.id,
            TutoringSession.title AS subject,
            TutoringSession.start_time,
            TutoringSession.end_time,
            TutoringSession.photo,
            User.name AS tutor
         FROM Subscription
         JOIN TutoringSession ON Subscription.session_id = TutoringSession.id
         JOIN User ON TutoringSession.user_id = User.id
         WHERE Subscription.user_id = :user_id AND TutoringSession.end_time >= datetime('now')
         ORDER BY start_time ASC"
    );
}
$stmt->execute([':user_id' => $user_id]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Schedule</title>
    <link rel="stylesheet" href="/public/style/header.css" />
    <link rel="stylesheet" href="/public/style/mySessions.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>

    <div id="header-placeholder"></div>

    <main class="schedule-container">
        <h1>📅 My Sessions</h1>

        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['tutor', 'admin', 'both'])): ?>
            <a href="/private/createSession.php" class="newSession btn small">+ Create New Session</a>
        <?php endif; ?>

        <?php if (empty($sessions)): ?>
            <p>You have no upcoming sessions.</p>
        <?php else: ?>
            <div class="sessions">
            <?php foreach ($sessions as $session): ?>
                <?php
                    $photo = htmlspecialchars($session['photo'] ?? 'default.jpg');
                    $imagePath = "/public/images/sessions/$photo";
                ?>
                <a class="session-link" href="/public/pages/sessionDetails.php?id=<?= $session['id'] ?>">
                    <div class="session">
                        <img src="<?= $imagePath ?>" alt="Session Image" class="session-image">
                        <div class="session-content">
                            <h3><?= htmlspecialchars($session['subject']) ?></h3>
                            <p>
                                <strong><?= ($_SESSION['role'] === 'tutor' || $_SESSION['role'] === 'both') ? 'Tutee' : 'Tutor' ?>:</strong>
                                <?= htmlspecialchars($_SESSION['role'] === 'tutor' || $_SESSION['role'] === 'both' ? ($session['tutee'] ?? '--') : $session['tutor']) ?>
                            </p>
                            <p><strong>Date:</strong> <?= date('Y-m-d', strtotime($session['start_time'])) ?></p>
                            <p><strong>Time:</strong> <?= date('H:i', strtotime($session['start_time'])) ?> - <?= date('H:i', strtotime($session['end_time'])) ?></p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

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