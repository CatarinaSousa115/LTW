<?php

require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_login();

// Ensure the user is an admin
if (get_user_role() !== 'admin') {
    header("Location: /public/pages/login.html");
    exit();
}

// Fetch reviews and associated user emails
$stmt = $pdo->prepare("
    SELECT 
        Review.id AS review_id, 
        User.name AS user_name, 
        User.email AS user_email, 
        Review.comment AS review_comment, 
        Review.rating AS review_rating
    FROM Review
    JOIN User ON Review.user_id = User.id
");
$stmt->execute();
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle review deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review_id'])) {
    $reviewId = $_POST['delete_review_id'];

    $deleteStmt = $pdo->prepare("DELETE FROM Review WHERE id = ?");
    $deleteStmt->execute([$reviewId]);

    header("Location: manage_reviews.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews</title>
    <link rel="stylesheet" href="/public/style/header.css">
    <link rel="stylesheet" href="/public/style/manage_reviews.css">
</head>

<body>
    <header id="header-placeholder"></header>
    <?php if (empty($reviews)): ?>
        <p class="no-data-message">No reviews available.</p>
    <?php else: ?>
        <div class="manage-reviews-box">
            <h2>Manage Reviews</h2>
            <input type="text" id="search-bar" placeholder="Search reviews by user name..." />
            <table id="reviews-table">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>User Email</th>
                        <th>Review</th>
                        <th>Rating</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?= htmlspecialchars($review['user_name']) ?></td>
                            <td><?= htmlspecialchars($review['user_email']) ?></td>
                            <td><?= htmlspecialchars($review['review_comment']) ?></td>
                            <td><?= htmlspecialchars($review['review_rating']) ?></td>
                            <td>
                                <form method="POST" action="manage_reviews.php" onsubmit="return confirm('Are you sure you want to delete this review?');">
                                    <input type="hidden" name="delete_review_id" value="<?= $review['review_id'] ?>">
                                    <button type="submit" class="delete-button">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <script type="module" src="/public/js/header.js"></script>

    <script>
        const searchBar = document.getElementById('search-bar');
        const tableRows = document.querySelectorAll('#reviews-table tbody tr');
        const table = document.getElementById('reviews-table');

        // Create a "no results" message element
        const noResultsMessage = document.createElement('p');
        noResultsMessage.textContent = 'No reviews match your search.';
        noResultsMessage.className = 'no-results-message';
        noResultsMessage.style.display = 'none'; // Initially hidden
        table.parentElement.appendChild(noResultsMessage); // Append it after the table

        searchBar.addEventListener('input', () => {
            const searchValue = searchBar.value.toLowerCase();
            let hasVisibleRows = false;

            tableRows.forEach(row => {
                const nameCell = row.querySelector('td:first-child').textContent.toLowerCase();
                if (nameCell.includes(searchValue)) {
                    row.style.display = '';
                    hasVisibleRows = true;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show or hide the "no results" message based on visible rows
            if (hasVisibleRows) {
                table.style.display = ''; // Show the table
                noResultsMessage.style.display = 'none'; // Hide the message
            } else {
                table.style.display = 'none'; // Hide the table
                noResultsMessage.style.display = 'block'; // Show the message
            }
        });
    </script>

</body>

</html>