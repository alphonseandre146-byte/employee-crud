
<?php
require_once "config.php";

$result = mysqli_query($link, "SELECT * FROM employees");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Office</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">
            <span class="logo-icon">L.</span>

            <div>
                <h1> office<span>.</span></h1>
                <p>EMPLOYEE MANAGEMENT SYSTEM</p>
            </div>
        </div>

        <div class="header-status">
            <span class="status-dot"></span>
            System Online
        </div>
    </header>

    <main>

        <div class="welcome">
            <p class="welcome-label">MANAGEMENT DASHBOARD</p>
            <h2>Employee Directory<span>.</span></h2>
            <p class="subtitle">
                Manage your team, view employee information and keep everything organized.
            </p>
        </div>

        <div class="dashboard-heading">

            <div>
                <h3>All Employees</h3>
                <p>Your company's employee records</p>
            </div>

            <a href="create.php" class="btn">
                <span>+</span> Add Employee
            </a>

        </div>

        <div class="table-container">

            <div class="table-top">
                <span>EMPLOYEE RECORDS</span>

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search employees..."
                >
            </div>

            <table id="employeeTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>EMPLOYEE NAME</th>
                        <th>ADDRESS</th>
                        <th>SALARY</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {

                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                        <tr>
                            <td>
                                <span class="employee-id">
                                    #<?php echo (int)$row["id"]; ?>
                                </span>
                            </td>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($row["name"]); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["address"]); ?>
                            </td>

                            <td class="salary">
                                $<?php echo number_format((float)$row["salary"], 2); ?>
                            </td>

                            <td class="actions">

                                <a class="view" href="read.php?id=<?php echo (int)$row["id"]; ?>">
                                    View
                                </a>

                                <a class="edit" href="update.php?id=<?php echo (int)$row["id"]; ?>">
                                    Edit
                                </a>

                                <a class="delete"
                                   href="delete.php?id=<?php echo (int)$row["id"]; ?>"
                                   onclick="return confirm('Are you sure you want to delete this employee?')">
                                    Delete
                                </a>

                            </td>
                        </tr>

                    <?php
                        }

                    } else {
                    ?>

                        <tr>
                            <td colspan="5" class="empty">
                                No employees found. Add your first employee to get started.
                            </td>
                        </tr>

                    <?php
                    }
                    ?>

                </tbody>

            </table>

        </div>

        <footer>
            <p>© 2026  Office. Employee Management System.</p>
            <p>Designed with <span>♥</span> and powered by PHP & MySQL.</p>
        </footer>

    </main>

    <script>

        const searchInput = document.getElementById("searchInput");

        searchInput.addEventListener("keyup", function() {

            let filter = searchInput.value.toLowerCase();

            let rows = document.querySelectorAll("#employeeTable tbody tr");

            rows.forEach(function(row) {

                let text = row.textContent.toLowerCase();

                row.style.display = text.includes(filter) ? "" : "none";

            });

        });

    </script>

</body>
</html>
