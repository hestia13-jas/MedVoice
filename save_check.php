<?php
// save_check.php
session_start();
require 'db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

$user_id = $_SESSION['user_id'];
$input_text = isset($data['input_text']) ? $data['input_text'] : '';
$detected_symptoms = isset($data['detected_symptoms']) ? json_encode($data['detected_symptoms']) : json_encode([]);
$top_diseases = isset($data['top_diseases']) ? json_encode($data['top_diseases']) : json_encode([]);

$saved_auto = isset($data['saved_auto']) && $data['saved_auto'] ? 1 : 0;

$stmt = $conn->prepare("INSERT INTO symptom_checks (user_id, input_text, detected_symptoms, top_diseases, saved_auto) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'DB prepare failed']);
    exit;
}
$stmt->bind_param('isssi', $user_id, $input_text, $detected_symptoms, $top_diseases, $saved_auto);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'DB execute failed']);
}
$stmt->close();
?>
