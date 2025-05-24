<?php
session_start();
require __DIR__ . '/../db.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

$errors = [];
$success = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }

    $sender_id = $_SESSION['user_id'];
    $receiver_name = trim($_POST['receiver_name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$receiver_name || !$message) {
        $errors[] = "All fields are required.";
    } elseif (strlen($receiver_name) > 100) {
        $errors[] = "Receiver name too long (max 100 characters).";
    } elseif (strlen($message) > 1000) {
        $errors[] = "Message too long (max 1000 characters).";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM User WHERE name = ?");
        $stmt->execute([$receiver_name]);
        $receiver = $stmt->fetch();

        if (!$receiver) {
            $errors[] = "Receiver not found.";
        } elseif ($receiver['id'] == $sender_id) {
            $errors[] = "Cannot send message to yourself.";
        } else {
            $receiver_id = $receiver['id'];

            $stmt = $pdo->prepare("INSERT INTO Message (sender_id, receiver_id, message, timestamp)
                                   VALUES (?, ?, ?, ?)");
            $stmt->execute([$sender_id, $receiver_id, $message, date('Y-m-d H:i:s')]);

            header("Location: chat.php?with=" . $receiver_id);
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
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
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <label>Send to:</label>
            <input type="text" name="receiver_name" id="receiver_name" autocomplete="off" 
                required maxlength="100" value="<?= htmlspecialchars($receiver_name ?? '') ?>">
            <ul id="suggestions" class="autocomplete-list"></ul>

            <label>Message:</label>
            <textarea name="message" rows="6" cols="40" required 
                maxlength="1000"
            ><?= htmlspecialchars($message ?? '') ?></textarea><br><br>

            <button type="submit">Send</button>
            <a href="inbox.php" class="inbox-button">Inbox</a>
        </form>
    </main>

    <script type="module" src="/public/js/autocomplete.js"></script>
    <script type="module" src="/public/js/header.js"></script>
</body>
</html>