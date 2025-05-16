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

ob_start();

// Inicia a sessão se ainda não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /public/pages/login.php");
    exit();
}

$role = $_SESSION['role'] ?? 'unknown';
$userId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EUREKA - Home</title>
    <link href="/style/index.css" rel="stylesheet">
    <link href="/style/header.css" rel="stylesheet">
</head>
<body>
    <div id="header-placeholder"></div>

    <script>
        fetch('/pages/header.php') 
            .then(res => res.text())
            .then(data => {
                document.getElementById('header-placeholder').innerHTML = data;

                const script = document.createElement('script');
                script.src = '../js/header.js'; 
                script.onload = () => {
                    if (typeof initHeaderEvents === 'function') {
                        initHeaderEvents();
                    } else {
                        console.error("initHeaderEvents not found!");
                    }
                };
                document.body.appendChild(script);
            })
            .catch(err => console.error("Header load error:", err));
    </script>

    <main>
        <h1>Welcome, <?= htmlspecialchars($role) ?>!</h1>
        <p>This is your dashboard (user ID: <?= htmlspecialchars($userId) ?>).</p>
    </main>
</body>
</html>
