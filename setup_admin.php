<?php
require_once "db_config.php";

// DEFAULT ADMIN CREDENTIALS
$username = "admin";
$password = "admin123";

// MESSAGE VARIABLE
$message = "";

// CHECK IF ADMIN EXISTS
$stmt = $conn->prepare("SELECT admin_id FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $message = "⚠️ Admin account already exists!";
} else {

    // HASH PASSWORD
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // INSERT ADMIN
    $insert = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $insert->bind_param("ss", $username, $hashed_password);

    if ($insert->execute()) {
        $message = "✅ Admin created successfully!<br>
                    Username: <b>admin</b><br>
                    Password: <b>admin123</b><br><br>
                    ⚠️ Please DELETE this file after use.";
    } else {
        $message = "❌ Error creating admin: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        .btn {
            margin-top: 20px;
            padding: 10px 20px;
            background: #2d89ef;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Admin Setup</h2>
    <p><?php echo $message; ?></p>

    <a class="btn" href="login/login.php">Go to Login</a>
</div>

</body>
</html>