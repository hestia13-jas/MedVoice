<?php
$servername = "localhost";
$username = "root"; // change if needed
$password = "";     // change if you set one
$dbname = "medihelp";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
