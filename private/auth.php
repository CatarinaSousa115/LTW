<?php

use Dom\Text;

session_start();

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
    if (!is_logged_in()) {
        header('Location: /public/login.php');
        exit();
    }
}
