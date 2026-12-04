
<?php
session_start();
require_once "config.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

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

$name = $employee["name"];
$address = $employee["address"];
$salary = $employee["salary"];

// Process updated information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token)) {
        http_response_code(403);
        exit("Invalid request.");
    }

    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $salary = trim($_POST["salary"]);

    // Validate input
    if ($name === "" || $address === "" || $salary === "") {
        $error = "Please complete all fields.";
    } elseif (!is_numeric($salary) || $salary < 0 || $salary > 99999999.99) {
        $error = "Please enter a valid salary.";
    } elseif (strlen($name) > 100 || strlen($address) > 255) {
        $error = "Name or address is too long.";
    } else {

        // Update employee record
        $sql = "UPDATE employees
                SET name = ?, address = ?, salary = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssdi", $name, $address, $salary, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Unable to update employee.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Employee | Alphonse Office</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body class="form-page">

    <header class="form-topbar">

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

    <main class="form-layout">

        <div class="form-intro">

            <span class="profile-tag">EMPLOYEE DIRECTORY / EDIT RECORD</span>

            <h1>Update employee <em>details.</em></h1>

            <p>Make changes to the employee's information and save the updated record.</p>

        </div>

        <div class="form-card">

            <div class="form-card-head">

                <div>
                    <h2>Edit Employee</h2>
                    <p>Employee ID: #<?= (int)$id ?></p>
                </div>

                <div class="form-card-icon">
                    ✎
                </div>

            </div>

            <?php if ($error !== ""): ?>
                <div class="form-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="update.php?id=<?= (int)$id ?>">

            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <label for="name" class="field-label">FULL NAME</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-input"
                    value="<?= htmlspecialchars($name) ?>"
                    maxlength="100"
                    placeholder="Enter employee's full name"
                    required
                >

                <label for="address" class="field-label">HOME ADDRESS</label>

                <textarea
                    id="address"
                    name="address"
                    class="form-textarea"
                    maxlength="255"
                    placeholder="Enter employee's address"
                    required><?= htmlspecialchars($address) ?></textarea>

                <label for="salary" class="field-label">MONTHLY SALARY ($)</label>

                <div class="money-input">
                    <span>$</span>

                    <input
                        type="number"
                        id="salary"
                        name="salary"
                        value="<?= htmlspecialchars((string)$salary) ?>"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        placeholder="0.00"
                        required
                    >
                </div>

                <div class="form-actions">

                    <a href="index.php" class="form-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="form-submit">
                        Save Changes →
                    </button>

                </div>

            </form>

            <div class="secure-caption">
                ◈ Changes will be saved to your employee database.
            </div>

        </div>

    </main>

    <footer class="profile-page-footer">
        © <?= date("Y") ?> Alphonse Office. Employee Management System.
    </footer>

</body>
</html>
