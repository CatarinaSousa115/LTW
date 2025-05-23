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
// Process review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text']) && isset($_POST['rating'])) {
    try {
        $dbPath = __DIR__ . '/../../database/database.db';
        $db = new PDO("sqlite:$dbPath");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sessionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $userId = $_SESSION['user_id'];
        $reviewText = $_POST['review_text'];
        $rating = (int)$_POST['rating'];

        if ($sessionId <= 0) {
            throw new Exception("Invalid session ID");
        }

        // Verify user attended this session - FIXED QUERY
        $attendedStmt = $db->prepare("
            SELECT 1 FROM Subscription 
            WHERE session_id = :session_id AND user_id = :user_id
            LIMIT 1
        ");
        $attendedStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
        $attendedStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $attendedStmt->execute();
        $attended = $attendedStmt->fetch(PDO::FETCH_ASSOC);

        if (!$attended) {
            throw new Exception("You need to have attended this session to leave a review");
        }

        // Insert the review
        $insertStmt = $db->prepare("
            INSERT INTO Review (session_id, user_id, rating, comment, date)
            VALUES (:session_id, :user_id, :rating, :comment, datetime('now'))
        ");
        $insertStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
        $insertStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $insertStmt->bindParam(':rating', $rating, PDO::PARAM_INT);
        $insertStmt->bindParam(':comment', $reviewText);
        $insertStmt->execute();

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

    // Get session ID from URL
    $sessionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($sessionId <= 0) {
        throw new Exception("Invalid session ID");
    }

    // Fetch session details with tutor info
    $stmt = $db->prepare("
        SELECT 
            ts.id,
            ts.title,
            ts.description,
            ts.price,
            ts.start_time,
            ts.end_time,
            ts.photo as session_photo,
            u.id as tutor_id,
            u.name as tutor_name,
            u.bio as tutor_bio,
            u.rating as tutor_rating,
            u.photo as tutor_photo,
            GROUP_CONCAT(c.name) as subjects
        FROM 
            TutoringSession ts
        JOIN 
            User u ON ts.user_id = u.id
        LEFT JOIN 
            UserCategory uc ON u.id = uc.user_id
        LEFT JOIN 
            Category c ON uc.category_id = c.id
        WHERE 
            ts.id = :id
        GROUP BY 
            ts.id
    ");
    
    $stmt->bindParam(':id', $sessionId, PDO::PARAM_INT);
    $stmt->execute();
    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$session) {
        throw new Exception("Session not found");
    }

    // Format date and time
    $startTime = new DateTime($session['start_time']);
    $endTime = new DateTime($session['end_time']);
    $formattedDate = $startTime->format('l, F j, Y');
    $formattedTime = $startTime->format('g:i A') . ' - ' . $endTime->format('g:i A');
    $duration = $startTime->diff($endTime)->format('%h hours %i minutes');

    // Fetch reviews for this session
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
        WHERE 
            r.session_id = :session_id
        ORDER BY 
            r.date DESC
    ");
    
    $reviewStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
    $reviewStmt->execute();
    $reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare session data for JavaScript
    $sessionData = [
        'id' => $session['id'],
        'title' => htmlspecialchars($session['title']),
        'description' => htmlspecialchars($session['description']),
        'price' => number_format($session['price'], 2),
        'date' => $formattedDate,
        'time' => $formattedTime,
        'duration' => $duration,
        'photo' => htmlspecialchars($session['session_photo']) ? '/public/images/sessions/' . htmlspecialchars($session['session_photo']) : '/public/images/session/default.jpg',
        'tutor' => [
            'id' => $session['tutor_id'],
            'name' => htmlspecialchars($session['tutor_name']),
            'bio' => htmlspecialchars($session['tutor_bio']),
            'rating' => $session['tutor_rating'] ? '⭐ ' . number_format($session['tutor_rating'], 1) : 'Not rated yet',
            'photo' => $session['tutor_photo'] ? '/public/images/tutors/' . htmlspecialchars($session['tutor_photo']) : '/public/images/tutors/default.jpg',
            'subjects' => $session['subjects'] ? explode(',', $session['subjects']) : []
        ],
        'reviews' => [],
        'isLoggedIn' => $isLoggedIn
    ];

    // Prepare reviews data
    foreach ($reviews as $review) {
        $sessionData['reviews'][] = [
            'author' => htmlspecialchars($review['author']),
            'rating' => (int)$review['rating'],
            'content' => htmlspecialchars($review['content']),
            'date' => date('M j, Y', strtotime($review['created_at'])),
            'photo' => $review['author_photo'] ? '/public/images/tutors/' . htmlspecialchars($review['author_photo']) : '/public/images/tutors/default.jpg'
        ];
    }

    // Convert to JSON for JavaScript
    $sessionJson = json_encode($sessionData);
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
  <title><?php echo htmlspecialchars($sessionData['title']); ?> - Tutoring Session</title>
  <link rel="stylesheet" href="../style/header.css" />
  <link rel="stylesheet" href="../style/sessionDetails.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
</head>

<body>
  <div id="header-placeholder"></div>
  <section class="session-details">
    <div class="session-card">
      <div class="sessionImageContainer">
    <img id="session_photo" alt="Session" class="sessionImage" />
  <div class="sessionImageOverlay"></div> <!-- Gradient overlay -->
</div>

      <div class="session-header">
        <h1 id="sessionTitle"></h1>
      </div>

      <div class="session-content">
        <div class="session-meta">
          <div class="meta-item">
            <span class="meta-label">Date:</span>
            <span id="sessionDate" class="meta-value"></span>
          </div>
          <div class="meta-item">
            <span class="meta-label">Time:</span>
            <span id="sessionTime" class="meta-value"></span>
          </div>
          <div class="meta-item">
            <span class="meta-label">Duration:</span>
            <span id="sessionDuration" class="meta-value"></span>
          </div>
        </div>

        <div class="section">
          <h3>About This Session</h3>
          <p id="sessionDescription"></p>
        </div>

        <div class="section">
  <h3>Tutor Bio</h3>
  <div class="tutor-bio-container">
    <div class="tutor-bio-header">
      <a href="tutorProfileViewer.php?id=<?php echo $session['tutor_id'] ?>"> <img id="tutorImage"  alt="Tutor" class="tutor-pic" /> </a>
      <div class="tutor-details">
        <div class="name-rating">
          <h2 id="tutorName"></h2>
          <div class="star-rating">
            <span id="tutorRating" class="rating-text"></span>
          </div>
        </div>
        <p id="tutorBio"></p>
        <ul id="tutorSubjects" class="tag-list"></ul>
        
      </div>
    </div>
  </div>
</div>



        <?php if ($isLoggedIn): ?>
          <button id="bookButton" class="book-button">Book This Session (<span id="sessionPrice" ></span>€)</button>

        <?php else: ?>
          <div class="login-prompt">
            <p>You need to <a href="login.php">log in</a> to book this session.</p>
          </div>
        <?php endif; ?>

        <div class="section">
          <h3>Session Reviews</h3>
          <?php if (isset($errorMessage)): ?>
              <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
          <?php endif; ?>
          <div id="reviews-container">
            <p>Loading reviews...</p>
          </div>

          <?php if ($isLoggedIn): ?>
            <form id="review-form" class="review-form" method="POST">
              <h4>Leave a Review</h4>
              <textarea id="review-text" name="review_text" placeholder="How was this session?" required></textarea>
              <div class="form-actions">
                <div class="stars">
                  <input type="radio" name="rating" value="5" id="star5"><label for="star5">⭐</label>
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
    </div>
  </section>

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

    // Get session data from PHP
    const session = <?php echo $sessionJson; ?>;
    
    // Set tutor image
    const imagePath = session.tutor.photo;
    const defaultImage = "/public/images/tutors/default.jpg";
    document.getElementById("tutorImage").src = imagePath;
    document.getElementById("tutorImage").onerror = function() {
        this.src = defaultImage;
    };

    // Set session photo 
const sessionPhoto = document.getElementById("session_photo");
sessionPhoto.src = session.photo;
sessionPhoto.onerror = function() {
    this.src = '/public/images/session/default.jpg'; // Fallback if image fails
};

    // Populate session info
    document.getElementById("sessionTitle").textContent = session.title;
    document.getElementById("sessionDescription").textContent = session.description;
    document.getElementById("sessionDate").textContent = session.date;
    document.getElementById("sessionTime").textContent = session.time;
    document.getElementById("sessionDuration").textContent = session.duration;
    document.getElementById("sessionPrice").textContent = "$" + session.price;
    
    // Populate tutor info in bio section
    document.getElementById("tutorName").textContent = session.tutor.name;
    document.getElementById("tutorRating").textContent = session.tutor.rating;
    document.getElementById("tutorBio").textContent = session.tutor.bio;

    // Populate subjects
    const subjectsList = document.getElementById("tutorSubjects");
    subjectsList.innerHTML = "";
    session.tutor.subjects.forEach(sub => {
      const li = document.createElement("li");
      li.textContent = sub;
      subjectsList.appendChild(li);
    });

    // Populate reviews
    const reviewsContainer = document.getElementById("reviews-container");
    reviewsContainer.innerHTML = "";

    if (session.reviews.length === 0) {
        reviewsContainer.innerHTML = "<p>No reviews yet.</p>";
    } else {
        session.reviews.forEach(review => {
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

    // Handle booking button
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  // Get all elements
  const bookButton = document.getElementById("bookButton");
  const paymentModal = document.getElementById("paymentModal");
  const paymentAmount = document.getElementById("paymentAmount");
  const closeModalBtn = document.getElementById("closeModalBtn");
  const paymentForm = document.getElementById("paymentForm");
  const submitPaymentBtn = document.getElementById("submitPaymentBtn");
  const paymentContent = document.querySelector('.payment-content');

  // Show modal when book button is clicked
  if (bookButton) {
    bookButton.addEventListener("click", function() {
      paymentAmount.textContent = session.price;
      paymentModal.style.display = "flex";
    });
  }

  // Close modal when cancel button is clicked
  if (closeModalBtn) {
    closeModalBtn.addEventListener("click", function() {
      paymentModal.style.display = "none";
    });
  }

  // Close modal when clicking outside
  if (paymentModal) {
    paymentModal.addEventListener("click", function(e) {
      if (e.target === paymentModal) {
        paymentModal.style.display = "none";
      }
    });
  }

  // Prevent modal from closing when clicking inside
  if (paymentContent) {
    paymentContent.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }

  // Handle form submission
  if (paymentForm) {
    paymentForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      
      // Get form values
      const cardNumber = document.getElementById("cardNumber").value.trim();
      const cardName = document.getElementById("cardName").value.trim();
      const expiryDate = document.getElementById("expiryDate").value.trim();
      const cvv = document.getElementById("cvv").value.trim();
      
      // Validate inputs
      if (!cardNumber || !cardName || !expiryDate || !cvv) {
        alert("Please fill in all payment details");
        return;
      }

      // Disable button during processing
      submitPaymentBtn.disabled = true;
      submitPaymentBtn.textContent = "Processing...";
      
      try {
        // Simulate payment processing
        await new Promise(resolve => setTimeout(resolve, 1500));
        
        // Call booking endpoint
        const response = await fetch('book_session.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            session_id: session.id
          })
        });

        const result = await response.json();
        
        if (result.success) {
          // Close modal
          paymentModal.style.display = "none";
          
          // Show success message
          alert('Payment successful! You are now registered for this session.');
          
          // Refresh the page to show updated status
          window.location.reload();
        } else {
          alert(result.message || 'Payment succeeded but booking failed');
        }
      } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while processing your payment');
      } finally {
        // Re-enable button
        submitPaymentBtn.disabled = false;
        submitPaymentBtn.textContent = "Pay Now";
      }
    });
  }
});

