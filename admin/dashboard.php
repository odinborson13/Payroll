<?php
session_start();
require_once "../db_config.php";

// 🔒 PROTECT PAGE
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login/login.php");
    exit;
}

// 📊 TOTAL EMPLOYEES
$totalEmployees = $conn->query("SELECT COUNT(*) as total FROM employees")->fetch_assoc()['total'];

// 💰 TOTAL GROSS PAY
$totalGross = $conn->query("SELECT SUM(gross_pay) as total FROM payslips")->fetch_assoc()['total'] ?? 0;

// 📉 TOTAL DEDUCTIONS
$totalDeduction = $conn->query("SELECT SUM(total_deductions) as total FROM payslips")->fetch_assoc()['total'] ?? 0;

// 📅 LATEST PAYROLL DATE
$latest = $conn->query("SELECT MAX(created_at) as latest FROM payslips")->fetch_assoc()['latest'];

// 👥 RECENT EMPLOYEES
$employees = $conn->query("SELECT * FROM employees LIMIT 6");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="container">

<div class="welcome">
    <h3>Admin Dashboard</h3>
</div>

<div class="cards">
    <div class="card">
        <h4>Total Employees</h4>
        <h2><?php echo $totalEmployees; ?></h2>
    </div>

    <div class="card">
        <h4>Total Gross Pay</h4>
        <h2>₱<?php echo number_format($totalGross, 2); ?></h2>
    </div>

    <div class="card">
        <h4>Total Gross Deduction</h4>
        <h2>₱<?php echo number_format($totalDeduction, 2); ?></h2>
    </div>

    <div class="card">
        <h4>Latest Payroll Date</h4>
        <h2><?php echo $latest ? date("M d, Y", strtotime($latest)) : "N/A"; ?></h2>
    </div>
</div>

<div class="section-header">
    <h3>Employees</h3>
    <button class="view-all" onclick="window.location.href='employees.php'">View All Employees</button>
</div>

<table class="table">
<thead>
<tr>
<th>Employee Number</th>
<th>Employee Name</th>
<th>Department</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = $employees->fetch_assoc()): ?>
<tr>
<td><?php echo $row['employee_number']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['department']; ?></td>
<td>
    <button class="btn" onclick="window.location.href='payslip_list.php?id=<?php echo $row['employee_id']; ?>'">
        View
    </button>
</td>
</tr>
<?php endwhile; ?>
</tbody>

</table>

</div>
</body>
</html>