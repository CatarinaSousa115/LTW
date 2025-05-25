<?php
session_start();
date_default_timezone_set('Europe/Lisbon');
header("Content-Security-Policy: default-src 'self'");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
require __DIR__ . '/../db.php';
require_once __DIR__ . '/photo_path.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

$user_id = $_SESSION['user_id'];
$other_id = filter_input(INPUT_GET, 'with', FILTER_VALIDATE_INT);
if (!$other_id) {
    http_response_code(400);
    exit('Invalid user ID.');
}


$stmt = $pdo->prepare("SELECT name, photo, role FROM User WHERE id = ?");
$stmt->execute([$other_id]);
$other_user = $stmt->fetch();

if (!$other_user) {
    http_response_code(404);
    exit('User not found.');
}

$is_tutor = in_array($other_user['role'] ?? '', ['tutor', 'both']);

$photo_path = getUserPhotoPath($other_id, $other_user['photo']);    

$stmt = $pdo->prepare("SELECT * FROM Message
                       WHERE (sender_id = ? AND receiver_id = ?)
                          OR (sender_id = ? AND receiver_id = ?)
                       ORDER BY timestamp ASC");
$stmt->execute([$user_id, $other_id, $other_id, $user_id]);
$messages = $stmt->fetchAll();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inbox</title>
        <link rel="stylesheet" href="/public/style/chat.css">
        <link rel="stylesheet" href="../../public/style/header.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    </head>
    <body>
        
        <header id="header-placeholder"></header>
        <main class="chat-box">
            
            <section class="user">
                <?php if ($is_tutor): ?>
                    <a href="/public/pages/tutorProfileViewer.php?id=<?= urlencode($other_id) ?>">
                <?php endif; ?>
                <img src="../../public/<?= htmlspecialchars($photo_path) ?>" alt="Profile Picture" class="profile-pic" />
                <?php if ($is_tutor): ?>
                    </a>
                <?php endif; ?>
                <h2 class='chat-username'> <?= htmlspecialchars($other_user['name']) ?></h2>
            </section>
            
            <section class="messages">
                    <?php foreach ($messages as $msg): ?>
                <div class="<?= $msg['sender_id'] == $user_id ? 'sent' : 'received' ?>">
                    <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    <small><?php
                    $date = new DateTime($msg['timestamp'], new DateTimeZone('UTC'));
                    $date->setTimezone(new DateTimeZone('Europe/Lisbon'));
                    echo '<small>' . $date->format('d/m/Y H:i') . '</small>';
                    ?></small>
                </div>
                <?php endforeach; ?>
                <form action="send_message.php" method="post">
                    <input type="hidden" name="receiver_id" value="<?= $other_id ?>">
                    <textarea name="message" required></textarea>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <button type="submit">Send</button>
                </form>
            </section>
        </main>
        <script type="module" src="/public/js/header.js"></script>
    </body>
</html>