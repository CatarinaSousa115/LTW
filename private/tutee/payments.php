<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

require_login();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT 
        \"Transaction\".id,
        \"Transaction\".amount,
        \"Transaction\".status,
        \"Transaction\".timestamp,
        TutoringSession.title AS subject,
        TutoringSession.photo,
        U1.id AS client_id,
        U2.id AS tutor_id,
        U1.name AS client_name,
        U2.name AS tutor_name
    FROM \"Transaction\"
    JOIN TutoringSession ON \"Transaction\".session_id = TutoringSession.id
    JOIN User U1 ON \"Transaction\".client_id = U1.id
    JOIN User U2 ON \"Transaction\".tutor_id = U2.id
    WHERE \"Transaction\".client_id = :user_id OR \"Transaction\".tutor_id = :user_id
    ORDER BY \"Transaction\".timestamp DESC
");

$stmt->execute([':user_id' => $user_id]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Payments</title>
    <link rel="stylesheet" href="/public/style/header.css" />
    <link rel="stylesheet" href="/public/style/schedule.css" />
    <style>
        .session {
            position: relative;
        }

        .transaction-amount {
            position: absolute;
            top: 20px;
            right: 24px;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .amount-positive {
            color: green;
        }

        .amount-negative {
            color: red;
        }

        @media (max-width: 600px) {
            .transaction-amount {
                position: static;
                margin-top: 10px;
                text-align: center;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>

<div id="header-placeholder"></div>

<main class="schedule-container">
    <h1>💰 My Payments</h1>

    <?php if (empty($transactions)): ?>
        <p>You have no transactions yet.</p>
    <?php else: ?>
        <div class="sessions">
        <?php foreach ($transactions as $tx): ?>
            <?php
                $photo = htmlspecialchars($tx['photo'] ?? 'default.jpg');
                $imagePath = "/public/images/sessions/$photo";
                $isClient = $user_id == $tx['client_id'];
                $amountClass = $isClient ? 'amount-negative' : 'amount-positive';
                $amountPrefix = $isClient ? '-' : '+';
            ?>
            <div class="session">
                <img src="<?= $imagePath ?>" alt="Session Image" class="session-image">
                <div class="session-content">
                    <h3><?= htmlspecialchars($tx['subject']) ?></h3>
                    <p><strong>Status:</strong> <?= htmlspecialchars($tx['status']) ?></p>
                    <p><strong>Client:</strong> <?= htmlspecialchars($tx['client_name']) ?></p>
                    <p><strong>Tutor:</strong> <?= htmlspecialchars($tx['tutor_name']) ?></p>
                    <p><strong>Date:</strong> <?= date('Y-m-d', strtotime($tx['timestamp'])) ?></p>
                    <p><strong>Time:</strong> <?= date('H:i', strtotime($tx['timestamp'])) ?></p>
                </div>
                <div class="transaction-amount <?= $amountClass ?>">
                    <?= $amountPrefix ?>€<?= number_format($tx['amount'], 2) ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
    fetch('/public/pages/header.php')
        .then(res => res.text())
        .then(data => {
            document.getElementById('header-placeholder').innerHTML = data;

            const script = document.createElement('script');
            script.src = '/public/js/header.js';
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

</body>
</html>
