<?php
session_start();
require_once "../db_config.php";

/* -----------------------------
   VALIDATE INPUT
------------------------------*/
$payslip_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($payslip_id <= 0) {
    die("Invalid Payslip ID");
}

/* -----------------------------
   GET PAYSLIP
------------------------------*/
$stmt = $conn->prepare("
    SELECT p.*, e.full_name, e.employee_number, e.department
    FROM payslips p
    JOIN employees e ON p.employee_id = e.employee_id
    WHERE p.payslip_id = ?
");
$stmt->bind_param("i", $payslip_id);
$stmt->execute();
$payslip = $stmt->get_result()->fetch_assoc();

if (!$payslip) {
    die("Payslip not found");
}

/* -----------------------------
   GET DEDUCTIONS
------------------------------*/
$stmt = $conn->prepare("
    SELECT * FROM deductions WHERE payslip_id = ?
");
$stmt->bind_param("i", $payslip_id);
$stmt->execute();
$ded = $stmt->get_result()->fetch_assoc();

/* DEFAULTS */
$ded = $ded ?? [
    'sss' => 0,
    'pagibig' => 0,
    'philhealth' => 0,
    'gsis' => 0,
    'withholding_tax' => 0,
    'late' => 0,
    'absences' => 0,
    'undertime' => 0
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
    <link rel="stylesheet" href="styles/payslip.css">
</head>
<body>

<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="wrapper">
<div class="container">

<!-- HEADER -->
<div class="payslip-header">
    <h1>EMPLOYEE PAYSLIP</h1>

<div class="meta">
    <div class="meta-row">
        <span class="label">Employee</span>
        <span class="value"><?= htmlspecialchars($payslip['full_name']) ?></span>
    </div>

    <div class="meta-row">
        <span class="label">Employee ID</span>
        <span class="value"><?= htmlspecialchars($payslip['employee_number']) ?></span>
    </div>

    <div class="meta-row">
        <span class="label">Department</span>
        <span class="value"><?= htmlspecialchars($payslip['department']) ?></span>
    </div>

    <div class="meta-row">
        <span class="label">Date</span>
        <span class="value"><?= date("M d, Y", strtotime($payslip['created_at'])) ?></span>
    </div>
</div>
</div>

<!-- EARNINGS -->
<div class="section">
    <div class="section-title"><span>Earnings</span></div>

    <div class="item-row">
        <span class="label">Base Salary</span>
        <span class="value">₱<?= number_format($payslip['base_salary'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Allowances</span>
        <span class="value">₱<?= number_format($payslip['allowances'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Bonuses</span>
        <span class="value">₱<?= number_format($payslip['bonuses'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Overtime Hours</span>
        <span class="value"><?= $payslip['overtime_hours'] ?></span>
    </div>

    <div class="item-row">
        <span class="label">Incentives</span>
        <span class="value">₱<?= number_format($payslip['incentives'], 2) ?></span>
    </div>

    <div class="item-row total-row">
        <span class="label">Gross Pay</span>
        <span class="value">₱<?= number_format($payslip['gross_pay'], 2) ?></span>
    </div>
</div>

<!-- DEDUCTIONS -->
<div class="section">
    <div class="section-title"><span>Deductions</span></div>

    <div class="item-row">
        <span class="label">SSS</span>
        <span class="value">₱<?= number_format($ded['sss'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Pag-IBIG</span>
        <span class="value">₱<?= number_format($ded['pagibig'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">PhilHealth</span>
        <span class="value">₱<?= number_format($ded['philhealth'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">GSIS Contribution</span>
        <span class="value">₱<?= number_format($ded['gsis'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Withholding Tax</span>
        <span class="value">₱<?= number_format($ded['withholding_tax'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Late</span>
        <span class="value">₱<?= number_format($ded['late'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Absences</span>
        <span class="value">₱<?= number_format($ded['absences'], 2) ?></span>
    </div>

    <div class="item-row">
        <span class="label">Undertime</span>
        <span class="value">₱<?= number_format($ded['undertime'], 2) ?></span>
    </div>

    <div class="item-row total-row">
        <span class="label">Total Deductions</span>
        <span class="value">₱<?= number_format($payslip['total_deductions'], 2) ?></span>
    </div>
</div>

<!-- NET PAY -->
<div class="section net-section">
    <div class="section-title"><span>Net Pay</span></div>

    <div class="item-row net-pay">
        <span class="label">Total Net Pay</span>
        <span class="value">₱<?= number_format($payslip['net_pay'], 2) ?></span>
    </div>
</div>

</div>
</div>

</body>
</html>