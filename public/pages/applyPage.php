<?php
session_start();
$loggedIn = false;
$role = '';

if (isset($_SESSION['user_id'])) {
    $db = new SQLite3('../../database/database.db');
    $stmt = $db->prepare('SELECT role FROM User WHERE id = :id');
    $stmt->bindValue(':id', $_SESSION['user_id'], SQLITE3_INTEGER);
    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    $role = $result ? $result['role'] : 'unknown';
    $loggedIn = true;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutors</title>
    <link rel="stylesheet" href="../style/applyPage.css">
    <link rel="stylesheet" href="../style/header.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <div id="header-placeholder"></div>

    <div class="tutor-wrapper">
        <div id="Welcome">
            <img src="../images/apply/onlineTutor.jpg" alt="onlineTutor" id="onlineTutor">
            <div id="text">
                <header>
                    <h1>Become a Tutor</h1>
                </header>
                <p> We're seeking dedicated, experienced, and approachable tutors who are passionate about education and
                    committed to helping students reach their full potential.</p>
                <p> If this is you, apply now! </p>
                <a href="#" id="applyBtn"> Apply Now </a>
            </div>

        </div>
    </div>
    <div id="body">
        <section class="why-us">
            <h2>Why Tutor With EUREKA</h2>
            <ul class="features-list">
                <li><strong>Teach from anywhere</strong> — 100% remote with a flexible schedule</li>
                <li><strong>Grow your earnings</strong> — Set your rates and work as much as you want</li>
                <li><strong>Focus on teaching</strong> — We handle admin, marketing, and payments</li>
                <li><strong>Connect with real students</strong> — Active demand across many subjects</li>
            </ul>
        </section>

        <div class="divider-line"></div>

        <section class="how-it-works">
            <h2>How It Works</h2>
            <div class="steps">
                <div class="step">
                    <h3>1. Create a Profile</h3>
                    <p>Tell us about your experience and teaching style. Add subjects and credentials.</p>
                </div>
                <div class="step">
                    <h3>2. Get Approved</h3>
                    <p>Our team reviews your profile and helps you get set up to start tutoring.</p>
                </div>
                <div class="step">
                    <h3>3. Start Teaching</h3>
                    <p>Students can find and book you directly. You can also apply to tutoring requests.</p>
                </div>
            </div>
        </section>

        <div class="divider-line"></div>

        <section class="faq">
            <h2>FAQs</h2>
            <div class="faq-item">
                <h3>Do I need teaching qualifications?</h3>
                <p>While not mandatory, teaching experience or subject expertise is highly valued.</p>
            </div>
            <div class="faq-item">
                <h3>How do I get paid?</h3>
                <p>Payments are processed securely and regularly through our platform.</p>
            </div>
            <div class="faq-item">
                <h3>What subjects are in demand?</h3>
                <p>Math, science, languages, test prep, and university-level courses are always needed.</p>
            </div>
        </section>



    </div>

    <div class="final-cta">
        <h2>Join Our Tutor Community</h2>
        <p>Start earning, sharing your knowledge, and making a difference — on your terms.</p>
        <a href="/public/pages/login.html" id="applyFinalBtn"> Apply Now </a>

    </div>




    <script>
        fetch('header.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('header-placeholder').innerHTML = data;

                const script = document.createElement('script');
                script.src = '../js/header.js';
                script.onload = () => {
                    if (typeof initHeaderEvents === 'function') {
                        initHeaderEvents();
                    } else {
                        console.error("initHeaderEvents not found!");
                    }
                };
                document.body.appendChild(script);
            })
            .catch(err => console.error("Header load error:", err));
    </script>

<script>
const user = {
    loggedIn: <?= $loggedIn ? 'true' : 'false' ?>,
    role: "<?= $role ?>"
};
</script>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const applyButtons = [document.getElementById('applyBtn'), document.getElementById('applyFinalBtn')];

    applyButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();

            if (!user.loggedIn) {
                window.location.href = '/public/pages/login.php';
            } else if (user.role === 'tutor') {
                alert("You're already a tutor.");
            } else {
                window.location.href = '/public/pages/tutorApplication.html';
            }
        });
    });
});
</script>




</body>

</html>