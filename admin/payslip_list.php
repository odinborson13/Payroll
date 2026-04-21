<?php
session_start();
require_once "../db_config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login/login.php");
    exit;
}

$employee_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($employee_id <= 0) {
    die("Invalid Employee ID.");
}

/* =======================
   GET EMPLOYEE INFO
======================= */
$stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if (!$employee) {
    die("Employee not found.");
}

/* =======================
   GET PAYSLIPS
======================= */
$stmt = $conn->prepare("SELECT * FROM payslips WHERE employee_id = ? ORDER BY created_at DESC");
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

<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="container">

<div class="info-section">
    <div class="info-row">

        <div class="info">
            <strong>Employee Name</strong>
            <span><?= htmlspecialchars($employee['full_name']) ?></span>
        </div>

        <div class="info">
            <strong>Employee ID</strong>
            <span><?= htmlspecialchars($employee['employee_number']) ?></span>
        </div>

    </div>
</div>

<h3>All Payslips</h3>

<button class="btn"
onclick="window.location.href='create.php?id=<?= $employee_id ?>'">
+ Create a Pay Slip
</button>

<div class="payslip-grid">

<?php if ($payslips->num_rows > 0): ?>
    <?php while ($row = $payslips->fetch_assoc()): ?>
        <button class="pill"
        onclick="window.location.href='payslip.php?id=<?= $row['payslip_id'] ?>'">
            <?= date("M d, Y", strtotime($row['created_at'])) ?>
        </button>
    <?php endwhile; ?>
<?php else: ?>
    <p class="none-message">No payslips found for this employee.</p>
<?php endif; ?>

</div>

</div>

</body>
</html>