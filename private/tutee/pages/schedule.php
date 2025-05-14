// Prototype just for testing

<?php
session_start();

// Mock user login (for testing only)
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'tutee';

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tutee') {
    header("Location: /pages/login.html");
    exit();
}

// Dummy schedule data
$sessions = [
    [
        'subject' => 'Math',
        'tutor' => 'Jane Doe',
        'date' => 'May 16, 2025',
        'time' => '2:00 PM – 3:00 PM',
        'link' => '#',
    ],
    [
        'subject' => 'History',
        'tutor' => 'John Smith',
        'date' => 'May 18, 2025',
        'time' => '1:00 PM – 2:00 PM',
        'link' => '#',
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }
        .session {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .session h3 {
            margin-top: 0;
        }
        .btn {
            display: inline-block;
            margin-top: 10px;
            background: #1761FF;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h1>📅 My Schedule</h1>

<?php foreach ($sessions as $session): ?>
    <div class="session">
        <h3><?= htmlspecialchars($session['subject']) ?></h3>
        <p><strong>Tutor:</strong> <?= htmlspecialchars($session['tutor']) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($session['date']) ?></p>
        <p><strong>Time:</strong> <?= htmlspecialchars($session['time']) ?></p>
        <a class="btn" href="<?= htmlspecialchars($session['link']) ?>">Join Session</a>
    </div>
<?php endforeach; ?>

</body>
</html>
