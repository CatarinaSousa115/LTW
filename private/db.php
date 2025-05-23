<?php
// Connection to database
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}
?>
