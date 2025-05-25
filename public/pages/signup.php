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

// Initialize variables
$name = $email = $password = $confirm_password = $phone = '';
$errors = [];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors['csrf'] = 'Invalid CSRF token';
    } else {
        // Sanitize and validate inputs
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm-password']);

        $role = '';
        $application_status = 'none';

        // Process role selection
        if (isset($_POST['role'])) {
            $role = $_POST['role'];
            if ($role === 'tutee') {
                $application_status = 'none';
            } elseif ($role === 'tutor') {
                $role = 'probation';
                $application_status = 'none';
            } else {
                $errors['role'] = 'Invalid role selected';
            }
        } else {
            $errors['role'] = 'Please select a role';
        }

        // Validation
        if (empty($name)) {
            $errors['name'] = 'Full name is required';
        }
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        if (empty($phone)) {
            $errors['phone'] = 'Phone number is required';
        }
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        }
        if ($password !== $confirm_password) {
            $errors['confirm_password'] = 'Passwords do not match';
        }

        // If no errors, proceed
        if (empty($errors)) {
            try {
                $db = new PDO("sqlite:$database_path");
                $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Check if email already exists
                $stmt = $db->prepare("SELECT id FROM User WHERE email = :email");
                $stmt->bindParam(':email', $email);
                $stmt->execute();
                if ($stmt->fetch()) {
                    $errors['email'] = 'Email already exists';
                }

                // Check if phone number already exists
                $stmt = $db->prepare("SELECT id FROM User WHERE phone_number = :phone");
                $stmt->bindParam(':phone', $phone);
                $stmt->execute();
                if ($stmt->fetch()) {
                    $errors['phone'] = 'Phone number already exists';
                }

                if (empty($errors)) {
                    $stmt = $db->prepare("
                        INSERT INTO User (name, email, password, phone_number, role, application_status)
                        VALUES (:name, :email, :password, :phone, :role, :status)
                    ");

                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt->bindValue(':password', $hashedPassword);
                    $stmt->bindParam(':phone', $phone);
                    $stmt->bindParam(':role', $role);
                    $stmt->bindParam(':status', $application_status);

                    if ($stmt->execute()) {
                        // Get the newly created user ID
                        $user_id = $db->lastInsertId();

                        // Store user info in session
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['role'] = $role;
                        $_SESSION['email'] = $email;
                        $_SESSION['name'] = $name;

                        // Redirect based on role
                        if ($role === 'probation' || $application_status === 'pending') {
                            header("Location: tutorApplication.php");
                        } else {
                            header("Location: ../../private/index.php");
                        }
                        exit();
                    }
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors['database'] = 'Database error. Please try again later.';
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up - Eureka</title>
    <link rel="stylesheet" href="../style/signup.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

    <div>
        <a href="/index.html" id="logo">EUREKA</a>
    </div>

    <div class="signup-wrapper">
        <div class="signup-container">
            <h2>Create Your Account</h2>

            <?php if (!empty($errors['database'])): ?>
                <div class="error-message" style="color: red; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($errors['database']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors['csrf'])): ?>
                <div class="error-message" style="color: red; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($errors['csrf']); ?>
                </div>
            <?php endif; ?>

            <form class="signup-form" action="signup.php" method="post">
                <div class="input-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required />
                    <?php if (!empty($errors['name'])): ?>
                        <div style="color: red;"><?php echo htmlspecialchars($errors['name']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required />
                    <?php if (!empty($errors['email'])): ?>
                        <div style="color: red;"><?php echo htmlspecialchars($errors['email']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required />
                    <?php if (!empty($errors['phone'])): ?>
                        <div style="color: red;"><?php echo htmlspecialchars($errors['phone']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required />
                    <?php if (!empty($errors['password'])): ?>
                        <div style="color: red;"><?php echo htmlspecialchars($errors['password']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" required />
                    <?php if (!empty($errors['confirm_password'])): ?>
                        <div style="color: red;"><?php echo htmlspecialchars($errors['confirm_password']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <label>I want to...</label>
                    <div class="role-options">
                        <label>
                            <input type="radio" name="role" value="tutee" id="tutee"
                                <?php echo (isset($_POST['role']) && $_POST['role'] === 'tutee') ? 'checked' : ''; ?> />
                            Learn (Tutee)
                        </label>
                        <label>
                            <input type="radio" name="role" value="tutor" id="tutor"
                                <?php echo (isset($_POST['role']) && $_POST['role'] === 'tutor') ? 'checked' : ''; ?> />
                            Teach (Tutor)
                        </label>
                    </div>
                    <?php if (!empty($errors['role'])): ?>
                        <div style="color: red;"><?php echo htmlspecialchars($errors['role']); ?></div>
                    <?php endif; ?>
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <button type="submit" id="signup-btn2">Sign Up</button>

                <div class="switch">
                    Already have an account? <a href="login.php">Log in</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>