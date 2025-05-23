<?php
$appEnv = $_SERVER['APP_ENV'] ?? 'production';
if ($appEnv === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}

session_start();

function redirectToLogin() {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    redirectToLogin();
}

$allowed_roles = ['tutee', 'tutor', 'admin'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    error_log("Access denied for user ID {$_SESSION['user_id']} with role {$_SESSION['role']}");
    http_response_code(403);
    echo "403 - Access Denied.";
    exit();
}

$entryFile = realpath(__DIR__ . '/../../private/index.php');

if (!$entryFile || !is_readable($entryFile)) {
    error_log("Missing or unreadable entry file: private/index.php");
    http_response_code(500);
    echo "500 - Internal Error.";
    exit();
}
require $entryFile;
exit();
