<?php
session_start();

// Database configuration
$database_path = __DIR__ . '/../../database/database.db';

// Initialize variables
$name = $email = $password = $confirm_password = $phone = '';
$errors = [];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm-password']);
    $is_tutor = isset($_POST['role']) && in_array('tutor', $_POST['role']) ? 1 : 0;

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
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    if (!isset($_POST['role'])) {
        $errors['role'] = 'Please select at least one role';
    }

    // If no errors, proceed with DB operation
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

            // If still no errors, insert user
            if (empty($errors)) {
                // In production, use password_hash($password, PASSWORD_DEFAULT)
                $stmt = $db->prepare("
                    INSERT INTO User (name, email, password, phone_number, is_tutor, hours)
                    VALUES (:name, :email, :password, :phone, :is_tutor, 0)
                ");

                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':email', $email);
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt->bindParam(':password', $hashedPassword);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':is_tutor', $is_tutor, PDO::PARAM_INT);

                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $db->lastInsertId();

                    if ($is_tutor) {
                        // TODO: if is tutor, redirect to tutor dashboard
                    } else {
                        header("Location: /pages/loader.php");
                    }
                    exit();
                }
            }

        } catch (PDOException $e) {
            $errors['database'] = 'Database error: ' . $e->getMessage();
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
    <a href="../index.html" id="logo">EUREKA</a>
</div>

<div class="signup-wrapper">
    <div class="signup-container">
        <h2>Create Your Account</h2>

        <?php if (!empty($errors['database'])): ?>
            <div class="error-message" style="color: red; margin-bottom: 15px;">
                <?php echo htmlspecialchars($errors['database']); ?>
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
                    <label><input type="checkbox" name="role[]" value="tutee" id="tutee" <?php echo (isset($_POST['role']) && in_array('tutee', $_POST['role'])) ? 'checked' : ''; ?> /> Learn (Tutee)</label>
                    <label><input type="checkbox" name="role[]" value="tutor" id="tutor" <?php echo (isset($_POST['role']) && in_array('tutor', $_POST['role'])) ? 'checked' : ''; ?> /> Teach (Tutor)</label>
                </div>
                <?php if (!empty($errors['role'])): ?>
                    <div style="color: red;"><?php echo htmlspecialchars($errors['role']); ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" id="signup-btn2">Sign Up</button>

            <div class="switch">
                Already have an account? <a href="login.php">Log in</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
