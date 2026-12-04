
<?php
session_start();
require_once "config.php";

$error = "";

// Validate employee ID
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

mysqli_stmt_close($stmt);

if (!$employee) {
    header("Location: error.php");
    exit;
}

// Generate security token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Process deletion after confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid request.");
    }

    $sql = "DELETE FROM employees WHERE id = ?";

    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        unset($_SESSION["csrf_token"]);
        header("Location: index.php");
        exit;
    } else {
        $error = "Unable to delete employee.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Employee | Alphonse Office</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body class="delete-page">

    <header class="delete-header">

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

    <main class="delete-main">

        <div class="delete-heading">

            <span class="profile-tag">EMPLOYEE DIRECTORY / REMOVE RECORD</span>

            <h1>Remove <em>employee.</em></h1>

            <p>Review this action carefully before continuing.</p>

        </div>

        <div class="delete-card">

            <div class="delete-icon">!</div>

            <span class="delete-warning">CONFIRMATION REQUIRED</span>

            <h2>Are you sure?</h2>

            <p class="delete-description">
                You are about to permanently remove
                <strong><?= htmlspecialchars($employee["name"]) ?></strong>
                from the Alphonse Office employee directory.
            </p>

            <div class="delete-employee-info">

                <span>EMPLOYEE RECORD</span>

                <strong><?= htmlspecialchars($employee["name"]) ?></strong>

                <small>Employee #<?= (int)$employee["id"] ?></small>

            </div>

            <div class="delete-notice">
                <span>⚠</span>
                This action cannot be undone. The employee record will be permanently deleted.
            </div>

            <?php if ($error !== ""): ?>
                <div class="delete-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="delete.php?id=<?= (int)$id ?>">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
                >

                <div class="delete-actions">

                    <a href="index.php" class="delete-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="delete-btn">
                        Delete Employee
                    </button>

                </div>

            </form>

            <div class="delete-footer">
                ◈ Alphonse Office Employee Management System
            </div>

        </div>

    </main>

    <footer class="profile-page-footer">
        © <?= date("Y") ?> Alphonse Office. All rights reserved.
    </footer>

</body>
</html>
