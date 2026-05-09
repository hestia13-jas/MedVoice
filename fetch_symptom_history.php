<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(403);
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, date_diagnosed, symptoms_text, detected_symptoms, related_conditions 
                        FROM symptom_history WHERE user_id=? ORDER BY date_diagnosed DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
