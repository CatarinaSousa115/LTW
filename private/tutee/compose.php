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
    $receiver_id = $_POST['receiver_id'] ?? null;
    $message = trim($_POST['message']);

    if (!$receiver_id || !$message) {
        $errors[] = "All fields are required.";
    } else {
        // Check if receiver exists
        $stmt = $pdo->prepare("SELECT id FROM User WHERE id = ?");
        $stmt->execute([$receiver_id]);
        if (!$stmt->fetch()) {
            $errors[] = "Receiver not found.";
        } else {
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
    <label>Send to (User ID):</label>
    <input type="number" name="receiver_id" required><br><br>

    <label>Message:</label><br>
    <textarea name="message" rows="6" cols="40" required></textarea><br><br>

    <button type="submit">Send</button>
</form>

<p><a href="inbox.php">Go to Inbox</a></p>
</body>
</html>
