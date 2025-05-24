<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutors</title>
    <link rel="stylesheet" href="../style/tutorsPage.css">
    <link rel="stylesheet" href="../style/header.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .error {
            color: red;
            padding: 20px;
            border: 1px solid red;
            margin: 20px;
            background-color: #ffeeee;
        }
    </style>
</head>

<body>
    <div id="header-placeholder"></div>
    <nav id="tutorSearch">
        <header>
            <h1>Find Your Tutor</h1>
        </header>
        <div class="selectors">
            <div id="chooseLevel">
                <label for="Level">Level</label>
                <select name="Level" id="level">
                    <option value="clear">All Levels</option>
                    <option value="primary" <?php echo isset($_GET['level']) && $_GET['level'] == 'primary' ? 'selected' : '' ?>>Primary</option>
                    <option value="secondary" <?php echo isset($_GET['level']) && $_GET['level'] == 'secondary' ? 'selected' : '' ?>>Secondary</option>
                </select>
            </div>
            <div id="chooseSubject">
                <label for="Subject">Subject</label>
                <select name="Subject" id="subject">
                    <option value="clear">All Subjects</option>
                    <?php
                    // Database connection
                    try {
                        $dbPath = __DIR__ . '/../../database/database.db'; 
                        $db = new PDO("sqlite:$dbPath");
                        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        // Get categories
                        $stmt = $db->query("SELECT id, name FROM Category");
                        while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = isset($_GET['subject']) && $_GET['subject'] == $category['id'] ? 'selected' : '';
                            echo "<option value='{$category['id']}' $selected>{$category['name']}</option>";
                        }
                    } catch (PDOException $e) {
                        echo "<option value='error'>Error loading subjects</option>";
                        error_log("Database error: " . $e->getMessage());
                    }
                    ?>
                </select>
            </div>
            <div id="chooseSort">
                <label for="Sort">Sort By</label>
                <select name="Sort" id="sort">
                    <option value="clear">Default</option>
                    <option value="rating" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'rating' ? 'selected' : '' ?>>Rating (High to Low)</option>
                    <option value="classes" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'classes' ? 'selected' : '' ?>>Classes Given (High to Low)</option>
                    <option value="priceL2H" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'priceL2H' ? 'selected' : '' ?>>Price (Low to High)</option>
                    <option value="priceH2L" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'priceH2L' ? 'selected' : '' ?>>Price (High to Low)</option>
                </select>
            </div>
        </div>
        <div>
            <button id="searchButton">Search</button>
        </div>
    </nav>

    <div id="tutorList">
        <?php
        try {
            $dbPath = __DIR__ . '/../../database/database.db';
            $db = new PDO("sqlite:$dbPath");
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Initialize filter variables from GET parameters
            $levelFilter = isset($_GET['level']) && $_GET['level'] !== 'clear' ? $_GET['level'] : null;
            $subjectFilter = isset($_GET['subject']) && $_GET['subject'] !== 'clear' ? $_GET['subject'] : null;
            $sortFilter = isset($_GET['sort']) ? $_GET['sort'] : null;

            // Base query
            $query = "
                SELECT 
                    u.id, 
                    u.name, 
                    u.rating,
                    u.classes,
                    u.photo,
                    (
                        SELECT GROUP_CONCAT(c.name, ', ')
                        FROM UserCategory uc
                        JOIN Category c ON uc.category_id = c.id
                        WHERE uc.user_id = u.id
                    ) as subjects
                FROM 
                    User u
                WHERE 
                    u.role = 'tutor'
            ";

            // Add WHERE clauses based on filters
            $whereClauses = [];
            $params = [];

            // Level filter (if you have this field in your database)
            if ($levelFilter) {
                $whereClauses[] = "u.level = :level";
                $params[':level'] = $levelFilter;
            }

            // Subject filter
            if ($subjectFilter) {
                $whereClauses[] = "u.id IN (SELECT user_id FROM UserCategory WHERE category_id = :subject)";
                $params[':subject'] = $subjectFilter;
            }

            // Combine WHERE clauses
            if (!empty($whereClauses)) {
                $query .= " AND " . implode(" AND ", $whereClauses);
            }

            // Add GROUP BY
            $query .= " GROUP BY u.id";

            // Sorting
            switch ($sortFilter) {
                case 'rating':
                    $query .= " ORDER BY u.rating DESC";
                    break;
                case 'classes':
                    $query .= " ORDER BY u.classes DESC";
                    break;
                case 'lastOnline':
                    $query .= " ORDER BY u.last_online DESC"; // Assuming you have this field
                    break;
                case 'priceL2H':
                    $query .= " ORDER BY (SELECT MIN(price) FROM TutoringSession WHERE user_id = u.id) ASC";
                    break;
                case 'priceH2L':
                    $query .= " ORDER BY (SELECT MAX(price) FROM TutoringSession WHERE user_id = u.id) DESC";
                    break;
                default:
                    $query .= " ORDER BY u.name ASC";
                    break;
            }

            // Limit
            $query .= " LIMIT 20";

            // Prepare and execute the query
            $stmt = $db->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            if ($stmt === false) {
                throw new PDOException("Failed to execute query");
            }
            
            $tutorsFound = false;
            
            while ($tutor = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $tutorsFound = true;
                $subjects = $tutor['subjects'] ? explode(',', $tutor['subjects']) : [];
                $subjectList = $subjects ? htmlspecialchars(implode(', ', $subjects)) : 'General Subjects';
                $rating = $tutor['rating'] ? number_format($tutor['rating'], 1) : 'Not rated yet';
                $classes = $tutor['classes'] ?? 0;
                $imagePath = "../images/tutors/{$tutor['photo']}";
                $defaultImage = "../images/tutors/default.jpg";
                
                // Check if image exists
                $finalImage = file_exists(__DIR__ . '/' . $imagePath) ? $imagePath : $defaultImage;
                
                echo "
                <div class='tutorCard'>
                    <img src='$finalImage' 
                         onerror=\"this.src='$defaultImage'\" 
                         alt='Tutor Profile' 
                         class='tutorImage'>
                    <div class='tutorInfo'>
                        <h3>" . htmlspecialchars($tutor['name']) . "</h3>
                        <p><strong>Subjects:</strong> $subjectList</p>
                        <p><strong>Rating:</strong> $rating</p>
                        <p><strong>Classes Given:</strong> $classes</p>
                        <button onclick=\"viewProfile({$tutor['id']})\">View Profile</button>
                    </div>
                </div>
                ";
            }
            
            if (!$tutorsFound) {
                echo "<div class='error'>No tutors found matching your criteria.</div>";
            }
            
        } catch (PDOException $e) {
            echo "<div class='error'>Error loading tutors: " . htmlspecialchars($e->getMessage()) . "</div>";
            error_log("Database error: " . $e->getMessage());
        }
        ?>
    </div>

    <div class="pagination-container">
        <p>page 1</p>
        <div class="pagination">
            <a class="disabled">previous</a>
            <a class="active">1</a>
            <a href="#">2</a>
            <span>…</span>
            <a href="#">10</a>
            <a href="#">next</a>
        </div>
    </div>

    <script>
        function loadHeader() {
            fetch('header.php')
                .then(res => res.text())
                .then(data => {
                    document.getElementById('header-placeholder').innerHTML = data;
                    const script = document.createElement('script');
                    script.src = '../js/header.js';
                    document.body.appendChild(script);
                })
                .catch(err => console.error("Header load error:", err));
        }

        function viewProfile(id) {
            window.location.href = `tutorProfileViewer.php?id=${id}`;
        }

        document.getElementById('searchButton').addEventListener('click', function() {
            const level = document.getElementById('level').value;
            const subject = document.getElementById('subject').value;
            const sort = document.getElementById('sort').value;
            
            let queryParams = [];
            if (level !== 'clear') queryParams.push(`level=${level}`);
            if (subject !== 'clear') queryParams.push(`subject=${subject}`);
            if (sort !== 'clear') queryParams.push(`sort=${sort}`);
            
            window.location.search = queryParams.length ? `?${queryParams.join('&')}` : '';
        });

        document.addEventListener('DOMContentLoaded', loadHeader);
    </script>
    <script type="module" src="/public/js/header.js"></script>


</body>
</html>