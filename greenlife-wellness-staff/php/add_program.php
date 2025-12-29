<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST required']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$duration_weeks = intval($_POST['duration_weeks'] ?? 0);
$price = floatval($_POST['price'] ?? 0);

if (!$name) {
    http_response_code(400);
    echo json_encode(['error' => 'Program name is required']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO programs (name, description, duration_weeks, price) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssid", $name, $description, $duration_weeks, $price);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'program_id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'DB error: ' . $conn->error]);
}
?>