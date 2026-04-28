<?php
require "db.php";
$msg = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("UPDATE employees SET salary = ? WHERE emp_id = ?");
    $stmt->bind_param("di", $_POST['salary'], $_POST['emp_id']);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $msg = "Success! Salary updated.";
            $status = "success";
        } else {
            $msg = "No changes made or ID not found.";
            $status = "error";
        }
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
    <title>Update Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="demo-page">
    <div class="demo-shell">
        <div class="demo-card">
            <h2 class="demo-title">Update Salary</h2>
            <?php if ($msg): ?>
                <div class="demo-msg <?= $status ?>"><?= $msg ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="demo-grid">
                    <div class="demo-field">
                        <label>Employee ID</label>
                        <input type="number" name="emp_id" class="demo-input" required>
                    </div>
                    <div class="demo-field">
                        <label>New Salary</label>
                        <input type="number" step="0.01" name="salary" class="demo-input" required>
                    </div>
                </div>
                <div class="demo-actions" style="margin-top: 15px;">
                    <button type="submit" class="demo-btn">Update Record</button>
                    <a href="read_employees.php" class="demo-link" style="margin-left: 15px; align-self: center;">View Records</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
