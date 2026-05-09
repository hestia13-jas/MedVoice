<?php
// fetch_clinics.php
header('Content-Type: application/json; charset=utf-8');
require 'db_connect.php';

// Basic safety: ensure db object exists
if (!isset($conn)) {
    http_response_code(500);
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, clinic_name, type, location, barangay FROM clinics ORDER BY clinic_name ASC";
$result = $conn->query($sql);

$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Optionally sanitize output (frontend also uses escaping)
        $data[] = [
            'id' => (int)$row['id'],
            'clinic_name' => $row['clinic_name'],
            'type' => $row['type'],
            'location' => $row['location'],
            'barangay' => $row['barangay']
        ];
    }
}

// Always return valid JSON array
echo json_encode($data);
