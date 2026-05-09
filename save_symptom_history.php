<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(403);
    exit("Unauthorized");
}

$user_id = $_SESSION['user_id'];
$symptoms_text = $_POST['symptoms'] ?? '';
$detected_symptoms = $_POST['detected_symptoms'] ?? '';
$related_conditions = $_POST['related_conditions'] ?? '';

if($symptoms_text){
    $stmt = $conn->prepare("INSERT INTO symptom_history 
        (user_id, symptoms_text, detected_symptoms, related_conditions) VALUES (?,?,?,?)");
    $stmt->bind_param("isss", $user_id, $symptoms_text, $detected_symptoms, $related_conditions);
    $stmt->execute();
    $stmt->close();
    echo "Saved";
}else{
    echo "No symptoms provided";
}
