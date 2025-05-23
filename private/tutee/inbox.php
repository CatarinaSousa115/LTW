<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to view messages.");
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT u.id AS user_id, u.name AS sender_name, u.photo, MAX(m.timestamp) AS last_message_time
    FROM Message m
    JOIN User u ON (CASE WHEN m.sender_id = ? THEN m.receiver_id = u.id ELSE m.sender_id = u.id END)
    WHERE m.sender_id = ? OR m.receiver_id = ?
    GROUP BY u.id, u.name, u.photo
    ORDER BY last_message_time DESC
");
$stmt->execute([$user_id, $user_id, $user_id]);
$conversations = $stmt->fetchAll();;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inbox</title>
    <link rel="stylesheet" href="/public/style/inbox.css">
    <link rel="stylesheet" href="../../public/style/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>


<body>
    <header id="header-placeholder"></header>
    
    <main class="Inbox">
        
        <h2>Your Inbox</h2>
        
        
        <ul>
        <?php foreach ($conversations as $conv): ?>
            <li>
                <a href="chat.php?with=<?= $conv['user_id'] ?>">
                    <?php
                
                $photo_path = 'images/tutors/default.jpg';
                
                if (!empty($conv['photo'])) {
                    if (file_exists(__DIR__ . '/../../public/' . $conv['photo'])) {
                        $photo_path = $conv['photo'];
                    }
                    
                    elseif (file_exists(__DIR__ . '/../../public/images/tutors/' . basename($conv['photo']))) {
                        $photo_path = 'images/tutors/' . basename($conv['photo']);
                    }
                    
                    else {
                        $possible_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                        foreach ($possible_extensions as $ext) {
                            $test_path = 'images/tutors/' . $conv['user_id'] . '.' . $ext;
                            if (file_exists(__DIR__ . '/../../public/' . $test_path)) {
                                $photo_path = $test_path;
                                break;
                            }
                        }
                    }
                }
                ?>

<img src="../../public/<?= htmlspecialchars($photo_path) ?>" alt="Profile Picture" class="profile-pic" />

<?= htmlspecialchars($conv['sender_name']) ?>

</a>
</li>
<?php endforeach; ?>
</ul>

<p ><a class="newMessage" href="compose.php">Send a new message</a></p>

<script type="module" src="/public/js/header.js"></script>
</body>
</html>