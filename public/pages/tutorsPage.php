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
        .tutorCard {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background: white;
        }
        .tutorImage {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }
        .error {
            color: red;
            padding: 20px;
            border: 1px solid red;
            margin: 20px;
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
                    <option value="clear">...</option>
                    <option value="primary">Primary</option>
                    <option value="secondary">Secondary</option>
                </select>
            </div>
            <div id="chooseSubject">
                <label for="Subject">Subject</label>
                <select name="Subject" id="subject">
                    <option value="clear">...</option>
                    <?php
                    // Database connection
                    try {
                        
                        $dbPath = __DIR__ . '/../../database/database.db'; 
                        $db = new PDO("sqlite:$dbPath");
                        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        // Get categories
                        $stmt = $db->query("SELECT id, name FROM Category");
                        while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='{$category['id']}'>{$category['name']}</option>";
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
                    <option value="clear">...</option>
                    <option value="rating">Rating</option>
                    <option value="lastOnline">Last Online</option>
                    <option value="hoursL2H">Hours (Low to High)</option>
                    <option value="hoursH2L">Hours (High to Low)</option>
                    <option value="priceL2H">Price (Low to High)</option>
                    <option value="priceH2L">Price (High to Low)</option>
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
            if (!isset($db)) {
                $dbPath = __DIR__ . '/../../database/project.db';
                $db = new PDO("sqlite:$dbPath");
                $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }

            // Get tutors with their subjects
            $query = "
                SELECT 
                    u.id, 
                    u.name, 
                    u.rating,
                    u.photo,
                    GROUP_CONCAT(c.name) as subjects
                FROM 
                    User u
                JOIN 
                    UserCategory uc ON u.id = uc.user_id
                JOIN 
                    Category c ON uc.category_id = c.id
                WHERE 
                    u.role = 'tutor'
                GROUP BY 
                    u.id
                LIMIT 20
            ";
            
            $stmt = $db->query($query);
            
            if ($stmt === false) {
                throw new PDOException("Failed to execute query");
            }
            
            while ($tutor = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $subjects = explode(',', $tutor['subjects']);
                $subjectList = htmlspecialchars(implode(', ', $subjects));
                $rating = $tutor['rating'] ? number_format($tutor['rating'], 1) : 'Not rated yet';
                $imagePath = "../images/tutors/{$tutor['photo']}";
                $defaultImage = "../images/tutors/default.jpg";
                
                // Check if image exists (optional - can rely on onerror fallback)
                $finalImage = file_exists(__DIR__ . '/' . $imagePath) ? $imagePath : $defaultImage;
                
                echo "
                <div class='tutorCard'>
                    <img src='$finalImage' 
                         onerror=\"this.src='$defaultImage'\" 
                         alt='Tutor Profile' 
                         class='tutorImage'>
                    <div class='tutorInfo'>
                        <h3>" . htmlspecialchars($tutor['name']) . "</h3>
                        <p>Subjects: $subjectList</p>
                        <p>Rating: $rating</p>
                        <button onclick=\"viewProfile({$tutor['id']})\">View Profile</button>
                    </div>
                </div>
                ";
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
            window.location.search = `?level=${level}&subject=${subject}&sort=${sort}`;
        });

        document.addEventListener('DOMContentLoaded', loadHeader);
    </script>
</body>
</html>