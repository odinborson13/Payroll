<?php
$host = "localhost";
$user = "root";        // default XAMPP user
$pass = "";            // default is empty
$db   = "payroll_system";

// CREATE CONNECTION
$conn = new mysqli($host, $user, $pass, $db);

// CHECK CONNECTION
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// OPTIONAL: SET TIMEZONE (for Philippines)
date_default_timezone_set("Asia/Manila");
?>