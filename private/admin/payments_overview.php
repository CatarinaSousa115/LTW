<?php
session_start();

require_once __DIR__ . '/../../private/auth.php';
require_once __DIR__ . '/../../private/db.php';

// Ensure the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Admins only.");
}

// Fetch all transactions from the database
$transactions = [];
try {
    $stmt = $pdo->query('SELECT id, session_id, client_id, tutor_id, amount, status, timestamp FROM "Transaction" ORDER BY timestamp DESC');
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching transactions: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments Overview</title>
    <link rel="stylesheet" href="/public/style/header.css">
    <link rel="stylesheet" href="/public/style/payments_overview.css">
</head>

<body>
    <header id="header-placeholder"></header>
    <div class="payments-overview-box">
        <h2>Payments Overview</h2>
        <?php if (empty($transactions)): ?>
            <p class="no-data-message">No payments have been made yet.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Session ID</th>
                            <th>Client ID</th>
                            <th>Tutor ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?= htmlspecialchars($transaction['id']) ?></td>
                                <td><?= htmlspecialchars($transaction['session_id']) ?></td>
                                <td><?= htmlspecialchars($transaction['client_id']) ?></td>
                                <td><?= htmlspecialchars($transaction['tutor_id']) ?></td>
                                <td>$<?= number_format($transaction['amount'], 2) ?></td>
                                <td><?= htmlspecialchars($transaction['status']) ?></td>
                                <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($transaction['timestamp']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <script type="module" src="/public/js/header.js"></script>

</body>

</html>