<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Not authenticated.");
}

$user_id = $_SESSION['user_id'];
$other_id = $_GET['with'] ?? null;

if (!$other_id) die("No user selected.");

$stmt = $pdo->prepare("SELECT name FROM User WHERE id = ?");
$stmt->execute([$other_id]);
$other_user = $stmt->fetch();

if (!$other_user) die("User not found.");

$stmt = $pdo->prepare("SELECT * FROM Message
                       WHERE (sender_id = ? AND receiver_id = ?)
                          OR (sender_id = ? AND receiver_id = ?)
                       ORDER BY timestamp ASC");
$stmt->execute([$user_id, $other_id, $other_id, $user_id]);
$messages = $stmt->fetchAll();
?>

        <?php
$photo_path = 'images/tutors/default.jpg';
    
    if (!empty($user['photo'])) {
        if (file_exists(__DIR__ . '/../../public/' . $user['photo'])) {
            $photo_path = $user['photo'];
        }
        
        elseif (file_exists(__DIR__ . '/../../public/images/tutors/' . basename($user['photo']))) {
            $photo_path = 'images/tutors/' . basename($user['photo']);
        }

        else {
            $possible_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            foreach ($possible_extensions as $ext) {
                $test_path = 'images/tutors/' . $user_id . '.' . $ext;
                if (file_exists(__DIR__ . '/../../public/' . $test_path)) {
                    $photo_path = $test_path;
                    break;
                }
            }
        }
    }
    ?>

        <img src="../../public/<?= htmlspecialchars($photo_path) ?>" alt="Profile Picture" class="profile-pic" />
    


<h2> <?= htmlspecialchars($other_user['name']) ?></h2>

<div class="chat-box">
<?php foreach ($messages as $msg): ?>
    <div class="<?= $msg['sender_id'] == $user_id ? 'sent' : 'received' ?>">
        <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
        <small><?= htmlspecialchars($msg['timestamp']) ?></small>
    </div>
<?php endforeach; ?>
</div>

<form action="send_message.php" method="post">
    <input type="hidden" name="receiver_id" value="<?= $other_id ?>">
    <textarea name="message" required></textarea>
    <button type="submit">Send</button>
</form>