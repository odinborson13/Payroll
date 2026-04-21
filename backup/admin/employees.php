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

    <div class="section-header">
        <h3>Employees</h3>
        <input type="text" class="styled-input" placeholder="Search by Employee Number ">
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
                <td><button class="btn" onclick="window.location.href='payslip_list.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip_list.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip_list.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip_list.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip_list.php'">View</button></td>
            </tr>

            <tr>
                <td>123-456</td>
                <td>John Doe</td>
                <td>Accounting</td>
                <td><button class="btn" onclick="window.location.href='payslip_list.php'">View</button></td>
            </tr>

        </tbody>

    </table>

</div>

</body>
</html>