<?php
session_start();
require 'db_connect.php';
if(!isset($_SESSION['user_id'])) exit('Not logged in');

$name = $_POST['name'];
$phone = $_POST['phone'];
$region = $_POST['location_region'] ?? '';
$province = $_POST['location_province'] ?? '';
$city = $_POST['location_city'] ?? '';
$barangay = $_POST['location_barangay'] ?? '';

$stmt = $conn->prepare("INSERT INTO emergency_contacts (name,phone,location_region,location_province,location_city,location_barangay) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("ssssss",$name,$phone,$region,$province,$city,$barangay);
if($stmt->execute()) echo "Contact added successfully"; else echo "Error adding contact";
$stmt->close();
?>
