<?php 
require_once __DIR__ . '/auth.php';
require_login();

if (get_user_role() !== 'admin') {
    header("Location: /pages/unauthorized.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['user_id'];

    $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
    $stmt->execute([$userId]);

    echo "User promoted to admin.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/private/admin/promote_user.php" method="POST">
    <label>User ID to promote:</label>
    <input type="text" name="user_id">
    <button type="submit">Promote</button>
</form>

</body>
</html>
