<?php
session_start();

require_once __DIR__ . '/../../private/auth.php';
require_once __DIR__ . '/../../private/db.php'; // Use centralized database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  die("You must be logged in to apply as a tutor.");
}

// Fetch categories from the database
$categories = [];
try {
  $stmt = $pdo->query("SELECT name FROM Category");
  $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
  die("Error fetching categories: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = $_SESSION['user_id'];

  $subjects = $_POST['subjects'] ?? '';
  $bio = $_POST['bio'] ?? '';
  $experience = $_POST['availability'] ?? '';

  // Check the user's current application status and role
  $stmt = $pdo->prepare("SELECT application_status, role FROM User WHERE id = :id");
  $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
  $stmt->execute();
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  $currentStatus = $result['application_status'] ?? '';
  $currentRole = $result['role'] ?? '';

  // Determine if the user is eligible to apply
  if (
    ($currentRole === 'tutee' && ($currentStatus === 'none' || $currentStatus === 'rejected')) ||
    ($currentRole === 'probation' && ($currentStatus === 'rejected' || $currentStatus === 'none'))
  ) {
    // Update the user's application status to 'pending'
    $updateStatus = $pdo->prepare("UPDATE User SET application_status = 'pending' WHERE id = :id");
    $updateStatus->bindValue(':id', $user_id, PDO::PARAM_INT);
    $updateStatus->execute();

    // Insert a new application into the TutorApplication table
    $insertApplication = $pdo->prepare("INSERT INTO TutorApplication (user_id, bio, experience, status) VALUES (:id, :bio, :exp, 'Pending')");
    $insertApplication->bindValue(':id', $user_id, PDO::PARAM_INT);
    $insertApplication->bindValue(':bio', $bio, PDO::PARAM_STR);
    $insertApplication->bindValue(':exp', $experience, PDO::PARAM_STR);
    $insertApplication->execute();

    // Process subjects
    $subjectList = array_map('trim', explode(',', $subjects));

    foreach ($subjectList as $subject) {
      // Insert category if not exists
      $insertCategory = $pdo->prepare("INSERT OR IGNORE INTO Category (name) VALUES (:name)");
      $insertCategory->bindValue(':name', $subject, PDO::PARAM_STR);
      $insertCategory->execute();

      // Get category ID
      $getCategoryId = $pdo->prepare("SELECT id FROM Category WHERE name = :name");
      $getCategoryId->bindValue(':name', $subject, PDO::PARAM_STR);
      $getCategoryId->execute();
      $category = $getCategoryId->fetch(PDO::FETCH_ASSOC);
      $categoryId = $category['id'];

      // Link user to category
      $linkUserCategory = $pdo->prepare("INSERT OR IGNORE INTO UserCategory (user_id, category_id) VALUES (:uid, :cid)");
      $linkUserCategory->bindValue(':uid', $user_id, PDO::PARAM_INT);
      $linkUserCategory->bindValue(':cid', $categoryId, PDO::PARAM_INT);
      $linkUserCategory->execute();
    }

    // Redirect to application pending page
    header("Location: /public/pages/application_pending.php");
    exit();
  } elseif ($currentStatus === 'pending' || $currentStatus === 'accepted') {
    die("You cannot apply again while your application is pending or already accepted.");
  } else {
    die("You are not eligible to apply.");
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Apply as a Tutor - Eureka</title>
  <link rel="stylesheet" href="../style/tutorApplication.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

  <div>
    <a href="/index.html" id="logo">EUREKA</a>
  </div>

  <div class="application-wrapper">
    <div class="application-container">
      <h2>Tutor Application Form</h2>

      <form class="application-form" action="tutorApplication.php" method="post">
        <div class="input-group">
          <label for="subjects-input">Subjects You Can Teach</label>
          <div class="multi-select-container">
            <ul id="selected-subjects"></ul>
            <input type="text" id="subjects-input" placeholder="Type to search..." autocomplete="off" />
            <ul id="suggestions-list" class="suggestions"></ul>
          </div>
          <input type="hidden" name="subjects" id="subjects-hidden" required />
        </div>

        <div class="input-group">
          <label for="bio">Tell us about yourself</label>
          <textarea id="bio" name="bio" rows="5" placeholder="Why do you want to be a tutor?" required></textarea>
        </div>

        <div class="input-group">
          <label for="availability">Experience</label>
          <input type="text" id="availability" name="availability" placeholder="e.g. Masters in Computer Science, 5 years of teaching" required />
        </div>

        <button type="submit">Submit Application</button>
      </form>
    </div>
  </div>

  <script>
    const availableSubjects = <?php echo json_encode($categories); ?>;
    const input = document.getElementById("subjects-input");
    const selectedList = document.getElementById("selected-subjects");
    const hiddenInput = document.getElementById("subjects-hidden");
    const suggestionsList = document.getElementById("suggestions-list");

    let selectedSubjects = [];

    function updateHiddenInput() {
      hiddenInput.value = selectedSubjects.join(", ");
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
          selectedSubjects.push(subject);
          createTag(subject);
          updateHiddenInput();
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
  </script>

</body>

</html>