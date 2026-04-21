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
        <h3>Welcome, Employee Name!</h3>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h4>Employee ID</h4>
            <h2>123-456</h2>
        </div>

        <div class="card">
            <h4>Latest Pay</h4>
            <h2>₱20,000</h2>
        </div>

        <div class="card">
            <h4>Latest Deduction</h4>
            <h2>₱2,000</h2>
        </div>

        <div class="card">
            <h4>Latest Payroll Date</h4>
            <h2>Dec 30, 2025</h2>
        </div>

    </div>

    <!-- RECENT HEADER -->
    <div class="section-header">
        <h3>Recent Payslips</h3>
        <button class="view-all" onclick="window.location.href='payslip_list.php'">View All Payslips</button>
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
            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

                        <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>
            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>

            <tr>
                <td>Dec 30, 2025</td>
                <td>₱20,000</td>
                <td>₱2,000</td>
                <td><button class="btn" onclick="window.location.href='payslip.php'">View</button></td>
            </tr>
        </tbody>

    </table>

</div>

</body>
</html>