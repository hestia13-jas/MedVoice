<?php
header("Content-Type: application/json");

$query = strtolower($_POST['query'] ?? '');
$response = "I'm sorry, I don't have information about that yet.";

if (strpos($query, 'fever') !== false) {
  $response = "For fever, rest well, stay hydrated, and take paracetamol if needed. Consult a doctor if it persists.";
} elseif (strpos($query, 'headache') !== false) {
  $response = "Headaches may be due to stress or dehydration. Drink water and take a short rest.";
} elseif (strpos($query, 'clinic') !== false) {
  $response = "You can visit the nearest clinic or healthcare center for a check-up.";
} elseif (strpos($query, 'emergency') !== false) {
  $response = "In an emergency, call 911 or proceed to the nearest hospital immediately.";
} elseif (strpos($query, 'tip') !== false || strpos($query, 'health') !== false) {
  $response = "Maintain a balanced diet, exercise regularly, and get enough sleep for good health.";
}

echo json_encode(["reply" => $response]);
