<?php
require_once __DIR__ . '/auth.php';

require_login();

$role = $_SESSION['role'] ?? 'unknown';


switch ($role) {
    case 'admin':
        header("Location: /private/dashboard.php");
        exit();
    case 'tutor':
        header("Location: /private/dashboard.php");
        exit();
    case 'tutee':
        header("Location: /private/dashboard.php");
        exit();
    case 'both':
        header("Location: /private/dashboard.php");
        exit();
    default:
        header("Location: /public/pages/login.php");
        exit();
}

?>
