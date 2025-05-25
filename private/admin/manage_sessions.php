<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_login();

// Ensure the user is an admin
if (get_user_role() !== 'admin') {
    header("Location: /public/pages/login.html");
    exit();
}

// Fetch sessions and associated user details
$stmt = $pdo->prepare("
    SELECT 
        TutoringSession.id AS session_id, 
        User.id AS user_id, 
        User.name AS user_name, 
        TutoringSession.title AS session_title
    FROM TutoringSession
    JOIN User ON TutoringSession.user_id = User.id
");
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sessions</title>
    <link rel="stylesheet" href="/public/style/header.css">
    <link rel="stylesheet" href="/public/style/manage_sessions.css">
</head>

<body>
    <header id="header-placeholder"></header>

    <div class="manage-sessions-box">
        <h2>Manage Sessions</h2>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Session Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $session): ?>
                    <tr>
                        <td><?= htmlspecialchars($session['user_id']) ?></td>
                        <td><?= htmlspecialchars($session['user_name']) ?></td>
                        <td><?= htmlspecialchars($session['session_title']) ?></td>
                        <td>
                            <a href="/public/pages/sessionDetails.php?session_id=<?= $session['session_id'] ?>" class="details-button">Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script type="module" src="/public/js/header.js"></script>

</body>

</html>