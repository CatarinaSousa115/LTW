<?php
require __DIR__ . '/../db.php';

$q = trim($_GET['q'] ?? '');

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT name FROM User WHERE name LIKE ? LIMIT 10");
$stmt->execute(["$q%"]);
$names = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($names);