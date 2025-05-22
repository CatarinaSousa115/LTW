<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutoring Sessions</title>
    <link rel="stylesheet" href="../style/sessionsPage.css">
    <link rel="stylesheet" href="../style/header.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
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
    <nav id="sessionSearch">
        <header>
            <h1>Find Tutoring Sessions</h1>
        </header>
        <div class="selectors">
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
                            echo "<option value='{$category['id']}'>{$category['name']}</option>";
                        }
                    } catch (PDOException $e) {
                        echo "<option value='error'>Error loading subjects</option>";
                        error_log("Database error: " . $e->getMessage());
                    }
                    ?>
                </select>
            </div>
            <div id="chooseDate">
                <label for="Date">Date Range</label>
                <input type="date" id="startDate" name="startDate">
                <span>to</span>
                <input type="date" id="endDate" name="endDate">
            </div>
            <div id="chooseSort">
                <label for="Sort">Sort By</label>
                <select name="Sort" id="sort">
                    <option value="clear">...</option>
                    <option value="dateEarliest">Date (Earliest First)</option>
                    <option value="dateLatest">Date (Latest First)</option>
                    <option value="priceL2H">Price (Low to High)</option>
                    <option value="priceH2L">Price (High to Low)</option>
                </select>
            </div>
        </div>
        <div>
            <button id="searchButton">Search</button>
        </div>
    </nav>

    <div id="sessionList">
        <?php
        try {
            $dbPath = __DIR__ . '/../../database/database.db';
            $db = new PDO("sqlite:$dbPath");
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Get tutoring sessions with tutor information
            $query = "
                SELECT 
                    ts.id as session_id,
                    ts.title,
                    ts.description,
                    ts.price,
                    ts.start_time,
                    ts.end_time,
                    u.id as tutor_id,
                    u.name as tutor_name,
                    u.photo as tutor_photo,
                    u.rating as tutor_rating,
                    GROUP_CONCAT(c.name) as subjects
                FROM 
                    TutoringSession ts
                JOIN 
                    User u ON ts.user_id = u.id
                LEFT JOIN 
                    UserCategory uc ON u.id = uc.user_id
                LEFT JOIN 
                    Category c ON uc.category_id = c.id
                GROUP BY 
                    ts.id
                ORDER BY 
                    ts.start_time ASC
                LIMIT 20
            ";
            
            $stmt = $db->query($query);
            
            if ($stmt === false) {
                throw new PDOException("Failed to execute query");
            }
            
            while ($session = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $subjects = $session['subjects'] ? explode(',', $session['subjects']) : [];
                $subjectList = $subjects ? htmlspecialchars(implode(', ', $subjects)) : 'General Tutoring';
                
                $startTime = new DateTime($session['start_time']);
                $endTime = new DateTime($session['end_time']);
                
                $formattedDate = $startTime->format('D, M j, Y');
                $formattedTime = $startTime->format('g:i A') . ' - ' . $endTime->format('g:i A');
                
                $rating = $session['tutor_rating'] ? number_format($session['tutor_rating'], 1) : 'Not rated yet';
                $imagePath = "../images/tutors/{$session['tutor_photo']}";
                $defaultImage = "../images/tutors/default.jpg";
                
                // Check if image exists
                $finalImage = file_exists(__DIR__ . '/' . $imagePath) ? $imagePath : $defaultImage;
                
                echo "
                <div class='sessionCard'>
                    <div class='tutorImageContainer'>
                        <img src='$finalImage' 
                             onerror=\"this.src='$defaultImage'\" 
                             alt='Tutor Profile' 
                             class='tutorImage'>
                        <div class='tutorImageOverlay'></div>
                    </div>
                    <div class='sessionInfo'>
                        <h3>" . htmlspecialchars($session['title']) . "</h3>
                        <p class='sessionDescription'>" . htmlspecialchars($session['description']) . "</p>
                        <p><strong>Tutor:</strong> " . htmlspecialchars($session['tutor_name']) . " (Rating: $rating)</p>
                        <p><strong>Subjects:</strong> $subjectList</p>
                        <div class='sessionTime'>
                            <span><strong>Date:</strong> $formattedDate</span>
                            <span><strong>Time:</strong> $formattedTime</span>
                        </div>
                    </div>
                    <div class='sessionPrice'>
                        $" . number_format($session['price'], 2) . "
                        <button onclick=\"viewSession({$session['session_id']})\">View Details</button>
                    </div>
                </div>
                ";
            }
            
        } catch (PDOException $e) {
            echo "<div class='error'>Error loading sessions: " . htmlspecialchars($e->getMessage()) . "</div>";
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

        function viewSession(id) {
            window.location.href = `sessionDetails.php?id=${id}`;
        }

        document.getElementById('searchButton').addEventListener('click', function() {
            const subject = document.getElementById('subject').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const sort = document.getElementById('sort').value;
            
            let queryParams = [];
            if (subject !== 'clear') queryParams.push(`subject=${subject}`);
            if (startDate) queryParams.push(`startDate=${startDate}`);
            if (endDate) queryParams.push(`endDate=${endDate}`);
            if (sort !== 'clear') queryParams.push(`sort=${sort}`);
            
            window.location.search = queryParams.length ? `?${queryParams.join('&')}` : '';
        });

        // Set default date range (next 30 days) and initialize read more functionality
        document.addEventListener('DOMContentLoaded', function() {
            loadHeader();
            
            const today = new Date();
            const nextMonth = new Date();
            nextMonth.setDate(today.getDate() + 30);
            
            document.getElementById('startDate').valueAsDate = today;
            document.getElementById('endDate').valueAsDate = nextMonth;
            
            // Add "Read more" functionality
            document.querySelectorAll('.sessionDescription').forEach(desc => {
                if (desc.scrollHeight > desc.clientHeight) {
                    const toggle = document.createElement('button');
                    toggle.className = 'read-more-toggle';
                    toggle.textContent = 'Read more';
                    toggle.onclick = () => {
                        desc.classList.toggle('expanded');
                        toggle.textContent = desc.classList.contains('expanded') ? 'Read less' : 'Read more';
                    };
                    desc.parentNode.insertBefore(toggle, desc.nextSibling);
                }
            });
        });
    </script>
</body>
</html>