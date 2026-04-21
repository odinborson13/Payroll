<?php
session_start();
require_once "../db_config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* ======================
   GET PAYSLIP + EMPLOYEE
====================== */
$stmt = $conn->prepare("
    SELECT p.*, e.full_name, e.employee_number, e.department
    FROM payslips p
    JOIN employees e ON p.employee_id = e.employee_id
    WHERE p.payslip_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Payslip not found.");
}

/* ======================
   GET DEDUCTIONS
====================== */
$stmt = $conn->prepare("SELECT * FROM deductions WHERE payslip_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ded = $stmt->get_result()->fetch_assoc();

/* SAFE VALUES (prevents broken UI) */
function v($val) {
    return $val ?? 0;
}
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
<header class="payslip-header">
    <div class="payslip-title">
        <h1>Payslip</h1>
    </div>

    <div class="payslip-meta">
        <div class="meta-row">
            <span class="label">Employee</span>
            <span class="value"><?= htmlspecialchars($data['full_name']) ?></span>
        </div>

        <div class="meta-row">
            <span class="label">Employee ID</span>
            <span class="value"><?= htmlspecialchars($data['employee_number']) ?></span>
        </div>

        <div class="meta-row">
            <span class="label">Department</span>
            <span class="value"><?= htmlspecialchars($data['department']) ?></span>
        </div>
    </div>
</header>

<!-- EARNINGS -->
<div class="section">
    <div class="section-title"><span>Earnings</span></div>

    <div class="item-row"><span class="label">Base Salary</span><span class="value">₱<?= number_format(v($data['base_salary']),2) ?></span></div>
    <div class="item-row"><span class="label">Allowances</span><span class="value">₱<?= number_format(v($data['allowances']),2) ?></span></div>
    <div class="item-row"><span class="label">Bonuses</span><span class="value">₱<?= number_format(v($data['bonuses']),2) ?></span></div>
    <div class="item-row"><span class="label">Overtime Hours</span><span class="value"><?= v($data['overtime_hours']) ?></span></div>
    <div class="item-row"><span class="label">Incentives</span><span class="value">₱<?= number_format(v($data['incentives']),2) ?></span></div>

    <div class="item-row total-row">
        <span class="label">Gross Pay</span>
        <span class="value">₱<?= number_format(v($data['gross_pay']),2) ?></span>
    </div>
</div>

<!-- DEDUCTIONS -->
<div class="section">
    <div class="section-title"><span>Deductions</span></div>

    <?php if ($ded): ?>
        <div class="item-row"><span class="label">SSS</span><span class="value">₱<?= number_format(v($ded['sss']),2) ?></span></div>
        <div class="item-row"><span class="label">Pag-IBIG</span><span class="value">₱<?= number_format(v($ded['pagibig']),2) ?></span></div>
        <div class="item-row"><span class="label">PhilHealth</span><span class="value">₱<?= number_format(v($ded['philhealth']),2) ?></span></div>
        <div class="item-row"><span class="label">GSIS</span><span class="value">₱<?= number_format(v($ded['gsis']),2) ?></span></div>
        <div class="item-row"><span class="label">Tax</span><span class="value">₱<?= number_format(v($ded['withholding_tax']),2) ?></span></div>
        <div class="item-row"><span class="label">Late</span><span class="value">₱<?= number_format(v($ded['late']),2) ?></span></div>
        <div class="item-row"><span class="label">Absences</span><span class="value">₱<?= number_format(v($ded['absences']),2) ?></span></div>
        <div class="item-row"><span class="label">Undertime</span><span class="value">₱<?= number_format(v($ded['undertime']),2) ?></span></div>
    <?php else: ?>
        <div class="item-row">
            <span class="label">No deductions found</span>
            <span class="value">₱0.00</span>
        </div>
    <?php endif; ?>

    <div class="item-row total-row">
        <span class="label">Total Deductions</span>
        <span class="value">₱<?= number_format(v($data['total_deductions']),2) ?></span>
    </div>
</div>

<!-- NET PAY -->
<div class="section net-section">
    <div class="section-title"><span>Net Pay</span></div>

    <div class="item-row net-pay">
        <span class="label">Net Pay</span>
        <span class="value">₱<?= number_format(v($data['net_pay']),2) ?></span>
    </div>
</div>
</div>

</div>
</div>

</body>
</html>