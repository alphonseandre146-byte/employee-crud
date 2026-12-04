
<?php
require_once "config.php";

// Validate the employee ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: error.php");
    exit;
}

// Retrieve employee information
$sql = "SELECT * FROM employees WHERE id = ?";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$employee = mysqli_fetch_assoc($result);

// Check whether employee exists
if (!$employee) {
    header("Location: error.php");
    exit;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Profile | Alphonse Office</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body class="profile-page">

    <header class="profile-header">

        <a href="index.php" class="profile-brand">
            <span class="profile-logo">A</span>

            <span>
                <strong>ALPHONSE</strong>
                <small>OFFICE SYSTEMS</small>
            </span>
        </a>

        <a href="index.php" class="profile-back">
            ← Back to Dashboard
        </a>

    </header>

    <main class="profile-main">

        <div class="profile-heading">
            <span class="profile-tag">EMPLOYEE DIRECTORY / PROFILE</span>

            <h1>Employee <em>profile.</em></h1>

            <p>View employee information and account details.</p>
        </div>

        <div class="employee-profile">

            <div class="profile-top">

                <div class="profile-avatar">
                    <?= htmlspecialchars(mb_strtoupper(mb_substr($employee["name"], 0, 1))) ?>
                </div>

                <div class="profile-name">
                    <span class="profile-status">
                        <span></span> REGISTERED EMPLOYEE
                    </span>

                    <h2><?= htmlspecialchars($employee["name"]) ?></h2>

                    <p>Employee #<?= (int)$employee["id"] ?></p>
                </div>

            </div>

            <div class="profile-divider"></div>

            <div class="profile-details">

                <div class="detail-item">
                    <label>FULL NAME</label>
                    <p><?= htmlspecialchars($employee["name"]) ?></p>
                </div>

                <div class="detail-item">
                    <label>HOME ADDRESS</label>
                    <p><?= htmlspecialchars($employee["address"]) ?></p>
                </div>

                <div class="detail-item">
                    <label>MONTHLY SALARY</label>
                    <p class="profile-salary">
                        $<?= number_format((float)$employee["salary"], 2) ?>
                    </p>
                </div>

                <div class="detail-item">
                    <label>EMPLOYEE ID</label>
                    <p>#<?= (int)$employee["id"] ?></p>
                </div>

            </div>

            <div class="profile-actions">

                <a href="index.php" class="profile-cancel">
                    Back to Directory
                </a>

                <a href="update.php?id=<?= (int)$employee["id"] ?>" class="profile-edit">
                    Edit Profile <span>→</span>
                </a>

            </div>

            <div class="profile-footer">
                <span>◈</span>
                Employee information stored in Alphonse Office.
            </div>

        </div>

    </main>

    <footer class="profile-page-footer">
        © <?= date("Y") ?> Alphonse Office. Employee Management System.
    </footer>

</body>
</html>
