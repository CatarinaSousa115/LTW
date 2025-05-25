<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /public/pages/login.php");
    exit();
}

// Fetch the user's application status from the database
require_once __DIR__ . '/../../private/db.php';

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT application_status FROM User WHERE id = :id");
$stmt->bindValue(':id', $userId, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

$applicationStatus = $result['application_status'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status</title>
    <link rel="stylesheet" href="../style/application_pending.css">
    <link rel="stylesheet" href="../style/header.css">
</head>

<body>
    <header id="header-placeholder"></header>
    <div class="center-container">
        <main class="application-pending">
            <?php if ($applicationStatus === 'rejected'): ?>
                <h2>Your application was rejected</h2>
                <p>Unfortunately, your application to become a tutor was not approved. You can apply again by clicking the button below.</p>
                <a href="/public/pages/tutorApplication.php" class="apply-again-btn">Apply Again</a>
            <?php elseif ($applicationStatus === 'pending'): ?>
                <h2>Your application is being reviewed!</h2>
                <p>Thank you for applying to become a tutor. Our team is reviewing your application and will get back to you soon.</p>
            <?php else: ?>
                <h2>Application Status Unknown</h2>
                <p>Please contact support for more information.</p>
            <?php endif; ?>
        </main>
    </div>
    <script type="module" src="/public/js/header.js"></script>
</body>

</html>