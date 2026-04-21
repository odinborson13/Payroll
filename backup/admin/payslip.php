<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Payslip</title>
    <link rel="stylesheet" href="styles/payslip.css">
</head>
<body>

<!-- TOPBAR -->
<header class="topbar">
    <h2 onclick="window.location.href='dashboard.php'" title="Go to Dashboard">Payroll System</h2>
    <button class="logout" onclick="window.location.href='../login/login.php'">Logout</button>
</header>

<!-- NAVIGATION -->
<nav class="nav-bar">
    <button class="back-btn" onclick="window.location.href='payslip_list.php'">
        <span>←</span> Back
    </button>
    <div class="breadcrumb">
        <span>Payslips</span> / <span>Estelle Darcy</span> / <span>May 2030</span>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="wrapper">
    <div class="container">

        <!-- PAYSLIP HEADER -->
        <header class="payslip-header">
            <div class="payslip-title">
                <h1>Payslip</h1>
            </div>
            <div class="payslip-meta">
                <div class="meta-row">
                    <span class="label">Period</span>
                    <span class="value">May 1 - 31, 2030</span>
                </div>
                <div class="meta-row">
                    <span class="label">Employee</span>
                    <span class="value">Estelle Darcy</span>
                </div>
                <div class="meta-row">
                    <span class="label">Employee ID</span>
                    <span class="value">123-456</span>
                </div>
                <div class="meta-row">
                    <span class="label">Department</span>
                    <span class="value">Accounting</span>
                </div>
            </div>
        </header>

        <!-- EARNINGS SECTION -->
        <div class="section">
            <div class="section-title">
                <span>Earnings</span>
            </div>
            <div class="item-row"><span class="label">Base Salary</span><span class="value">₱20,000.00</span></div>
            <div class="item-row"><span class="label">Allowances</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">Bonuses</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">Overtime Pay</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">Incentives</span><span class="value">₱2,000.00</span></div>
            <div class="item-row total-row">
                <span class="label">Total Earnings</span>
                <span class="value">₱28,000.00</span>
            </div>
        </div>

        <!-- DEDUCTIONS SECTION -->
        <div class="section">
            <div class="section-title">
                <span>Deductions</span>
            </div>
            <div class="item-row"><span class="label">SSS Contribution</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">Pag-IBIG Contribution</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">PhilHealth Contribution</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">GSIS Contribution</span><span class="label">₱2,000.00</span></div>
            <div class="item-row"><span class="label">Withholding Tax</span><span class="value">₱2,000.00</span></div>
            <div class="item-row"><span class="label">Late Deduction</span><span class="value">₱4,000.00</span></div>
            <div class="item-row"><span class="label">Absences</span><span class="value">₱4,000.00</span></div>
            <div class="item-row"><span class="label">Undertime</span><span class="value">₱4,000.00</span></div>
            <div class="item-row total-row">
                <span class="label">Total Deductions</span>
                <span class="value">₱18,000.00</span>
            </div>
        </div>

        <!-- NET PAY SECTION -->
        <div class="section net-section">
            <div class="section-title">
                <span>Net Pay</span>
            </div>
            <div class="item-row net-pay">
                <span class="label">Total Net Pay</span>
                <span class="value">₱10,000.00</span>
            </div>
        </div>

        <!-- SUMMARY STRIP -->
        <div class="summary-strip">
            <div class="summary-item">
                <div class="label">Gross Pay</div>
                <div class="value">₱28,000</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Deductions</div>
                <div class="value">₱18,000</div>
            </div>
            <div class="summary-item">
                <div class="label">Net Pay</div>
                <div class="value">₱10,000</div>
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="action-bar">
            <button class="btn btn-primary" onclick="printPayslip()">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M6 9V2h12v7H6zm10-5H8v3h8V4zM6 18h12v4H6v-4zm14-9H4c-1.1 0-2 .9-2 2v6h4v4h16v-4h4v-6c0-1.1-.9-2-2-2z"/>
                </svg>
                Print Payslip
            </button>
        </div>

    </div>
</div>

</body>
</html>