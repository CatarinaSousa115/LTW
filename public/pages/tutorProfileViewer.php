<?php
session_start();

// Redirect to login if not logged in and trying to submit a review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

// Process review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text']) && isset($_POST['rating'])) {
    try {
        // Validate rating
        if (!isset($_POST['rating']) || empty($_POST['rating'])) {
            throw new Exception("Please select a star rating before submitting");
        }

        $dbPath = __DIR__ . '/../../database/database.db';
        $db = new PDO("sqlite:$dbPath");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $tutorId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $userId = $_SESSION['user_id'];
        $reviewText = $_POST['review_text'];
        $rating = (int)$_POST['rating'];

        if ($tutorId <= 0) {
            throw new Exception("Invalid tutor ID");
        }

        // Find a session between this user and tutor to associate the review with
        $sessionStmt = $db->prepare("
            SELECT id FROM TutoringSession 
            WHERE user_id = :tutor_id 
            AND id IN (
                SELECT session_id FROM Subscription 
                WHERE user_id = :user_id
            )
            LIMIT 1
        ");
        $sessionStmt->bindParam(':tutor_id', $tutorId, PDO::PARAM_INT);
        $sessionStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $sessionStmt->execute();
        $session = $sessionStmt->fetch(PDO::FETCH_ASSOC);

        if (!$session) {
            throw new Exception("You need to have attended a session with this tutor to leave a review");
        }

        // Insert the review
        $insertStmt = $db->prepare("
            INSERT INTO Review (session_id, user_id, rating, comment, date)
            VALUES (:session_id, :user_id, :rating, :comment, datetime('now'))
        ");
        $insertStmt->bindParam(':session_id', $session['id'], PDO::PARAM_INT);
        $insertStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $insertStmt->bindParam(':rating', $rating, PDO::PARAM_INT);
        $insertStmt->bindParam(':comment', $reviewText);
        $insertStmt->execute();

        // Update tutor's average rating
        $updateRatingStmt = $db->prepare("
            UPDATE User SET rating = (
                SELECT AVG(rating) FROM Review 
                WHERE session_id IN (
                    SELECT id FROM TutoringSession WHERE user_id = :tutor_id
                )
            )
            WHERE id = :tutor_id
        ");
        $updateRatingStmt->bindParam(':tutor_id', $tutorId, PDO::PARAM_INT);
        $updateRatingStmt->execute();

        // Redirect to avoid form resubmission
        header("Location: ".$_SERVER['REQUEST_URI']);
        exit();
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

// Database connection and data fetching
try {
    $dbPath = __DIR__ . '/../../database/database.db';
    $db = new PDO("sqlite:$dbPath");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get tutor ID from URL
    $tutorId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($tutorId <= 0) {
        throw new Exception("Invalid tutor ID");
    }

    // Fetch tutor basic info
    $stmt = $db->prepare("
        SELECT 
            u.id, 
            u.name, 
            u.bio, 
            u.rating, 
            u.hours,
            u.experience, 
            u.students,
            u.classes,
            u.photo,
            GROUP_CONCAT(c.name) as subjects
        FROM 
            User u
        LEFT JOIN 
            UserCategory uc ON u.id = uc.user_id
        LEFT JOIN 
            Category c ON uc.category_id = c.id
        WHERE 
            u.id = :id AND (u.role = 'tutor' OR u.role = 'both')
        GROUP BY 
            u.id
    ");
    
    $stmt->bindParam(':id', $tutorId, PDO::PARAM_INT);
    $stmt->execute();
    $tutor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tutor) {
        throw new Exception("Tutor not found");
    }

    // Fetch tutor's sessions
    $sessionsStmt = $db->prepare("
        SELECT id, title, description, price, start_time, end_time, photo 
        FROM TutoringSession 
        WHERE user_id = :tutor_id
        ORDER BY start_time ASC
    ");
    $sessionsStmt->bindParam(':tutor_id', $tutorId, PDO::PARAM_INT);
    $sessionsStmt->execute();
    $tutorSessions = $sessionsStmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch reviews
    $reviewStmt = $db->prepare("
        SELECT 
            r.id,
            u.name as author,
            u.photo as author_photo,
            r.rating,
            r.comment as content,
            r.date as created_at
        FROM 
            Review r
        JOIN 
            User u ON r.user_id = u.id
        JOIN
            TutoringSession ts ON r.session_id = ts.id
        WHERE 
            ts.user_id = :tutor_id
        ORDER BY 
            r.date DESC
    ");
    
    $reviewStmt->bindParam(':tutor_id', $tutorId, PDO::PARAM_INT);
    $reviewStmt->execute();
    $reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);
$firstName = explode(' ', $tutor['name'])[0]; // Get first name

    // Prepare tutor data for JavaScript
    $tutorData = [
        'id' => $tutor['id'],
        'name' => htmlspecialchars($tutor['name']),
        'first_name' => htmlspecialchars($firstName), // Add first name
        'subject' => 'Tutor', // Default value
        'subjects' => $tutor['subjects'] ? explode(',', $tutor['subjects']) : [],
        'rating' => $tutor['rating'] ? '⭐ ' . number_format($tutor['rating'], 1) : 'Not rated yet',
        'bio' => $tutor['bio'] ? htmlspecialchars($tutor['bio']) : 'No bio available.',
        'experience' => $tutor['experience'] ? htmlspecialchars($tutor['experience']) : 'No experience listed.',
        'hours' => (int)$tutor['hours'],
        'classes' => (int)$tutor['classes'],
        'students' => (int)$tutor['students'],
        'photo' => $tutor['photo'] ? '/public/images/tutors/' . htmlspecialchars($tutor['photo']) : '/public/images/tutors/default.jpg',
        'reviews' => [],
        'isLoggedIn' => $isLoggedIn
    ];

    // Prepare reviews data
    foreach ($reviews as $review) {
        $tutorData['reviews'][] = [
            'author' => htmlspecialchars($review['author']),
            'rating' => (int)$review['rating'],
            'content' => htmlspecialchars($review['content']),
            'date' => date('M j, Y', strtotime($review['created_at'])),
            'photo' => $review['author_photo'] ? '/public/images/tutors/' . htmlspecialchars($review['author_photo']) : '/public/images/tutors/default.jpg'
        ];
    }

    // Convert to JSON for JavaScript
    $tutorJson = json_encode($tutorData);
} catch (Exception $e) {
    echo "<script>document.body.innerHTML = '<p class=\"error\">Error: " . addslashes($e->getMessage()) . "</p>';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tutor Profile</title>
  <link rel="stylesheet" href="../style/header.css" />
  <link rel="stylesheet" href="../style/tutorProfileViewer.css" />
    <link rel="stylesheet" href="../style/sessionsSidebar.css" />

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
</head>

<body>
  <div id="header-placeholder"></div>

  <div class="profile-container">
    <div class="profile-main">
      <section class="profile">
        <div class="profile-card">
          <div class="profile-top">
            <img id="profileImage" alt="Tutor" class="profile-pic" />
            <div class="profile-info">
              <h2 id="name"></h2>
              <p id="subject" class="tagline"></p>
              <p id="rating" class="rating-badge"></p>
            </div>
            <a id="messageButton" href="../../private/tutee/chat.php?with=<?php echo $tutor['id']; ?>" class="book-button">
    💬 Send <span id="tutorFirstNameButton"></span> a message!
</a>
          </div>

          <div class="section">
            <h3>About</h3>
            <p id="bio">Loading...</p>
          </div>

          <div class="section">
            <h3>Subjects</h3>
            <ul id="subjects" class="tag-list"></ul>
          </div>

          <div class="section">
            <h3>Experience</h3>
            <p id="experience"></p>
            <div class="hours-highlight">
              <div>
                <span class="hours-number" id="hours">0</span>
                <span class="hours-label">hours taught</span>
              </div>
              <div>
                <span class="hours-number" id="classes">0</span>
                <span class="hours-label">classes given</span>
              </div>
              <div>
                <span class="hours-number" id="students">0</span>
                <span class="hours-label">students</span>
              </div>
            </div>
          </div>


          <div class="section">
            <h3>Reviews</h3>
            <?php if (isset($errorMessage)): ?>
                <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>
            <div id="reviews-container">
              <p>Loading reviews...</p>
            </div>

            <?php if ($isLoggedIn): ?>
              <form id="review-form" class="review-form" method="POST">
                <textarea id="review-text" name="review_text" placeholder="Write your review..." required></textarea>
                <div class="form-actions">
                  <div class="stars">
                    <input type="radio" name="rating" value="5" id="star5" required><label for="star5">⭐</label>
                    <input type="radio" name="rating" value="4" id="star4"><label for="star4">⭐</label>
                    <input type="radio" name="rating" value="3" id="star3"><label for="star3">⭐</label>
                    <input type="radio" name="rating" value="2" id="star2"><label for="star2">⭐</label>
                    <input type="radio" name="rating" value="1" id="star1"><label for="star1">⭐</label>
                  </div>
                  <button type="submit" class="book-button">Submit Review</button>
                </div>
              </form>
            <?php else: ?>
              <div class="login-prompt">
                <p>You need to <a href="login.php">log in</a> to leave a review.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>
    </div>

    <div class="sessions-sidebar">
    <h2><span id="tutorFirstName"></span>'s Sessions</h2>
    <?php
    if (count($tutorSessions) > 0) {
        foreach ($tutorSessions as $session) {
            echo '<div class="session-card">
                <div class="session-image-container">
                    <img src="'.($session['photo'] ? '/public/images/sessions/'.htmlspecialchars($session['photo']) : '/public/images/sessions/default.jpg').'" alt="Session" class="session-image" />
                </div>
                <div class="session-content">
                    <h3>'.htmlspecialchars($session['title']).'</h3>
                    <div class="session-meta">
                        <div class="meta-item">
                            <span class="meta-label">Date:</span>
                            <span class="meta-value">'.date('M j, Y', strtotime($session['start_time'])).'</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Time:</span>
                            <span class="meta-value">'.date('g:i A', strtotime($session['start_time'])).' - '.date('g:i A', strtotime($session['end_time'])).'</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Price:</span>
                            <span class="meta-value">€'.number_format($session['price'], 2).'</span>
                        </div>
                    </div>
                    <a href="sessionDetails.php?id='.$session['id'].'" class="view-button">View Details</a>
                </div>
            </div>';
        }
    } else {
        echo '<p>This tutor has no upcoming sessions.</p>';
    }
    ?>
</div>

  <script>
    fetch('header.php')
      .then(res => res.text())
      .then(data => {
        document.getElementById('header-placeholder').innerHTML = data;
        const script = document.createElement('script');
        script.src = '../js/header.js';
        script.onload = () => {
          if (typeof initHeaderEvents === 'function') initHeaderEvents();
        };
        document.body.appendChild(script);
      });

    // Get tutor data from PHP
    const tutor = <?php echo $tutorJson; ?>;
    
    // Set profile image
    const imagePath = tutor.photo;
    const defaultImage = "/public/images/tutors/default.jpg";
    document.getElementById("profileImage").src = imagePath;
    document.getElementById("profileImage").onerror = function() {
        this.src = defaultImage;
    };

    // Populate tutor info
    const tutorName = tutor.name;
document.getElementById("name").textContent = tutorName;
document.getElementById("tutorFirstName").textContent = tutor.first_name; // Use first name here
document.getElementById("tutorFirstNameButton").textContent = tutor.first_name; // For the button

  
    document.getElementById("subject").textContent = tutor.subject;
    document.getElementById("rating").textContent = tutor.rating;
    document.getElementById("bio").textContent = tutor.bio;
    document.getElementById("experience").textContent = tutor.experience;

    function animateCounter(id, endValue, duration = 1500) {
      const el = document.getElementById(id);
      const start = performance.now();

      function update(timestamp) {
        const progress = Math.min((timestamp - start) / duration, 1);
        const eased = easeOutQuad(progress);
        el.textContent = Math.floor(eased * endValue);

        if (progress < 1) {
          requestAnimationFrame(update);
        } else {
          el.textContent = endValue;
        }
      }

      requestAnimationFrame(update);

      function easeOutQuad(t) {
        return t * (2 - t);
      }
    }

    // Animate counters
    animateCounter("hours", tutor.hours);
    animateCounter("classes", tutor.classes);
    animateCounter("students", tutor.students);

    // Populate subjects
    const subjectsList = document.getElementById("subjects");
    subjectsList.innerHTML = "";
    tutor.subjects.forEach(sub => {
      const li = document.createElement("li");
      li.textContent = sub;
      subjectsList.appendChild(li);
    });

    const reviewsContainer = document.getElementById("reviews-container");
    reviewsContainer.innerHTML = "";

    if (tutor.reviews.length === 0) {
        reviewsContainer.innerHTML = "<p>No reviews yet.</p>";
    } else {
        tutor.reviews.forEach(review => {
            const div = document.createElement("div");
            div.className = "review";
            div.innerHTML = `
                <div class="reviewer-info">
                    <img src="${review.photo}" alt="${review.author}" class="reviewer-pic" onerror="this.src='/public/images/tutors/default.jpg'" />
                    <div>
                        <strong>${review.author}</strong>
                        <div class="review-date">${review.date}</div>
                        <div class="review-rating">${'⭐'.repeat(review.rating)}</div>
                    </div>
                </div>
                <p class="review-text">${review.content}</p>
            `;
            reviewsContainer.appendChild(div);
        });
    }

    // Handle form submission for new review
    const form = document.getElementById("review-form");
    if (form) {
      form.addEventListener("submit", (e) => {
        const ratingSelected = document.querySelector('input[name="rating"]:checked');
        if (!ratingSelected) {
            e.preventDefault();
            alert('Please select a star rating before submitting');
            return false;
        }
        return true;
      });
    }
  </script>
</body>
</html>