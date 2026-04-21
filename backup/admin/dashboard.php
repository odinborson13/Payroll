<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Payroll System</title>
    <link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

<!-- HEADER -->
<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<div class="container">

    <!-- WELCOME -->
    <div class="welcome">
        <h3>Admin Dashboard</h3>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h4>Total Employees</h4>
            <h2>50</h2>
        </div>

        <div class="card">
            <h4>Total Gross Pay </h4>
            <h2>₱150,000</h2>
        </div>

        <div class="card">
            <h4>Total Gross Deduction</h4>
            <h2>₱20,000</h2>
        </div>

        <div class="card">
            <h4>Latest Payroll Date</h4>
            <h2>Dec 30, 2025</h2>
        </div>

    </div>

    <div class="section-header">
        <h3>Employees</h3>
        <button class="view-all" onclick="window.location.href='employees.php'">View All Employees</button>
    </div>

    <!-- TABLE -->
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
            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

        </tbody>

    </table>

</div>

</body>
</html>