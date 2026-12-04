
<?php
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Page Not Found | Alphonse Office</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body class="error-page">

    <header class="error-header">

        <a href="index.php" class="profile-brand">
            <span class="profile-logo">A</span>

            <span>
                <strong>ALPHONSE</strong>
                <small>OFFICE SYSTEMS</small>
            </span>
        </a>

        <a href="index.php" class="profile-back">
            ← Dashboard
        </a>

    </header>

    <main class="error-main">

        <div class="error-card">

            <span class="error-tag">SYSTEM MESSAGE / 404</span>

            <div class="error-number">404</div>

            <h1>Oops! <em>Lost in the system.</em></h1>

            <p>
                We couldn't find the page or employee record
                you were looking for.
            </p>

            <p class="error-description">
                The record may have been removed, the address may be incorrect,
                or the page may no longer exist.
            </p>

            <a href="index.php" class="error-home">
                ← Return to Dashboard
            </a>

            <div class="error-footer">
                ◈ Alphonse Office Employee Management System
            </div>

        </div>

    </main>

    <footer class="profile-page-footer">
        © <?= date("Y") ?> Alphonse Office. All rights reserved.
    </footer>

</body>
</html>
