<?php
session_start();
header("Content-Security-Policy: default-src 'self'");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
require __DIR__ . '/../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit("Not logged in.");
}

$errors = [];
$success = "";

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        http_response_code(403);
        exit("Invalid CSRF token.");
    }
    $sender_id = $_SESSION['user_id'];
    $receiver_name = trim($_POST['receiver_name'] ?? '');
    $message = trim($_POST['message']);

    if (!$receiver_name || !$message) {
        $errors[] = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM User WHERE name = ?");
        $stmt->execute([$receiver_name]);
        $receiver = $stmt->fetch();

        if (!$receiver) {
            $errors[] = "Receiver not found.";
        } else {
            $receiver_id = $receiver['id'];
            $stmt = $pdo->prepare("INSERT INTO Message (sender_id, receiver_id, message, timestamp)
                                   VALUES (?, ?, ?, DATETIME('now'))");
            $stmt->execute([$sender_id, $receiver_id, $message]);

            header("Location: chat.php?with=" . $receiver_id);
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Message</title>
    <link rel="stylesheet" href="/public/style/compose.css">
    <link rel="stylesheet" href="../../public/style/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <header id="header-placeholder"></header>

    <main class="compose-box">
        <h2>Send a New Message</h2>

        <?php foreach ($errors as $error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>

        <form method="POST">
            <label>Send to:</label>
            <input type="text" name="receiver_name" id="receiver_name" autocomplete="off">
            <ul id="suggestions" class="autocomplete-list"></ul>
            <label>Message:</label>
            <textarea name="message" rows="6" cols="40" required></textarea><br><br>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <button type="submit">Send</button>
            <a href="inbox.php" class="inbox-button">Inbox</a>
        </form>

    </main>

    <script type="module" src="/public/js/autocomplete.js"></script>
    <script type="module" src="/public/js/header.js"></script>
</body>

</html>