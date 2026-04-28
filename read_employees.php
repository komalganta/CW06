<?php
require "db.php";
$result = $conn->query("SELECT emp_id, emp_name, job_name, salary, hire_date, department_name FROM employees ORDER BY emp_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Employees</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: rgba(15, 23, 42, 0.45);
            border-radius: 10px;
            overflow: hidden;
        }
        .data-table th, .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--demo-border);
        }
        .data-table th {
            background: rgba(255, 255, 255, 0.05);
            font-weight: 600;
            color: var(--demo-accent);
        }
        .data-table tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body class="demo-page">
    <div class="demo-shell">
        <div class="demo-card">
            <h2 class="demo-title">Employee Directory</h2>
            <p class="demo-subtitle">Showing <?= $result->num_rows ?> total records.</p>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Job Title</th>
                        <th>Dept</th>
                        <th>Hire Date</th>
                        <th>Salary</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['emp_id'] ?></td>
                        <td><?= htmlspecialchars($row['emp_name']) ?></td>
                        <td><?= htmlspecialchars($row['job_name']) ?></td>
                        <td><?= htmlspecialchars($row['department_name']) ?></td>
                        <td><?= $row['hire_date'] ?></td>
                        <td>$<?= number_format($row['salary'], 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="demo-actions" style="margin-top: 1.5rem;">
                <a href="employee_demo.php" class="demo-btn" style="text-decoration: none;">+ Add New Employee</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
