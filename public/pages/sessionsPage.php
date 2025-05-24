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
        .sessionDescription {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .sessionDescription.expanded {
            display: block;
        }
        .read-more-toggle {
            background: none;
            border: none;
            color: #0066cc;
            cursor: pointer;
            padding: 0;
            margin-top: 5px;
        }
        .price-range {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .price-range input {
            width: 80px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .price-range input:focus {
            border-color: #1761FF;
            box-shadow: 0 0 0 3px rgba(23, 97, 255, 0.2);
            outline: none;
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
                    try {
                        $dbPath = __DIR__ . '/../../database/database.db'; 
                        $db = new PDO("sqlite:$dbPath");
                        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        $stmt = $db->query("SELECT id, name FROM Category");
                        while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = isset($_GET['subject']) && $_GET['subject'] == $category['id'] ? 'selected' : '';
                            echo "<option value='{$category['id']}' $selected>{$category['name']}</option>";
                        }
                    } catch (PDOException $e) {
                        echo "<option value='error'>Error loading subjects</option>";
                    }
                    ?>
                </select>
            </div>
            <div id="choosePrice">
                <label for="Price">Price Range (€)</label>
                <div class="price-range">
                    <input type="number" id="minPrice" name="minPrice" placeholder="Min" 
                           value="<?php echo isset($_GET['minPrice']) ? htmlspecialchars($_GET['minPrice']) : '' ?>">
                    <span>to</span>
                    <input type="number" id="maxPrice" name="maxPrice" placeholder="Max" 
                           value="<?php echo isset($_GET['maxPrice']) ? htmlspecialchars($_GET['maxPrice']) : '' ?>">
                </div>
            </div>
            <div id="chooseDate">
                <label for="Date">Date Range</label>
                <input type="date" id="startDate" name="startDate" value="<?php echo isset($_GET['startDate']) ? htmlspecialchars($_GET['startDate']) : '' ?>">
                <span>to</span>
                <input type="date" id="endDate" name="endDate" value="<?php echo isset($_GET['endDate']) ? htmlspecialchars($_GET['endDate']) : '' ?>">
            </div>
            <div id="chooseSort">
                <label for="Sort">Sort By</label>
                <select name="Sort" id="sort">
                    <option value="clear">...</option>
                    <option value="dateEarliest" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'dateEarliest' ? 'selected' : '' ?>>Date (Earliest First)</option>
                    <option value="dateLatest" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'dateLatest' ? 'selected' : '' ?>>Date (Latest First)</option>
                    <option value="priceL2H" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'priceL2H' ? 'selected' : '' ?>>Price (Low to High)</option>
                    <option value="priceH2L" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'priceH2L' ? 'selected' : '' ?>>Price (High to Low)</option>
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

            // Initialize filter variables
            $subjectFilter = isset($_GET['subject']) && $_GET['subject'] !== 'clear' ? $_GET['subject'] : null;
            $startDateFilter = isset($_GET['startDate']) ? $_GET['startDate'] : null;
            $endDateFilter = isset($_GET['endDate']) ? $_GET['endDate'] : null;
            $minPriceFilter = isset($_GET['minPrice']) ? $_GET['minPrice'] : null;
            $maxPriceFilter = isset($_GET['maxPrice']) ? $_GET['maxPrice'] : null;
            $sortFilter = isset($_GET['sort']) ? $_GET['sort'] : null;

            // Base query
            $query = "
                SELECT 
                    ts.id as session_id,
                    ts.title,
                    ts.description,
                    ts.price,
                    ts.start_time,
                    ts.end_time,
                    ts.photo as session_photo,
                    u.id as tutor_id,
                    u.name as tutor_name,
                    u.photo as tutor_photo,
                    u.rating as tutor_rating,
                    (
                        SELECT GROUP_CONCAT(c.name, ', ')
                        FROM SessionCategory sc
                        JOIN Category c ON sc.category_id = c.id
                        WHERE sc.session_id = ts.id
                    ) as subjects
                FROM 
                    TutoringSession ts
                JOIN 
                    User u ON ts.user_id = u.id
            ";

            // Add WHERE clauses
            $whereClauses = [];
            $params = [];

            if ($subjectFilter) {
                $whereClauses[] = "ts.id IN (SELECT session_id FROM SessionCategory WHERE category_id = :subject)";
                $params[':subject'] = $subjectFilter;
            }

            if ($startDateFilter) {
                $whereClauses[] = "DATE(ts.start_time) >= :startDate";
                $params[':startDate'] = $startDateFilter;
            }
            if ($endDateFilter) {
                $whereClauses[] = "DATE(ts.start_time) <= :endDate";
                $params[':endDate'] = $endDateFilter;
            }

            if ($minPriceFilter) {
                $whereClauses[] = "ts.price >= :minPrice";
                $params[':minPrice'] = $minPriceFilter;
            }
            if ($maxPriceFilter) {
                $whereClauses[] = "ts.price <= :maxPrice";
                $params[':maxPrice'] = $maxPriceFilter;
            }

            if (!empty($whereClauses)) {
                $query .= " WHERE " . implode(" AND ", $whereClauses);
            }

            $query .= " GROUP BY ts.id";

            switch ($sortFilter) {
                case 'dateEarliest':
                    $query .= " ORDER BY ts.start_time ASC";
                    break;
                case 'dateLatest':
                    $query .= " ORDER BY ts.start_time DESC";
                    break;
                case 'priceL2H':
                    $query .= " ORDER BY ts.price ASC";
                    break;
                case 'priceH2L':
                    $query .= " ORDER BY ts.price DESC";
                    break;
                default:
                    $query .= " ORDER BY ts.start_time ASC";
                    break;
            }

            $query .= " LIMIT 20";

            $stmt = $db->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            $sessionsFound = false;
            
            while ($session = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $sessionsFound = true;
                $subjects = $session['subjects'] ? explode(',', $session['subjects']) : [];
                $subjectList = $subjects ? htmlspecialchars(implode(', ', $subjects)) : 'General Tutoring';
                
                $startTime = new DateTime($session['start_time']);
                $endTime = new DateTime($session['end_time']);
                
                $formattedDate = $startTime->format('D, M j, Y');
                $formattedTime = $startTime->format('g:i A') . ' - ' . $endTime->format('g:i A');
                
                $rating = $session['tutor_rating'] ? number_format($session['tutor_rating'], 1) : 'Not rated yet';
                $imagePath = "../images/sessions/{$session['session_photo']}";
                $defaultImage = "../images/sessions/default.jpg";
                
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
                        " . number_format($session['price'], 2) . "€
                        <button onclick=\"viewSession({$session['session_id']})\">View Details</button>
                    </div>
                </div>
                ";
            }
            
            if (!$sessionsFound) {
                echo "<div class='error'>No sessions found matching your criteria.</div>";
            }
            
        } catch (PDOException $e) {
            echo "<div class='error'>Error loading sessions: " . htmlspecialchars($e->getMessage()) . "</div>";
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
            const minPrice = document.getElementById('minPrice').value;
            const maxPrice = document.getElementById('maxPrice').value;
            const sort = document.getElementById('sort').value;
            
            let queryParams = [];
            if (subject !== 'clear') queryParams.push(`subject=${subject}`);
            if (startDate) queryParams.push(`startDate=${startDate}`);
            if (endDate) queryParams.push(`endDate=${endDate}`);
            if (minPrice) queryParams.push(`minPrice=${minPrice}`);
            if (maxPrice) queryParams.push(`maxPrice=${maxPrice}`);
            if (sort !== 'clear') queryParams.push(`sort=${sort}`);
            
            window.location.search = queryParams.length ? `?${queryParams.join('&')}` : '';
        });

        document.addEventListener('DOMContentLoaded', function() {
            loadHeader();
            
            if (!document.getElementById('startDate').value) {
                const today = new Date();
                document.getElementById('startDate').valueAsDate = today;
            }
            if (!document.getElementById('endDate').value) {
                const nextMonth = new Date();
                nextMonth.setDate(new Date(document.getElementById('startDate').valueAsDate).getDate() + 30);
                document.getElementById('endDate').valueAsDate = nextMonth;
            }
            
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
    <script type="module" src="/public/js/header.js"></script>
</body>
</html>