<?php
// Connection to database
try {
<<<<<<< HEAD:private/tutee/db.php
    $pdo = new PDO('sqlite:../../database/database.db');
=======
    $pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
>>>>>>> Admin:private/db.php
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}
?>
