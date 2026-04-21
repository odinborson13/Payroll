<?php
session_start();
require_once "../db_config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login/login.php");
    exit;
}

$employee_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* =======================
   GET EMPLOYEE
======================= */
$stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();

if (!$employee) {
    die("Employee not found.");
}

/* =======================
   AUTO HANDLE PAY PERIOD (FIXED)
======================= */
$period_result = $conn->query("SELECT period_id FROM payroll_periods ORDER BY period_id DESC LIMIT 1");
$period = $period_result->fetch_assoc();

if (!$period) {
    // AUTO CREATE CURRENT MONTH PERIOD
    $start = date("Y-m-01");
    $end = date("Y-m-t");

    $insert_period = $conn->prepare("
        INSERT INTO payroll_periods (start_date, end_date)
        VALUES (?, ?)
    ");
    $insert_period->bind_param("ss", $start, $end);
    $insert_period->execute();

    $period_id = $insert_period->insert_id;
} else {
    $period_id = $period['period_id'];
}

/* =======================
   HANDLE FORM SUBMIT
======================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $base_salary = (float)$_POST['base_salary'];
    $allowances = (float)$_POST['allowances'];
    $bonuses = (float)$_POST['bonuses'];
    $overtime_hours = (float)$_POST['overtime_hours'];
    $incentives = (float)$_POST['incentives'];

    $late_minutes = (float)$_POST['late_minutes'];
    $absent_days = (float)$_POST['absent_days'];
    $undertime_minutes = (float)$_POST['undertime_minutes'];

    $start = $_POST['period_start'];
    $end = $_POST['period_end'];

    /* =======================
       PAYROLL FORMULA
    ======================= */

    $days = (strtotime($end) - strtotime($start)) / 86400 + 1;
    if ($days <= 0) {
        die("Invalid date range.");
    }

    $daily = $base_salary / $days;
    $hourly = $daily / 8;
    $minute = $hourly / 60;

    $overtime_pay = $overtime_hours * ($hourly * 1.25);

    $gross = $base_salary + $allowances + $bonuses + $overtime_pay + $incentives;

    $sss = $gross * 0.04;
    $pagibig = $gross * 0.04;
    $philhealth = $gross * 0.04;
    $gsis = $gross * 0.09;

    /* TAX */
    if ($gross <= 20833) {
        $tax = 0;
    } elseif ($gross <= 33332) {
        $tax = ($gross - 20833) * 0.15;
    } elseif ($gross <= 66666) {
        $tax = (($gross - 33333) * 0.20) + 1875;
    } elseif ($gross <= 166666) {
        $tax = (($gross - 66666) * 0.25) + 8541.80;
    } else {
        $tax = (($gross - 166666) * 0.30) + 40841.80;
    }

    $late = $late_minutes * $minute;
    $absent = $absent_days * $daily;
    $undertime = $undertime_minutes * $minute;

    $total_deductions = $sss + $pagibig + $philhealth + $gsis + $tax + $late + $absent + $undertime;

    $net = $gross - $total_deductions;

    /* =======================
       INSERT PAYSLIP
    ======================= */
    $stmt = $conn->prepare("
        INSERT INTO payslips 
        (employee_id, period_id, base_salary, allowances, bonuses, overtime_hours, incentives, gross_pay, total_deductions, net_pay)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iidddddddd",
        $employee_id,
        $period_id,
        $base_salary,
        $allowances,
        $bonuses,
        $overtime_hours,
        $incentives,
        $gross,
        $total_deductions,
        $net
    );

    $stmt->execute();
    $payslip_id = $stmt->insert_id;

    /* =======================
       INSERT DEDUCTIONS
    ======================= */
    $stmt = $conn->prepare("
        INSERT INTO deductions
        (payslip_id, sss, pagibig, philhealth, gsis, withholding_tax, late, absences, undertime, total_deductions)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iddddddddd",
        $payslip_id,
        $sss,
        $pagibig,
        $philhealth,
        $gsis,
        $tax,
        $late,
        $absent,
        $undertime,
        $total_deductions
    );

    $stmt->execute();

    header("Location: payslip.php?id=" . $payslip_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Payslip - Payroll System</title>
    <link rel="stylesheet" href="styles/create.css">
</head>
<body>

<!-- HEADER -->
<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="container">

    <!-- EMPLOYEE INFO -->
    <div class="info-section">
        <div class="info-row">

            <div class="info">
                <strong>Employee Name</strong>
                <span><?php echo htmlspecialchars($employee['full_name']); ?></span>
            </div>

            <div class="info">
                <strong>Employee ID</strong>
                <span><?php echo htmlspecialchars($employee['employee_number']); ?></span>
            </div>

        </div>
    </div>

    <!-- FORM (UNCHANGED STRUCTURE) -->
    <form method="POST">

        <div class="form-grid">

            <!-- LEFT -->
            <div class="form-column">

                <div class="input-group">
                    <label>Period Start Date</label>
                    <input type="date" name="period_start" required>
                </div>

                <div class="input-group">
                    <label>Period End Date</label>
                    <input type="date" name="period_end" required>
                </div>

                <div class="input-group">
                    <label>Base Salary</label>
                    <input type="number" name="base_salary" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Allowances</label>
                    <input type="number" name="allowances" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Bonuses</label>
                    <input type="number" name="bonuses" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Overtime Hours</label>
                    <input type="number" name="overtime_hours" step="0.5" min="0">
                </div>

                <div class="input-group">
                    <label>Incentives</label>
                    <input type="number" name="incentives" step="0.01" min="0">
                </div>

            </div>

            <!-- RIGHT -->
            <div class="form-column">

                <div class="input-group">
                    <label>Total Minutes Late</label>
                    <input type="number" name="late_minutes" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Total Days Absent</label>
                    <input type="number" name="absent_days" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Total Minutes Undertime</label>
                    <input type="number" name="undertime_minutes" step="0.01" min="0">
                </div>

            </div>

        </div>

        <!-- ACTION -->
        <div class="action-bar">
            <button type="reset" class="btn btn-danger">Clear</button>
            <button type="button" class="btn btn-secondary" onclick="window.history.back()">Back</button>
            <button type="submit" class="btn btn-primary">Create Payslip</button>
        </div>

    </form>

</div>

</body>
</html>