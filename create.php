
<?php
session_start();
require_once "config.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";

$name = "";
$address = "";
$salary = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid request.");
    }

    $name = trim($_POST["name"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $salary = trim($_POST["salary"] ?? "");

    if ($name === "" || $address === "" || $salary === "") {

        $error = "Please complete all fields.";

    } elseif (!is_numeric($salary) || $salary < 0 || $salary > 99999999.99) {

        $error = "Please enter a valid salary.";

    } elseif (strlen($name) > 100 || strlen($address) > 255) {

        $error = "Name or address is too long.";

    } else {

        $sql = "INSERT INTO employees (name, address, salary)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($link, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "ssd", $name, $address, $salary);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Something went wrong. Please try again.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Database connection error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Employee | Little Office</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="create-page">

    <header>

        <div class="logo">
            <span class="logo-icon">L.</span>

            <div>
                <h1>little office<span>.</span></h1>
                <p>EMPLOYEE MANAGEMENT SYSTEM</p>
            </div>
        </div>

        <a href="index.php" class="back-dashboard">
            ← Back to Dashboard
        </a>

    </header>

    <main>

        <div class="create-intro">

            <p class="create-tag">TEAM MANAGEMENT / NEW RECORD</p>

            <h2>Every great team<br>starts with <span>people.</span></h2>

            <p class="create-description">
                Bring someone new to the team. Enter their details below
                to create a new employee record.
            </p>

        </div>

        <div class="create-card">

            <div class="card-top">

                <div>
                    <p class="card-label">NEW EMPLOYEE</p>
                    <h3>Employee Details</h3>
                    <p class="card-description">
                        Please provide the employee's information.
                    </p>
                </div>

                <div class="card-symbol">✦</div>

            </div>

            <div class="card-divider"></div>

            <?php if ($error !== ""): ?>

                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="create.php">

            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <div class="create-field">

                    <label for="name">FULL NAME</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="e.g. John Smith"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($name); ?>"
                        required
                    >

                </div>

                <div class="create-field">

                    <label for="address">HOME ADDRESS</label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter the employee's full address"
                        maxlength="255"
                        required
                    ><?php echo htmlspecialchars($address); ?></textarea>

                </div>

                <div class="create-field">

                    <label for="salary">MONTHLY SALARY</label>

                    <div class="salary-input">
                        <span>$</span>

                        <input
                            type="number"
                            id="salary"
                            name="salary"
                            placeholder="0.00"
                            min="0"
                            max="99999999.99"
                            step="0.01"
                            value="<?php echo htmlspecialchars($salary); ?>"
                            required
                        >
                    </div>

                </div>

                <div class="create-divider"></div>

                <div class="create-actions">

                    <a href="index.php" class="create-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="create-submit">
                        Create Employee <span>→</span>
                    </button>

                </div>

                <p class="secure-note">
                    ✦ &nbsp; Employee information is stored securely in your database.
                </p>

            </form>

        </div>

        <footer class="create-footer">
            <p>© 2026 Little Office. All rights reserved.</p>
            <p>Made for better team management.</p>
        </footer>

    </main>

</body>
</html>
