<?php
session_start();
require_once "../db_config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $empId = trim($_POST['empId']);
    $password = $_POST['password'];

    /* ================= ADMIN LOGIN ================= */
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $empId);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        header("Location: ../admin/dashboard.php");
        exit;
    }

    /* ================= EMPLOYEE LOGIN ================= */
    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_number = ?");
    $stmt->bind_param("s", $empId);
    $stmt->execute();
    $employee = $stmt->get_result()->fetch_assoc();

    if ($employee && password_verify($password, $employee['password'])) {
        $_SESSION['employee_id'] = $employee['employee_id'];
        header("Location: ../employee/dashboard.php");
        exit;
    }

    $error = "Invalid Employee ID or Password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Payroll System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">
    <header>
        <div class="icon">
            <i class="fa-solid fa-user"></i>
        </div>
        <h2>Welcome Back</h2>
        <p>Sign in to your account</p>
    </header>

    <main>
        <?php if ($error): ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Employee ID</label>
                <input type="text" name="empId" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit">Sign In</button>

            <p class="note">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>
        </form>
    </main>
</div>

</body>
</html>