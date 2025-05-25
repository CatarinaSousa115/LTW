<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'tutor' || $_SESSION['role'] == 'both' || $_SESSION['role'] == 'admin') {
    header('Location: login.php');
    exit();
}

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $start_time = $_POST['start_time'] ?? '';
        $end_time = $_POST['end_time'] ?? '';

        // Validação simples
        if (empty($title) || empty($description) || $price <= 0 || empty($start_time) || empty($end_time)) {
            throw new Exception("Please fill in all required fields correctly.");
        }

        if (strtotime($start_time) <= time()) {
            throw new Exception("Start time must be in the future.");
        }
        
        if (strtotime($end_time) <= strtotime($start_time)) {
            throw new Exception("End time must be after start time.");
        }

        if (!isset($_FILES['session_photo']) || $_FILES['session_photo']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("You must upload a photo for the session.");
        }

        $uploadDir = __DIR__ . '/../public/images/sessions/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $ext = pathinfo($_FILES['session_photo']['name'], PATHINFO_EXTENSION);
        $photoName = uniqid('session_') . '.' . $ext;
        $destPath = $uploadDir . $photoName;
        move_uploaded_file($_FILES['session_photo']['tmp_name'], $destPath);

        $dbPath = __DIR__ . '/../database/database.db';
        $db = new PDO("sqlite:$dbPath");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("
            INSERT INTO TutoringSession (user_id, title, description, price, start_time, end_time, photo)
            VALUES (:user_id, :title, :description, :price, :start_time, :end_time, :photo)
        ");
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
            ':photo' => $photoName
        ]);

        header("Location: /private/tutee/schedule.php");
        exit();
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create New Session</title>
  <link rel="stylesheet" href="../style/header.css" />
  <link rel="stylesheet" href="/public/style/createSession.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
</head>

<body>
  <div id="header-placeholder"></div>

  <main class="session-details">
    <article class="session-card">

      <header class="session-header">
        <h1>Create New Tutoring Session</h1>
      </header>

      <section class="session-content">

        <?php if ($errorMessage): ?>
          <p class="error-message" role="alert">
            <?= htmlspecialchars($errorMessage) ?>
          </p>
        <?php endif; ?>

        <?php if ($successMessage): ?>
          <p class="success-message" role="alert">
            <?= htmlspecialchars($successMessage) ?>
          </p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="createSessionForm">

          <div class="section">
            <label for="title">Title *</label><br />
            <input type="text" id="title" name="title" required maxlength="255" />
          </div>

          <div class="section">
            <label for="description">Description *</label><br />
            <textarea id="description" name="description" required rows="5"></textarea>
          </div>

          <div class="section">
            <label for="price">Price (€) *</label><br />
            <input type="number" id="price" name="price" min="0.01" step="0.01" required />
          </div>

          <div class="section">
            <label for="start_time">Start Time *</label><br />
            <input type="datetime-local" id="start_time" name="start_time" required />
          </div>

          <div class="section">
            <label for="end_time">End Time *</label><br />
            <input type="datetime-local" id="end_time" name="end_time" required />
          </div>

          <div class="section">
            <label for="session_photo">Session Photo *</label><br />
            <input type="file" id="session_photo" name="session_photo" accept="image/*" required />
          </div>

          <button type="submit" class="book-button">Create Session</button>

        </form>
      </section>

    </article>
  </main>

  <script type="module" src="/public/js/header.js"></script>
</body>

</html>