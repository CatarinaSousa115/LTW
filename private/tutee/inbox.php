<?php
session_start();
require '../db.php';
require_once __DIR__ . '/photo_path.php';

if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}
$user_id = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT u.id AS user_id, u.name AS sender_name, u.photo, MAX(m.timestamp) AS last_message_time
    FROM Message m
    JOIN User u ON (CASE WHEN m.sender_id = ? THEN m.receiver_id = u.id ELSE m.sender_id = u.id END)
    WHERE m.sender_id = ? OR m.receiver_id = ?
    GROUP BY u.id, u.name, u.photo
    ORDER BY last_message_time DESC
");
$stmt->execute([$user_id, $user_id, $user_id]);
$conversations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Inbox</title>
        <link rel="stylesheet" href="/public/style/inbox.css">
        <link rel="stylesheet" href="../../public/style/header.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    </head>
    
    
    <body>
        <header id="header-placeholder"></header>
        
        <main class="Inbox">
            
            <h2>Your Inbox</h2>
            
            <ul>
                <?php foreach ($conversations as $conv): ?>
                    <li>
                        <a href="chat.php?with=<?= htmlspecialchars($conv['user_id'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php
                $photo_path = getUserPhotoPath($conv['user_id'], $conv['photo']);                    
                            ?>
                            <img src="../../public/<?= htmlspecialchars($photo_path, ENT_QUOTES, 'UTF-8') ?>" alt="Profile Picture" class="profile-pic" />
                            <?= htmlspecialchars($conv['sender_name'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
</ul>

<p ><a class="newMessage" href="compose.php">Send a new message</a></p>

<script type="module" src="/public/js/header.js"></script>
</body>
</html>