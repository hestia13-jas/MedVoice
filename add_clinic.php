<?php
session_start();
require 'db_connect.php';
if(!isset($_SESSION['user_id'])) exit('Not logged in');

$name = $_POST['clinic_name'];
$type = $_POST['type'];
$location = $_POST['location'] ?? '';
$barangay = $_POST['barangay'] ?? '';

$stmt = $conn->prepare("INSERT INTO clinics (clinic_name,type,location,barangay) VALUES (?,?,?,?)");
$stmt->bind_param("ssss",$name,$type,$location,$barangay);
if($stmt->execute()) echo "Clinic added successfully"; else echo "Error adding clinic";
$stmt->close();
?>
    