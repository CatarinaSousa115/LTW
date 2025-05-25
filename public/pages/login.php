<?php
session_start();

header("Content-Security-Policy: default-src 'self'");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database configuration
$database_path = __DIR__ . '/../../database/database.db';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid CSRF token.";
    } else {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        try {
            $db = new PDO("sqlite:$database_path");
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $db->prepare("SELECT id, email, password, role, application_status FROM User WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['application_status'] = $user['application_status'];

                // Redirect based on role and application status
                if (($user['role'] === 'tutor' || $user['role'] === 'both') && $user['application_status'] === 'pending') {
                    header("Location: /public/pages/application_pending.php");
                } elseif ($user['role'] === 'tutee') {
                    header("Location: /private/dashboard.php");
                } else {
                    header("Location: /private/dashboard.php");
                }
                exit();
            } else {
                $error = "Invalid email or password";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Database error. Please try again later.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="../style/login.css" />
</head>

<body>
    <a href="/index.html" id="logo">EUREKA</a>

    <div class="login-wrapper">
        <div class="login-container">
            <h2>Log In</h2>

            <?php if (!empty($error)): ?>
                <div class="error-message" style="color: red; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form class="login-form" action="login.php" method="POST">
                <input type="email" placeholder="Email" name="email" value="<?php echo htmlspecialchars($email); ?>" required />
                <input type="password" placeholder="Password" name="password" required />
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <button type="submit">Log In</button>
            </form>

            <div class="signup-message">
                Don't have an account?
                <br />
                <a href="signup.php">
                    <button class="signup-btn">Sign Up</button>
                </a>
            </div>
        </div>
    </div>
</body>

</html>