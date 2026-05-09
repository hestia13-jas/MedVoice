<?php
require 'db_connect.php';
if(isset($_POST["email"])){
    $email=trim($_POST["email"]);
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo "invalid";
        exit;
    }
    $stmt=$conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    echo $stmt->num_rows>0?"taken":"available";
}
?>
