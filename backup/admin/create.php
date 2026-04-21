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
                <span>Estelle Darcy</span>
            </div>

            <div class="info">
                <strong>Employee ID</strong>
                <span>012345</span>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <form method="POST" action="create_payslip.php">
        <div class="form-grid">

            <!-- LEFT COLUMN - EARNINGS -->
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
                    <input type="number" name="base_salary" placeholder="0.00" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Allowances</label>
                    <input type="number" name="allowances" placeholder="0.00" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Bonuses</label>
                    <input type="number" name="bonuses" placeholder="0.00" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Overtimes (Hours)</label>
                    <input type="number" name="overtime_hours" placeholder="0.00" step="0.5" min="0">
                </div>

                <div class="input-group">
                    <label>Incentives</label>
                    <input type="number" name="incentives" placeholder="0.00" step="0.01" min="0">
                </div>
            </div>

            <!-- RIGHT COLUMN - DEDUCTIONS -->
            <div class="form-column">

                <div class="input-group">
                    <label>Total Minutes Late</label>
                    <input type="number" name="late_deduction" placeholder="0.00" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Total Days Absent</label>
                    <input type="number" name="absence_deduction" placeholder="0.00" step="0.01" min="0">
                </div>

                <div class="input-group">
                    <label>Total Minutes Undertime</label>
                    <input type="number" name="undertime_deduction" placeholder="0.00" step="0.01" min="0">
                </div>
            </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="action-bar">
            <button type="reset" class="btn btn-danger">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/>
                </svg>
                Clear
            </button>
            <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 11H7.83l5.59-5.59L12 3l-9 9 9 9 1.41-1.41L7.83 13H19v-2z"/>
                </svg>
                Back
            </button>
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                Create Payslip
            </button>
        </div>
    </form>

</div>

</body>
</html>