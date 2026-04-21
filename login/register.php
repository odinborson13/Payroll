<?php
require_once "../db_config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $empId = trim($_POST['empId']);
    $fullName = trim($_POST['fullName']);
    $department = $_POST['department'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    /* ================= VALIDATION ================= */
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match";
    } else {

        // CHECK EXISTING USER
        $check = $conn->prepare("SELECT * FROM employees WHERE employee_number = ?");
        $check->bind_param("s", $empId);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Employee ID already exists";
        } else {

            /* ================= SAVE ================= */
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO employees (employee_number, full_name, department, password)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("ssss", $empId, $fullName, $department, $hashed_password);

            if ($stmt->execute()) {
                $success = "Account created successfully! You can now login.";
            } else {
                $error = "Error creating account";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Payroll System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">
    <header>
        <div class="icon">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h2>Create Account</h2>
        <p>Register as a new employee</p>
    </header>

    <main>
        <?php if ($error): ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color:green; text-align:center;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Employee ID</label>
                <input type="text" name="empId" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullName" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department" required>
                    <option value="">Select Department</option>
                    <option>Accounting</option>
                    <option>HR</option>
                    <option>IT</option>
                    <option>Janitorial</option>
                    <option>Legal</option>
                    <option>Logistics</option>
                    <option>Operations</option>
                    <option>Sales</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirmPassword" required>
            </div>

            <button type="submit">Create Account</button>

            <p class="note">
                Already have an account?
                <a href="login.php">Sign in here</a>
            </p>
        </form>
    </main>
</div>

</body>
</html>