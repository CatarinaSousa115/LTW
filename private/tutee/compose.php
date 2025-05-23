<?php
session_start();
require 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to send messages.");
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = $_SESSION['user_id'];
    $receiver_name = trim($_POST['receiver_name'] ?? '');
    $message = trim($_POST['message']);

    if (!$receiver_name || !$message) {
        $errors[] = "All fields are required.";
        // Check if receiver exists
    } else {
        $stmt = $pdo->prepare("SELECT id FROM User WHERE name = ?");
        $stmt->execute([$receiver_name]);
        $receiver = $stmt->fetch();
        
        if (!$receiver) {
            $errors[] = "Receiver not found.";
        } else {
            $receiver_id = $receiver['id'];
            $stmt = $pdo->prepare("INSERT INTO Message (sender_id, receiver_id, message) VALUES (?, ?, ?)");
            $stmt->execute([$sender_id, $receiver_id, $message]);
            $success = "Message sent!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Message</title>
    <link rel="stylesheet" href="/public/style/inbox.css" />
</head>
<body>
<h2>Send a Message</h2>

<?php if ($success): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="POST">
<label>Send to:</label>
<input type="text" name="receiver_name" id="receiver_name" autocomplete="off">
<ul id="suggestions" class="autocomplete-list"></ul>

    <label>Message:</label><br>
    <textarea name="message" rows="6" cols="40" required></textarea><br><br>

    <button type="submit">Send</button>
</form>

<p><a href="inbox.php">Go to Inbox</a></p>

<script src="/public/js/autocomplete.js" type="module"></script>
</body>
</html>
