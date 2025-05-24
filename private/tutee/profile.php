<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); 
ini_set('session.use_strict_mode', 1);

session_start();
require_once __DIR__ . '/photo_path.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_id = $_SESSION['user_id'];
$database_path = __DIR__ . '/../../database/database.db';

try {
    $pdo = new PDO("sqlite:$database_path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $errors = [];
    $success = false;

    $stmt = $pdo->prepare("SELECT * FROM User WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header("Location: ../../public/login.php");
        exit();
    }

    $photo_path = getUserPhotoPath($user_id, $user['photo'] ?? null);

    // Initialize variables with user data
    $name = $user['name'] ?? '';
    $email = $user['email'] ?? '';
    $phone_number = $user['phone_number'] ?? '';
    $bio = $user['bio'] ?? '';
    $experience = $user['experience'] ?? '';
    $subjects = '';

    // Handle photo upload
    function handlePhotoUpload($pdo, $user_id) {
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'No file uploaded or upload error'];
        }

        $file = $_FILES['photo'];

        // Validate file size limit (2MB)
        $max_size = 2 * 1024 * 1024;
        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'File size must be less than 2MB'];
        }

        // Validate MIME type using finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($file['tmp_name']);

        $allowed_types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif'
        ];

        if (!array_key_exists($mime_type, $allowed_types)) {
            return ['success' => false, 'message' => 'Only JPG, PNG, and GIF files are allowed'];
        }

        // Create target directory if it doesn't exist
        $target_dir = __DIR__ . '/../../public/images/tutors/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        // Use fixed filename to prevent overwriting arbitrary files
        $extension = $allowed_types[$mime_type];
        $filename = $user_id . '.' . $extension;
        $target_path = $target_dir . $filename;

        // Move uploaded file securely
        if (!move_uploaded_file($file['tmp_name'], $target_path)) {
            return ['success' => false, 'message' => 'Error moving uploaded file'];
        }

        // Optionally, set secure permissions on the uploaded file
        chmod($target_path, 0644);

        // Update database with new photo path
        $stmt = $pdo->prepare("UPDATE User SET photo = ? WHERE id = ?");
        $stmt->execute(['images/tutors/' . $filename, $user_id]);

        return ['success' => true, 'message' => 'Photo uploaded successfully', 'path' => 'images/tutors/' . $filename];
    }

    function deletePhoto($pdo, $user_id) {
        $target_dir = __DIR__ . '/../../public/images/tutors/';

        // Delete any existing photo matching user_id.*
        $files = glob($target_dir . $user_id . '.*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        // Update DB to default photo
        $stmt = $pdo->prepare("UPDATE User SET photo = 'images/tutors/default.jpg' WHERE id = ?");
        $stmt->execute([$user_id]);
        return ['success' => true, 'message' => 'Photo reset to default'];
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // --- SECURITY: Validate CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $errors[] = 'Invalid CSRF token';
        } else {
            // Handle photo upload if file submitted
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = handlePhotoUpload($pdo, $user_id);
                if (!$uploadResult['success']) {
                    $errors[] = $uploadResult['message'];
                } else {
                    $success = true;
                }
            }

            // Handle photo deletion
            if (isset($_POST['delete_photo'])) {
                $deleteResult = deletePhoto($pdo, $user_id);
                if ($deleteResult['success']) {
                    $success = true;
                } else {
                    $errors[] = $deleteResult['message'];
                }
            }

            // Sanitize and validate inputs

            // Name: strip tags, limit length
            $name = filter_var(trim($_POST['name'] ?? ''), FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
            if (empty($name) || strlen($name) > 100) {
                $errors[] = "Name is required and must be less than 100 characters.";
            }

            // Email: validate email format
            $email_raw = trim($_POST['email'] ?? '');
            if (!filter_var($email_raw, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email address.";
            } else {
                $email = $email_raw;
            }

            // Phone number: simple validation (digits, +, -, spaces)
            $phone_number_raw = trim($_POST['phone_number'] ?? '');
            if (!preg_match('/^[0-9+\-\s]{6,20}$/', $phone_number_raw)) {
                $errors[] = "Invalid phone number format.";
            } else {
                $phone_number = $phone_number_raw;
            }

            // Bio and Experience: allow limited HTML or sanitize string
            $bio = filter_var(trim($_POST['bio'] ?? ''), FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
            $experience = filter_var(trim($_POST['experience'] ?? ''), FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);

            // Subjects, only if tutor or both
            if (($user['role'] === 'tutor' || $user['role'] === 'both') && isset($_POST['subjects'])) {
                // Strip tags, limit length
                $subjects_raw = trim($_POST['subjects']);
                $subjects = htmlspecialchars($subjects_raw, ENT_QUOTES, 'UTF-8');
            }

            // Password change handling
            if (!empty($_POST['current_password'])) {
                $current_password = $_POST['current_password'];
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';

                if (!password_verify($current_password, $user['password'])) {
                    $errors[] = "Current password is incorrect";
                } elseif ($new_password !== $confirm_password) {
                    $errors[] = "New passwords do not match";
                } elseif (strlen($new_password) < 8) {
                    $errors[] = "Password must be at least 8 characters";
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $update = $pdo->prepare("UPDATE User SET password = ? WHERE id = ?");
                    $update->execute([$hashed_password, $user_id]);
                    $success = true;
                }
            }

            // Update profile if no errors
            if (empty($errors)) {
                $pdo->beginTransaction();
                try {
                    $update = $pdo->prepare("UPDATE User SET name = ?, email = ?, phone_number = ?, bio = ?, experience = ? WHERE id = ?");
                    $update->execute([$name, $email, $phone_number, $bio, $experience, $user_id]);

                    if (($user['role'] === 'tutor' || $user['role'] === 'both') && !empty($subjects)) {
                        $delete = $pdo->prepare("DELETE FROM UserCategory WHERE user_id = ?");
                        $delete->execute([$user_id]);

                        $subjectList = array_map('trim', explode(',', $subjects));
                        foreach ($subjectList as $subject) {
                            if (!empty($subject)) {
                                $insertCategory = $pdo->prepare("INSERT OR IGNORE INTO Category (name) VALUES (?)");
                                $insertCategory->execute([$subject]);

                                $getCategoryId = $pdo->prepare("SELECT id FROM Category WHERE name = ?");
                                $getCategoryId->execute([$subject]);
                                $category = $getCategoryId->fetch(PDO::FETCH_ASSOC);

                                if ($category) {
                                    $linkUserCategory = $pdo->prepare("INSERT OR IGNORE INTO UserCategory (user_id, category_id) VALUES (?, ?)");
                                    $linkUserCategory->execute([$user_id, $category['id']]);
                                }
                            }
                        }
                    }

                    $pdo->commit();
                    $success = true;

                    // Refresh user data after update
                    $stmt = $pdo->prepare("SELECT * FROM User WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    // Update variables
                    $name = $user['name'];
                    $email = $user['email'];
                    $phone_number = $user['phone_number'];
                    $bio = $user['bio'];
                    $experience = $user['experience'];

                } catch (Exception $e) {
                    $pdo->rollBack();
                    error_log("Profile update error: " . $e->getMessage());
                    $errors[] = "An error occurred while updating your profile.";
                }
            }
        }
    }

    // Fetch user's subjects
    $userSubjects = [];
    if ($user['role'] === 'tutor' || $user['role'] === 'both') {
        $stmt = $pdo->prepare("SELECT c.name FROM Category c JOIN UserCategory uc ON c.id = uc.category_id WHERE uc.user_id = ?");
        $stmt->execute([$user_id]);
        $userSubjects = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    }

    $availableSubjects = [];
    if ($user['role'] === 'tutor' || $user['role'] === 'both') {
        $stmt = $pdo->query("SELECT name FROM Category");
        $availableSubjects = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    }

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    // Do not expose error details to user
    die("An internal error occurred. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link rel="stylesheet" href="../../public/style/header.css">
    <link rel="stylesheet" href="../../public/style/tutorProfileViewer.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
<div id="header-placeholder"></div>

<section class="profile">
    <div class="profile-card">
        <form method="POST" enctype="multipart/form-data">
            <!-- Token CSRF para proteção contra CSRF -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
            <div class="profile-top">
                <img src="../../public/<?= htmlspecialchars($photo_path, ENT_QUOTES, 'UTF-8') ?>" alt="Profile Picture" class="profile-pic" />
                <div class="profile-info">
                    <input type="text" name="name" class="editable-input" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required maxlength="100" />
                    <?php if ($user['role'] === 'tutor' || $user['role'] === 'both'): ?>
                        <div class="selected-subjects-display">
                            <?= !empty($userSubjects) ? htmlspecialchars(implode(', ', $userSubjects), ENT_QUOTES, 'UTF-8') : 'No subjects selected' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Photo Upload Section -->
            <div class="section">
                <h3>Profile Picture</h3>
                <input type="file" name="photo" accept="image/jpeg,image/png,image/gif" />
                <br><br>
                <small>Upload a JPG, PNG, or GIF image (max 2MB)</small>
                <div class="photo-actions">
                    <button type="submit" name="upload_photo" class="book-button">Upload Photo</button>
                    <button type="submit" name="delete_photo" class="book-button" style="background-color: #ff4444;">Reset to Default</button>
                </div>
            </div>

            <!-- About Section -->
            <div class="section">
                <h3>About</h3>
                <textarea name="bio" rows="4" class="editable-input"><?= htmlspecialchars($bio, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <!-- Experience Section -->
            <div class="section">
                <h3>Teaching Experience</h3>
                <textarea name="experience" rows="4" class="editable-input"><?= htmlspecialchars($experience, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="section">
                <h3>Email</h3>
                <input type="email" name="email" class="editable-input" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required />
            </div>

            <div class="section">
                <h3>Phone Number</h3>
                <input type="tel" name="phone_number" class="editable-input" value="<?= htmlspecialchars($phone_number, ENT_QUOTES, 'UTF-8') ?>" required />
            </div>

            <?php if ($user['role'] === 'tutor' || $user['role'] === 'both'): ?>
                <div class="section">
                    <h3>Subjects You Can Teach</h3>
                    <div class="multi-select-container">
                        <ul id="selected-subjects"></ul>
                        <input type="text" id="subjects-input" placeholder="Type to search..." autocomplete="off" />
                        <ul id="suggestions-list" class="suggestions"></ul>
                    </div>
                    <input type="hidden" name="subjects" id="subjects-hidden" value="<?= htmlspecialchars(implode(', ', $userSubjects), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
            <?php endif; ?>

            <div class="section">
                <h3>Change Password</h3>
                <div class="password-change">
                    <input type="password" name="current_password" placeholder="Current Password" class="editable-input" />
                    <input type="password" name="new_password" placeholder="New Password" class="editable-input" />
                    <input type="password" name="confirm_password" placeholder="Confirm New Password" class="editable-input" />
                </div>
                <small>Leave blank to keep current password</small>
            </div>

            <div class="section">
                <button class="book-button" type="submit">💾 Save Changes</button>
            </div>
        </form>

        <?php if (!empty($success)): ?>
            <p style="color: green; padding: 1rem;">Profile updated successfully!</p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="color: red; padding: 1rem;">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script type="module" src="/public/js/header.js"></script>
</body>
</html>