<?php
require_once __DIR__ . '/auth.php';

require_login();

$role = $_SESSION['role'] ?? 'unknown';


switch ($role) {
    case 'admin':
    case 'tutor':
    case 'tutee':
    case 'both':
        header("Location: /private/dashboard.php");
        exit();
    default:
        header("Location: /public/pages/login.php");
        exit();
}
