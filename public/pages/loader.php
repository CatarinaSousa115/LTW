<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$allowed_roles = ['tutee', 'tutor', 'both'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    echo "Access denied. Your role: " . htmlspecialchars($_SESSION['role']);
    exit();
}

$entryFile = realpath(__DIR__ . '/../../private/index.php');

if ($entryFile && file_exists($entryFile)) {
    require $entryFile;
    exit();
} else {
    http_response_code(500);
    echo "500 - Internal Error: private/index.php not found.";
}
