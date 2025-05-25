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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_session_id'])) {
    $sessionId = (int)$_POST['delete_session_id'];

    try {
        // Check if the session is booked
        $bookedStmt = $pdo->prepare("
            SELECT COUNT(*) AS booking_count 
            FROM Subscription 
            WHERE session_id = :session_id
        ");
        $bookedStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
        $bookedStmt->execute();
        $bookingCount = $bookedStmt->fetchColumn();

        if ($bookingCount > 0) {
            throw new Exception("This session cannot be deleted because it has users booked.");
        }

        // Delete the session
        $deleteStmt = $pdo->prepare("DELETE FROM TutoringSession WHERE id = :session_id");
        $deleteStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
        $deleteStmt->execute();

        // Redirect to avoid form resubmission
        header("Location: manage_sessions.php");
        exit();
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

// Search functionality
$searchSessionId = $_GET['search_session_id'] ?? null;
$searchUserName = $_GET['search_user_name'] ?? null;

$query = "
    SELECT 
        TutoringSession.id AS session_id, 
        User.id AS user_id, 
        User.name AS user_name, 
        TutoringSession.title AS session_title
    FROM TutoringSession
    JOIN User ON TutoringSession.user_id = User.id
";

$conditions = [];
$params = [];

if ($searchSessionId) {
    $conditions[] = "TutoringSession.id = :search_session_id";
    $params[':search_session_id'] = $searchSessionId;
}

if ($searchUserName) {
    $conditions[] = "User.name LIKE :search_user_name";
    $params[':search_user_name'] = "%$searchUserName%";
}

if ($conditions) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$stmt = $pdo->prepare($query);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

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
        <?php if (isset($errorMessage)): ?>
            <div class="error-message"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <div class="search-bar">
            <form method="GET" action="manage_sessions.php">
                <input type="text" name="search_session_id" placeholder="Search by Session ID" value="<?= htmlspecialchars($searchSessionId) ?>">
                <input type="text" name="search_user_name" placeholder="Search by User Name" value="<?= htmlspecialchars($searchUserName) ?>">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Session ID</th>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Session Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $session): ?>
                    <tr>
                        <td><?= htmlspecialchars($session['session_id']) ?></td>
                        <td><?= htmlspecialchars($session['user_id']) ?></td>
                        <td><?= htmlspecialchars($session['user_name']) ?></td>
                        <td><?= htmlspecialchars($session['session_title']) ?></td>
                        <td>
                            <a href="/public/pages/sessionDetails.php?id=<?= $session['session_id'] ?>" class="details-button">Details</a>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this session?');">
                                <input type="hidden" name="delete_session_id" value="<?= $session['session_id'] ?>">
                                <button type="submit" class="delete-button">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script type="module" src="/public/js/header.js"></script>

</body>

</html>