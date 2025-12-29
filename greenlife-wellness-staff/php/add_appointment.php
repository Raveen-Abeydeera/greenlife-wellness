<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST required']);
    exit;
}

$client_id = intval($_POST['client_id'] ?? 0);
$therapist_id = intval($_POST['therapist_id'] ?? 0);
$service_id = intval($_POST['service_id'] ?? 0);
$date = $_POST['date'] ?? '';

if (!$client_id || !$therapist_id || !$service_id || !$date) {
    http_response_code(400);
    echo json_encode(['error' => 'All fields are required']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO appointments (client_id, therapist_id, service_id, date, status) VALUES (?, ?, ?, ?, 'scheduled')");
$stmt->bind_param("iiis", $client_id, $therapist_id, $service_id, $date);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'appointment_id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'DB error: ' . $conn->error]);
}
?>