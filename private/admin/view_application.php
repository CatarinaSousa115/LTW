<?php
session_start();
require_once __DIR__ . '/../../private/auth.php';
require_once __DIR__ . '/../../private/db.php';

// Ensure the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: /public/pages/login.html");
    exit();
}

// Get the application ID from the query string
$application_id = $_GET['id'] ?? null;

if (!$application_id) {
    die("Application ID is required.");
}

try {
    // Fetch application details
    $stmt = $pdo->prepare("
        SELECT 
            User.name, 
            User.email, 
            User.phone_number, 
            TutorApplication.bio, 
            TutorApplication.experience, 
            TutorApplication.submitted_at 
        FROM TutorApplication
        JOIN User ON TutorApplication.user_id = User.id
        WHERE TutorApplication.id = :id
    ");
    $stmt->bindValue(':id', $application_id, PDO::PARAM_INT);
    $stmt->execute();
    $application = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$application) {
        die("Application not found.");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application</title>
    <link rel="stylesheet" href="/public/style/view_application.css">
    <link rel="stylesheet" href="/public/style/header.css">

</head>

<body>
    <header id="header-placeholder"></header>
    <div class="application-wrapper">
        <div class="application-container">
            <h2>Application Details</h2>
            <div class="input-group">
                <label for="name">Full Name</label>
                <div class="readonly-box"><?= htmlspecialchars($application['name']) ?></div>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <div class="readonly-box"><?= htmlspecialchars($application['email']) ?></div>
            </div>

            <div class="input-group">
                <label for="phone">Phone Number</label>
                <div class="readonly-box"><?= htmlspecialchars($application['phone_number']) ?></div>
            </div>

            <div class="input-group">
                <label for="bio">Bio</label>
                <div class="readonly-box"><?= nl2br(htmlspecialchars($application['bio'])) ?></div>
            </div>

            <div class="input-group">
                <label for="experience">Experience</label>
                <div class="readonly-box"><?= nl2br(htmlspecialchars($application['experience'])) ?></div>
            </div>

            <div class="input-group">
                <label for="submitted_at">Submitted At</label>
                <div class="readonly-box"><?= htmlspecialchars($application['submitted_at']) ?></div>
            </div>

            <div class="action-buttons">
                <a href="application_reviewer.php" class="back-button">Back to Applications</a>
            </div>
        </div>
    </div>
    <script type="module" src="/public/js/header.js"></script>
</body>

</html>