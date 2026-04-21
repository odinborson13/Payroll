<?php
require_once "db_config.php";

// DEFAULT ADMIN CREDENTIALS
$username = "admin";
$password = "admin123"; // you can change this

// HASH PASSWORD
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// CHECK IF ADMIN ALREADY EXISTS
$check = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "⚠️ Admin account already exists!";
    exit;
}

// INSERT ADMIN
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "✅ Admin account created successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<br>⚠️ IMPORTANT: Delete setup_admin.php after running!";
} else {
    echo "❌ Error creating admin.";
}
?>