<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip List - Payroll System</title>
    <link rel="stylesheet" href="styles/payslip_list.css">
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
                <span>Estelle Darcy</span>
            </div>

            <div class="info">
                <strong>Employee ID</strong>
                <span>012345</span>
            </div>
        </div>
    </div>

    <!-- FILTER ROW -->
    <div class="filter-section">
        <h3>All Payslips</h3>

        <div class="filters">
            <label>
                Filter by Month:
                <input type="month" id="monthFilter">
            </label>

            <label>
                Filter by Year:
                <input type="number" id="yearFilter" placeholder="2025" min="2020" max="2030">
            </label>
        </div>
    </div>

    <button class="btn" onclick="window.location.href='create.php'">+ Create a Pay Slip</button>

    <!-- PAYSLIP GRID -->
    <div class="payslip-grid" id="payslipGrid">

        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>
        <button class="pill" onclick="window.location.href='payslip.php'">Dec 30, 2025</button>

    </div>

    <!-- PAGINATION -->
    <div class="pagination">
        <button onclick="previousPage()">← Previous</button>
        <span class="active">1</span>
        <span>2</span>
        <span>3</span>
        <button onclick="nextPage()">Next →</button>
    </div>

</div>

</body>
</html>