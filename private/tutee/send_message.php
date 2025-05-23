<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Not authenticated.");
}

$sender_id = $_SESSION['user_id'];
$receiver_id = $_POST['receiver_id'] ?? null;
$message = trim($_POST['message'] ?? '');

if (!$receiver_id || $message === '') {
    die("Invalid input.");
}

$stmt = $pdo->prepare("INSERT INTO Message (sender_id, receiver_id, message, timestamp)
                       VALUES (?, ?, ?, DATETIME('now'))");
$stmt->execute([$sender_id, $receiver_id, $message]);

header("Location: chat.php?with=$receiver_id");
exit;