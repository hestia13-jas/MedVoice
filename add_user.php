<?php
session_start();
require 'db_connect.php';
require 'PHPMailer/PHPMailerAutoload.php'; // optional for email

if(!isset($_SESSION['user_id'])) exit('Not logged in');

$first = $_POST['first_name'];
$last = $_POST['last_name'];
$email = $_POST['email'];
$role = $_POST['role'];

if(!$first || !$last || !$email || !$role) exit('Missing fields');

// Insert user
$stmt = $conn->prepare("INSERT INTO users (first_name,last_name,email,role,password) VALUES (?,?,?,?,?)");
$conn->query("SET @last_id = LAST_INSERT_ID()");
$temp_pass = ''; // we will create after insertion
$hashed = ''; 

if($stmt){
    $stmt->bind_param("sssss",$first,$last,$email,$role,$hashed);
    $stmt->execute();
    $user_id = $stmt->insert_id;
    $temp_pass = "MedVoice@".$user_id;
    $hashed = password_hash($temp_pass,PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET password='$hashed' WHERE id=$user_id");
    $stmt->close();
    // TODO: send email with temp_pass
    echo "User added. Temporary password: $temp_pass";
} else {
    echo "Error adding user";
}
?>
