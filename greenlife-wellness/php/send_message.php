<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$sender_id = (int)$_SESSION['user_id'];
$receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
$message = trim($_POST['message'] ?? '');

if ($receiver_id <= 0 || $message === '') {
    echo json_encode(['status'=>'error','message'=>'Receiver and message are required']);
    exit;
}

$stmt = $conn->prepare('INSERT INTO messages (sender_id, receiver_id, message, is_read, created_at) VALUES (?, ?, ?, 0, NOW())');
$stmt->bind_param('iis', $sender_id, $receiver_id, $message);
if ($stmt->execute()) {
    echo json_encode(['status'=>'success','message'=>'Message sent']);
} else {
    echo json_encode(['status'=>'error','message'=>'DB error: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
