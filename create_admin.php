<?php
require 'db_connect.php';

// Admin credentials
$first_name = "Admin";
$last_name = "Account";
$middle_name = "";
$birthday = "1990-01-01";
$email = "admin@medivoice.com";
$password_plain = "Admin123!"; // password you will use to log in
$role = "admin";
$created_at = date("Y-m-d H:i:s");
$last_login = NULL;

// Hash the password using password_hash (same as registration)
$hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

// Insert into database
$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, middle_name, birthday, email, password, created_at, role, last_login) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssss", $first_name, $last_name, $middle_name, $birthday, $email, $hashed_password, $created_at, $role, $last_login);

if ($stmt->execute()) {
    echo "✅ Admin account created successfully!";
    echo "Email: $email";
    echo "Password: $password_plain";
} else {
    echo "❌ Failed to create admin account: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
