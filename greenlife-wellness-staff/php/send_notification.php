<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    http_response_code(405); 
    echo json_encode(['error' => 'POST required']); 
    exit; 
}

$title = $_POST['title'] ?? '';
$message = $_POST['message'] ?? '';
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (!$title || !$message || !$user_id) { 
    http_response_code(400); 
    echo json_encode(['error' => 'title, message, user_id required']); 
    exit; 
}

$stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
$stmt->bind_param("iss", $user_id, $title, $message);

if ($stmt->execute()) {
    echo json_encode(['ok' => true, 'notification_id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'DB error']);
}
?>