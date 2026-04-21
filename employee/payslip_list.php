<?php
session_start();
require_once "../db_config.php";

/* -----------------------------
   EMPLOYEE ID (TEMP / SESSION READY)
------------------------------*/
$employee_id = $_SESSION['employee_id'] ?? 1;

/* -----------------------------
   GET EMPLOYEE INFO (SAFE)
------------------------------*/
$stmt = $conn->prepare("
    SELECT * FROM employees WHERE employee_id = ?
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

/* STOP IF NOT FOUND */
if (!$emp) {
    die("Employee not found");
}

/* -----------------------------
   GET ALL PAYSLIPS
------------------------------*/
$stmt = $conn->prepare("
    SELECT payslip_id, created_at
    FROM payslips
    WHERE employee_id = ?
    ORDER BY payslip_id DESC
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$payslips = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip List</title>
    <link rel="stylesheet" href="styles/payslip_list.css">
</head>
<body>

<!-- TOPBAR -->
<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">
        Payroll System
    </h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">
        Logout
    </button>
</header>

<div class="container">

    <!-- EMPLOYEE INFO -->
    <div class="info-section">
        <div class="info-row">

            <div class="info">
                <strong>Employee Name</strong>
                <span><?= htmlspecialchars($emp['full_name']) ?></span>
            </div>

            <div class="info">
                <strong>Employee ID</strong>
                <span><?= htmlspecialchars($emp['employee_number']) ?></span>
            </div>

        </div>
    </div>

    <!-- HEADER -->
    <div class="filter-section">
        <h3>All Payslips</h3>
    </div>

    <!-- GRID -->
    <div class="payslip-grid">

        <?php if ($payslips->num_rows > 0): ?>
            <?php while ($row = $payslips->fetch_assoc()): ?>
                <button class="pill"
                    onclick="window.location.href='payslip.php?id=<?= $row['payslip_id'] ?>'">

                    <?= date("M d, Y", strtotime($row['created_at'])) ?>

                </button>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No payslips found.</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>