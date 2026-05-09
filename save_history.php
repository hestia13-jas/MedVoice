<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$input_text = $_POST['input_text'] ?? "";
$detected_symptoms = $_POST['detected_symptoms'] ?? "[]";
$top_diseases = $_POST['top_diseases'] ?? "[]";

$stmt = $conn->prepare("
    INSERT INTO history (user_id, input_text, detected_symptoms, top_diseases, created_at)
    VALUES (?, ?, ?, ?, NOW())
");
$stmt->bind_param("isss", $user_id, $input_text, $detected_symptoms, $top_diseases);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
