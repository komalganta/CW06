<?php
require "db.php";
$msg = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO employees (emp_name, job_name, salary, hire_date, department_id, department_name) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsis", $_POST['emp_name'], $_POST['job_name'], $_POST['salary'], $_POST['hire_date'], $_POST['department_id'], $_POST['department_name']);

    if ($stmt->execute()) {
        $msg = "Success! Employee added (ID: " . $stmt->insert_id . ")";
        $status = "success";
    } else {
        $msg = "Error: " . $stmt->error;
        $status = "error";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee Demo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="demo-page">
    <div class="demo-shell">
        <div class="demo-card">
            <h2 class="demo-title">Add Employee</h2>

            <?php if ($msg): ?>
                <div class="demo-msg <?= $status ?>"><?= $msg ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="demo-grid">
                    <div class="demo-field"><label>Name</label><input type="text" name="emp_name" class="demo-input" required></div>
                    <div class="demo-field"><label>Job Title</label><input type="text" name="job_name" class="demo-input" required></div>
                    <div class="demo-field"><label>Salary</label><input type="number" step="0.01" name="salary" class="demo-input" required></div>
                    <div class="demo-field"><label>Hire Date</label><input type="date" name="hire_date" class="demo-input" required></div>
                    <div class="demo-field"><label>Dept ID</label><input type="number" name="department_id" class="demo-input" required></div>
                    <div class="demo-field"><label>Dept Name</label><input type="text" name="department_name" class="demo-input" required></div>
                </div>
                <div class="demo-actions" style="align-items: center;">
                    <button type="submit" class="demo-btn">Save Record</button>
                    <a href="read_employees.php" class="demo-link" style="margin-left: 15px;">View Records</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
