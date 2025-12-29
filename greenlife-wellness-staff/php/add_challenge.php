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
$reward_points = intval($_POST['reward_points'] ?? 0);

if (!$name) {
    http_response_code(400);
    echo json_encode(['error' => 'Challenge name is required']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO challenges (name, description, reward_points) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $description, $reward_points);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'challenge_id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'DB error: ' . $conn->error]);
}
?>