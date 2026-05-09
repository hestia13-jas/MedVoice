<?php
require 'db_connect.php';
if (!isset($_POST['id'])) exit;
$id = (int)$_POST['id'];
$stmt = $conn->prepare("UPDATE users SET archived = 0 WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
echo "success";
