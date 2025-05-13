<?php
session_start();

// Database configuration
$database_path = __DIR__ . '/../database/database.db';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        $db = new PDO("sqlite:$database_path");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("SELECT id, email, password FROM User WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password === $user['password']) { // Remove this comparison in production!
            $_SESSION['user_id'] = $user['id'];
            
            // Successful login with JS redirection
            echo '
            <!DOCTYPE html>
            <html>
            <head>
                <script>
                    sessionStorage.setItem("isLoggedIn", "true");
                    window.location.href = "mainPage.html";
                </script>
            </head>
            <body>
                <p>Login successful. Redirecting...</p>
            </body>
            </html>
            ';
            exit();
        } else {
            $error = "Invalid email or password";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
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
    <div id="logo">EUREKA</div>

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