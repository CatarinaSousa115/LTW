<?php
session_start();
require 'db_connection.php'; 

if (!isset($_SESSION['user_id'])) {
    die("You need to log in first.");
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['session_id'])) {
    $session_id = $_POST['session_id'];

    $stmt = $pdo->prepare("SELECT start_time, end_time FROM TutoringSession WHERE id = ?");
    $stmt->execute([$session_id]);
    $new_session = $stmt->fetch();

    if (!$new_session) {
        die("Invalid session.");
    }

    $new_start = $new_session['start_time'];
    $new_end = $new_session['end_time'];


    $stmt = $pdo->prepare(
        "SELECT TutoringSession.start_time, TutoringSession.end_time 
         FROM Subscription 
         JOIN TutoringSession ON Subscription.session_id = TutoringSession.id 
         WHERE Subscription.user_id = ?"
    );
    $stmt->execute([$user_id]);
    $sessions = $stmt->fetchAll();

    $conflict = false;
    foreach ($sessions as $s) {
        if ($new_start < $s['end_time'] && $new_end > $s['start_time']) {
            $conflict = true;
            break;
        }
    }

    if ($conflict) {
        echo "<p style='color:red;'>⚠️ You already have a session scheduled at this time.</p>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO Subscription (user_id, session_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $session_id]);
        echo "<p style='color:green;'>✅ Session booked successfully!</p>";
    }
}

$stmt = $pdo->prepare(
    "SELECT id, start_time, end_time FROM TutoringSession
     WHERE id NOT IN (
         SELECT session_id FROM Subscription WHERE user_id = ?
     )
     ORDER BY start_time"
);
$stmt->execute([$user_id]);
$sessions = $stmt->fetchAll();
?>

<h2>Book a Tutoring Session</h2>

<form method="post">
    <label for="session_id">Choose an available session:</label>
    <select name="session_id" id="session_id" required>
        <?php foreach ($sessions as $s): ?>
            <option value="<?= $s['id'] ?>">
                <?= date('d/m/Y H:i', strtotime($s['start_time'])) ?> - <?= date('H:i', strtotime($s['end_time'])) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>
    <button type="submit">Book</button>
</form>