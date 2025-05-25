<?php
session_start();

header("Content-Security-Policy: default-src 'self'");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$dbPath = __DIR__ . '/../database/database.db';
$db = new PDO("sqlite:$dbPath");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$sessionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sessionId <= 0) {
    echo "Invalid session ID.";
    exit();
}

$stmt = $db->prepare("SELECT * FROM TutoringSession WHERE id = :id");
$stmt->bindParam(':id', $sessionId, PDO::PARAM_INT);
$stmt->execute();
$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    echo "Session not found.";
    exit();
}

if ($_SESSION['user_id'] !== $session['user_id'] && (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin'])) {
    echo "Access denied.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo "Invalid CSRF token.";
        exit();
    }

    $title = trim(strip_tags($_POST['title']));
    $description = trim(strip_tags($_POST['description']));
    $price = (float)$_POST['price'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if (empty($title) || empty($description) || empty($start_time) || empty($end_time)) {
        echo "All fields are required.";
        exit();
    }

    if (!is_numeric($price) || $price < 0) {
        echo "Invalid price value.";
        exit();
    }

    $startTimestamp = strtotime($start_time);
    $endTimestamp = strtotime($end_time);

    if ($startTimestamp === false || $endTimestamp === false) {
        echo "Invalid date format.";
        exit();
    }

    if ($startTimestamp >= $endTimestamp) {
        echo "Start time must be before end time.";
        exit();
    }

    $updateStmt = $db->prepare("
        UPDATE TutoringSession
        SET title = :title,
            description = :description,
            price = :price,
            start_time = :start_time,
            end_time = :end_time
        WHERE id = :id
    ");

    $updateStmt->bindParam(':title', $title);
    $updateStmt->bindParam(':description', $description);
    $updateStmt->bindParam(':price', $price);
    $updateStmt->bindParam(':start_time', $start_time);
    $updateStmt->bindParam(':end_time', $end_time);
    $updateStmt->bindParam(':id', $sessionId, PDO::PARAM_INT);
    $updateStmt->execute();

    // Handle image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedfileExtensions)) {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($fileTmpPath);
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($mimeType, $allowedMimeTypes)) {
                echo "Invalid image type.";
                exit();
            }

            $newFileName = 'session_' . $sessionId . '.' . $fileExtension;
            $uploadFileDir = __DIR__ . '/../../uploads/';
            $dest_path = $uploadFileDir . $newFileName;

            if (!file_exists($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $relativePath = 'uploads/' . $newFileName;
                $updateImageStmt = $db->prepare("UPDATE TutoringSession SET image_path = :image_path WHERE id = :id");
                $updateImageStmt->bindParam(':image_path', $relativePath);
                $updateImageStmt->bindParam(':id', $sessionId, PDO::PARAM_INT);
                $updateImageStmt->execute();
            } else {
                echo "Error moving the uploaded file.";
                exit();
            }
        } else {
            echo "Upload failed. Allowed file types: " . implode(", ", $allowedfileExtensions);
            exit();
        }
    }

    header("Location: sessionDetails.php?id=$sessionId");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Session</title>
    <link rel="stylesheet" href="/public/style/editSession.css">
</head>
<body>
    <header id="header-placeholder"></header>
    
    <main class="session-details">
      <article class="session-card">
        <header class="session-header">
          <h1>Edit Session</h1>
        </header>
        <section class="session-content">
          <form method="POST" enctype="multipart/form-data">
              <label>Title:<br>
                  <input type="text" name="title" value="<?php echo htmlspecialchars($session['title']); ?>" required>
              </label><br><br>

              <label class="description">Description:<br>
                  <textarea name="description" required><?php echo htmlspecialchars($session['description']); ?></textarea>
              </label><br><br>

              <label class="decripiton">Price (€):<br>
                  <input type="number" name="price" step="0.01" value="<?php echo $session['price']; ?>" required>
              </label><br><br>

              <label>Start Time:<br>
                  <input type="datetime-local" name="start_time" value="<?php echo date('Y-m-d\TH:i', strtotime($session['start_time'])); ?>" required>
              </label><br><br>

              <label>End Time:<br>
                  <input type="datetime-local" name="end_time" value="<?php echo date('Y-m-d\TH:i', strtotime($session['end_time'])); ?>" required>
              </label><br><br>

              <label>Image:<br>
                  <input type="file" name="image">
              </label><br><br>

              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

              <button type="submit">Save Changes</button>
          </form>
        </section>
      </article>
    </main>

    <script type="module" src="/public/js/header.js"></script>
</body>
</html>