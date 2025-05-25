<?php

session_start();

// Security headers
header("Content-Security-Policy: default-src 'self'");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$database_path = __DIR__ . '/../../database/database.db';

try {
    $pdo = new PDO("sqlite:$database_path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $errors = [];
    $success = false;

    // ALWAYS fetch user data first, before any processing
    $stmt = $pdo->prepare("SELECT * FROM User WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "User not found.";
        exit();
    }

    // CSRF token generation
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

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

        // Validate file type and size
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Only JPG, PNG, and GIF files are allowed'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'File size must be less than 2MB'];
        }

        // Create the target directory if it doesn't exist
        $target_dir = __DIR__ . '/../../public/images/tutors/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        // Get file extension
        $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $user_id . '.' . $file_ext;
        $target_path = $target_dir . $filename;

        // Move the uploaded file
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            // Update database with just the filename (no path)
            $stmt = $pdo->prepare("UPDATE User SET photo = ? WHERE id = ?");
            $stmt->execute([$filename, $user_id]);

            return ['success' => true, 'message' => 'Photo uploaded successfully', 'filename' => $filename];
        } else {
            return ['success' => false, 'message' => 'Error moving uploaded file'];
        }
    }

    // Handle photo deletion
    function deletePhoto($pdo, $user_id) {
        $target_dir = __DIR__ . '/../../public/images/tutors/';

        // Find and delete any existing photo with this user_id (regardless of extension)
        $files = glob($target_dir . $user_id . '.*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        // Update database to set photo to empty string or NULL
        $stmt = $pdo->prepare("UPDATE User SET photo = '' WHERE id = ?");
        $stmt->execute([$user_id]);

        return ['success' => true, 'message' => 'Photo deleted successfully'];
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // CSRF token check
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $errors[] = "Invalid CSRF token.";
        }

        // Only process POST if CSRF valid (or errors[] will block update)
        // Handle photo upload if a file was submitted
        if (empty($errors) && isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handlePhotoUpload($pdo, $user_id);
            if (!$uploadResult['success']) {
                $errors[] = $uploadResult['message'];
            } else {
                $success = true;
            }
        }

        // Handle photo deletion if delete button was clicked
        if (empty($errors) && isset($_POST['delete_photo'])) {
            $deleteResult = deletePhoto($pdo, $user_id);
            if ($deleteResult['success']) {
                $success = true;
            } else {
                $errors[] = $deleteResult['message'];
            }
        }

        // Get POST data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone_number = trim($_POST['phone_number'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $experience = trim($_POST['experience'] ?? '');

        // Process subjects only if user is a tutor
        if (($user['role'] === 'tutor' || $user['role'] === 'both') && isset($_POST['subjects'])) {
            $subjects = trim($_POST['subjects'] ?? '');
        }

        // Password change handling
        if (!empty($_POST['current_password'])) {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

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
                // Update user info
                $update = $pdo->prepare("UPDATE User SET name = ?, email = ?, phone_number = ?, bio = ?, experience = ? WHERE id = ?");
                $update->execute([$name, $email, $phone_number, $bio, $experience, $user_id]);

                // Update subjects if tutor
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

                // Update our variables with fresh data
                $name = $user['name'];
                $email = $user['email'];
                $phone_number = $user['phone_number'];
                $bio = $user['bio'];
                $experience = $user['experience'];
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = "Error updating profile: " . $e->getMessage();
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
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="../../public/style/header.css">
    <link rel="stylesheet" href="../../public/style/tutorProfileViewer.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .photo-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .photo-actions button {
            padding: 5px 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div id="header-placeholder"></div>

    <section class="profile">
        <div class="profile-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="profile-top">
                    <?php
                    // Determine the correct photo path
                    $photo_path = 'images/tutors/default.jpg';

                    // Check if photo exists in database
                    $photo_filename = $user['photo'] ?? '';
                    $photo_path = 'images/tutors/default.jpg';

                    if (!empty($photo_filename)) {
                        $potential_path = 'images/tutors/' . $photo_filename;
                        if (file_exists(__DIR__ . '/../../public/' . $potential_path)) {
                            $photo_path = $potential_path;
                        }
                    }
                    ?>
                    <img src="../../public/<?= htmlspecialchars($photo_path) ?>" alt="Profile Picture" class="profile-pic" />
                    <div class="profile-info">
                        <input type="text" name="name" class="editable-input" value="<?= htmlspecialchars($name) ?>" required />
                        <?php if ($user['role'] === 'tutor' || $user['role'] === 'both'): ?>
                            <div class="selected-subjects-display">
                                <?= !empty($userSubjects) ? htmlspecialchars(implode(', ', $userSubjects)) : 'No subjects selected' ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Photo Upload Section -->
                <div class="section">
                    <h3>Profile Picture</h3>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/gif" />
                    <br></br>
                    <small>Upload a JPG, PNG, or GIF image (max 2MB)</small>
                    <div class="photo-actions">
                        <button type="submit" name="upload_photo" class="book-button">Upload Photo</button>
                        <button type="submit" name="delete_photo" class="book-button" style="background-color: #ff4444;">Reset to Default</button>
                    </div>
                </div>

                <!-- About Section -->
                <div class="section">
                    <h3>About</h3>
                    <textarea name="bio" rows="4" class="editable-input"><?= htmlspecialchars($bio) ?></textarea>
                </div>

                <!-- Experience Section -->
                <div class="section">
                    <h3>Teaching Experience</h3>
                    <textarea name="experience" rows="4" class="editable-input"><?= htmlspecialchars($experience) ?></textarea>
                </div>

                <div class="section">
                    <h3>Email</h3>
                    <input type="email" name="email" class="editable-input" value="<?= htmlspecialchars($email) ?>" required />
                </div>

                <div class="section">
                    <h3>Phone Number</h3>
                    <input type="tel" name="phone_number" class="editable-input" value="<?= htmlspecialchars($phone_number) ?>" required />
                </div>

                <?php if ($user['role'] === 'tutor' || $user['role'] === 'both'): ?>
                    <div class="section">
                        <h3>Subjects You Can Teach</h3>
                        <div class="multi-select-container">
                            <ul id="selected-subjects"></ul>
                            <input type="text" id="subjects-input" placeholder="Type to search..." autocomplete="off" />
                            <ul id="suggestions-list" class="suggestions"></ul>
                        </div>
                        <input type="hidden" name="subjects" id="subjects-hidden" value="<?= htmlspecialchars(implode(', ', $userSubjects)) ?>" />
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

            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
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
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        fetch('../../public/pages/header.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('header-placeholder').innerHTML = data;
                const script = document.createElement('script');
                script.src = '../../public/js/header.js';
                document.body.appendChild(script);
            });

        // Subjects selection functionality
        <?php if ($user['role'] === 'tutor' || $user['role'] === 'both'): ?>
            const availableSubjects = <?= json_encode($availableSubjects) ?>;
            const input = document.getElementById("subjects-input");
            const selectedList = document.getElementById("selected-subjects");
            const hiddenInput = document.getElementById("subjects-hidden");
            const suggestionsList = document.getElementById("suggestions-list");

            // Initialize with existing subjects
            let selectedSubjects = hiddenInput.value ? hiddenInput.value.split(', ') : [];

            // Create tags for existing subjects
            selectedSubjects.forEach(subject => {
                if (subject.trim()) createTag(subject.trim());
            });

            function updateHiddenInput() {
                hiddenInput.value = selectedSubjects.filter(s => s.trim()).join(", ");
            }

            function createTag(subject) {
                const li = document.createElement("li");
                li.textContent = subject;

                const removeBtn = document.createElement("span");
                removeBtn.textContent = "×";
                removeBtn.classList.add("remove-btn");

                removeBtn.onclick = () => {
                    selectedSubjects = selectedSubjects.filter(s => s !== subject);
                    selectedList.removeChild(li);
                    updateHiddenInput();
                };

                li.appendChild(removeBtn);
                selectedList.appendChild(li);
            }

            function showSuggestions(value) {
                suggestionsList.innerHTML = "";
                if (!value.trim()) return;

                const filtered = availableSubjects.filter(
                    sub => sub.toLowerCase().includes(value.toLowerCase()) && !selectedSubjects.includes(sub)
                );

                filtered.forEach(subject => {
                    const item = document.createElement("li");
                    item.textContent = subject;
                    item.onclick = () => {
                        if (!selectedSubjects.includes(subject)) {
                            selectedSubjects.push(subject);
                            createTag(subject);
                            updateHiddenInput();
                        }
                        suggestionsList.innerHTML = "";
                        input.value = "";
                    };
                    suggestionsList.appendChild(item);
                });
            }

            input.addEventListener("input", () => {
                showSuggestions(input.value);
            });

            input.addEventListener("keydown", (e) => {
                if (e.key === "Enter") {
                    e.preventDefault();
                    const val = input.value.trim();
                    if (val && !selectedSubjects.includes(val)) {
                        selectedSubjects.push(val);
                        createTag(val);
                        updateHiddenInput();
                    }
                    input.value = "";
                    suggestionsList.innerHTML = "";
                }
            });

            document.addEventListener("click", (e) => {
                if (!e.target.closest(".multi-select-container")) {
                    suggestionsList.innerHTML = "";
                }
            });
        <?php endif; ?>
    </script>

<script type="module" src="/public/js/header.js"></script>
</body>
</html>