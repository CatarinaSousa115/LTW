<?php

use Dom\Text;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function get_user_role(): string {
    return $_SESSION['role'] ?? [];
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /public/pages/login.html");
        exit();
    }

    // Redirect users with 'probation' role to the application_pending page
    if ($_SESSION['role'] === 'probation') {
        header("Location: /public/pages/application_pending.php");
        exit();
    }
}
