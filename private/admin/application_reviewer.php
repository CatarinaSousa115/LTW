<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

require_login();

if (get_user_role() !== 'admin') {
    header("Location: /pages/unauthorized.html");
    exit();
}

$pdo = new PDO("sqlite:" . __DIR__ . '/../../database/database.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch pending tutor applications
$stmt = $pdo->query("SELECT ta.id AS application_id, u.id AS user_id, u.name, u.email, ta.bio, ta.experience, ta.submitted_at
                     FROM TutorApplication ta
                     JOIN User u ON ta.user_id = u.id
                     WHERE ta.status = 'Pending'");
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $applicationId = $_POST['application_id'];
    $action = $_POST['action']; // 'accept' or 'reject'

    // Fetch application details
    $stmt = $pdo->prepare("SELECT * FROM TutorApplication WHERE id = ?");
    $stmt->execute([$applicationId]);
    $application = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$application) {
        die("Application not found.");
    }

    $userId = $application['user_id'];

    if ($action === 'accept') {
        // Update user role and application status
        $stmt = $pdo->prepare("UPDATE User SET role = CASE 
                                    WHEN role = 'probation' THEN 'tutor'
                                    WHEN role = 'tutee' THEN 'both'
                                END, application_status = 'accepted' WHERE id = ?");
        $stmt->execute([$userId]);

        // Update application status
        $stmt = $pdo->prepare("UPDATE TutorApplication SET status = 'Accepted' WHERE id = ?");
        $stmt->execute([$applicationId]);
    } elseif ($action === 'reject') {
        // Update application status
        $stmt = $pdo->prepare("UPDATE TutorApplication SET status = 'Rejected' WHERE id = ?");
        $stmt->execute([$applicationId]);

        // Reset user's application_status to 'rejected'
        $stmt = $pdo->prepare("UPDATE User SET application_status = 'rejected' WHERE id = ?");
        $stmt->execute([$userId]);
    }

    // Redirect to refresh the page
    header("Location: application_reviewer.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Reviewer</title>
    <link rel="stylesheet" href="/public/style/application_reviewer.css">
</head>

<body>
    <header id="header-placeholder"></header>
    <main class="application-reviewer">
        <h2>Pending Applications</h2>
        <div class="table-container">
            <?php if (empty($applications)): ?>
                <p class="no-data-message">No pending applications.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Submitted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td><?= htmlspecialchars($app['name']) ?></td>
                                <td><?= htmlspecialchars($app['email']) ?></td>
                                <?php
                                    $date = new DateTime($app['submitted_at'], new DateTimeZone('UTC'));
                                    $date->setTimezone(new DateTimeZone('Europe/Lisbon'));
                                ?>
                                <td><?= $date->format('d/m/Y H:i:s') ?></td>
                                <td>
                                    <a href="view_application.php?id=<?= $app['application_id'] ?>" class="application-button">Application</a>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="application_id" value="<?= $app['application_id'] ?>">
                                        <button type="submit" name="action" value="accept" class="accept-button">Accept</button>
                                    </form>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="application_id" value="<?= $app['application_id'] ?>">
                                        <button type="submit" name="action" value="reject" class="reject-button">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
    <script type="module" src="/public/js/header.js"></script>

</body>

</html>