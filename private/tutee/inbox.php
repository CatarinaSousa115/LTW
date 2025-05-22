<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to view messages.");
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT m.*, u.name AS sender_name
                       FROM Message m
                       JOIN User u ON m.sender_id = u.id
                       WHERE m.receiver_id = ?
                       ORDER BY m.timestamp DESC");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inbox</title>
    <link rel="stylesheet" href="/public/style/inbox.css">
</head>
<body>
<h2>Your Inbox</h2>

<?php if (count($messages) === 0): ?>
    <p>No messages.</p>
<?php endif; ?>

<?php foreach ($messages as $msg): ?>
    <div class="message">
        <p><strong>From:</strong> <?= htmlspecialchars($msg['sender_name']) ?></p>
        <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
        <small><?= htmlspecialchars($msg['timestamp']) ?></small>
        <hr>
    </div>
<?php endforeach; ?>

<p><a href="compose.php">Send a new message</a></p>
</body>
</html>
