<?php
session_start();
require_once "../db_config.php";

/*
    TODO: Replace this with session after login system is ready
*/
$employee_id = $_SESSION['employee_id'] ?? 1;

/* -----------------------------
   GET EMPLOYEE INFO (SAFE)
------------------------------*/
$stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

/* -----------------------------
   GET LATEST PAYSLIP
------------------------------*/
$stmt = $conn->prepare("
    SELECT * 
    FROM payslips 
    WHERE employee_id = ? 
    ORDER BY payslip_id DESC 
    LIMIT 1
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$latest = $stmt->get_result()->fetch_assoc();

/* -----------------------------
   GET RECENT PAYSLIPS
------------------------------*/
$stmt = $conn->prepare("
    SELECT * 
    FROM payslips 
    WHERE employee_id = ? 
    ORDER BY payslip_id DESC 
    LIMIT 5
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$recent = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="container">

    <!-- WELCOME -->
    <div class="welcome">
        <h3>
            Welcome, <?= htmlspecialchars($emp['full_name'] ?? 'Employee') ?>!
        </h3>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h4>Employee ID</h4>
            <h2><?= htmlspecialchars($emp['employee_number'] ?? 'N/A') ?></h2>
        </div>

        <div class="card">
            <h4>Latest Pay</h4>
            <h2>₱<?= number_format($latest['net_pay'] ?? 0, 2) ?></h2>
        </div>

        <div class="card">
            <h4>Total Deductions</h4>
            <h2>₱<?= number_format($latest['total_deductions'] ?? 0, 2) ?></h2>
        </div>

        <div class="card">
            <h4>Latest Payroll Date</h4>
            <h2>
                <?= !empty($latest['created_at']) 
                    ? date("M d, Y", strtotime($latest['created_at'])) 
                    : "N/A" ?>
            </h2>
        </div>

    </div>

    <!-- RECENT HEADER -->
    <div class="section-header">
        <h3>Recent Payslips</h3>
        <button class="view-all" onclick="window.location.href='payslip_list.php'">
            View All Payslips
        </button>
    </div>

    <!-- TABLE -->
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Gross Pay</th>
                <th>Total Deductions</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($recent->num_rows > 0): ?>
            <?php while ($row = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?= date("M d, Y", strtotime($row['created_at'])) ?></td>
                    <td>₱<?= number_format($row['gross_pay'], 2) ?></td>
                    <td>₱<?= number_format($row['total_deductions'], 2) ?></td>
                    <td>
                        <a href="payslip.php?id=<?= $row['payslip_id'] ?>">
                            <button class="btn">View</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No payslips found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>