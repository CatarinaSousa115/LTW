<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/pages/login.php"); 
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EUREKA</title>
    <link href="tutee/style/index.css" rel="stylesheet">
    <link href="tutee/style/header.css" rel="stylesheet" />
</head>

<body>
    <div id="header-placeholder"></div>

    <script>
        fetch('/tutee/pages/header.html')
            .then(res => res.text())
            .then(data => {
                document.getElementById('header-placeholder').innerHTML = data;

                const script = document.createElement('script');
                script.src = 'js/header.js';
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

   <h1>Welcome Page to be done...</h1>


</body>

</html>