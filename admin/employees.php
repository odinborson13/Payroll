<?php
session_start();
require_once "../db_config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login/login.php");
    exit;
}

// 🔍 SEARCH
$search = $_GET['search'] ?? "";

if ($search) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_number LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $employees = $stmt->get_result();
} else {
    $employees = $conn->query("SELECT * FROM employees");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employees</title>
<link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="container">

<div class="section-header">
    <h3>Employees</h3>

    <form method="GET">
        <input type="text" name="search" class="styled-input"
               placeholder="Search Employee Number"
               value="<?php echo $search; ?>">
    </form>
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
    <button class="btn"
        onclick="window.location.href='payslip_list.php?id=<?php echo $row['employee_id']; ?>'">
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