// Prevent form from closing when clicking inside
document.querySelector('.payment-content').addEventListener('click', function(e) {
  e.stopPropagation();
});

    // Handle form submission for new review
    const form = document.getElementById("review-form");
    if (form) {
      form.addEventListener("submit", (e) => {
        // The form will submit normally via POST, no need for AJAX here
        // The PHP code will process the submission and refresh the page
      });
    }
  </script>

  <!-- Payment Modal -->
<div id="paymentModal" class="payment-modal">
  <div class="payment-content">
    <h2>Payment Information</h2>
    <p>Total Amount: <span id="paymentAmount"></span>€</p>
    
    <form id="paymentForm" class="payment-form">
      <div>
        <label for="cardNumber">Card Number</label>
        <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" required>
      </div>
      
      <div>
        <label for="cardName">Name on Card</label>
        <input type="text" id="cardName" placeholder="John Doe" required>
      </div>
      
      <div style="display: flex; gap: 1rem;">
        <div style="flex: 1;">
          <label for="expiryDate">Expiry Date</label>
          <input type="text" id="expiryDate" placeholder="MM/YY" required>
        </div>
        <div style="flex: 1;">
          <label for="cvv">CVV</label>
          <input type="text" id="cvv" placeholder="123" required>
        </div>
      </div>
      
      <div class="payment-actions">
        <button type="button" id="closeModalBtn" class="book-button close-modal">Cancel</button>
        <button type="submit" id="submitPaymentBtn" class="book-button submit-payment">Pay Now</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>