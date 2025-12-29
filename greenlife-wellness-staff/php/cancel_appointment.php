<?php
session_start();
header('Content-Type: application/json');
include_once 'config.php';

$id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$csrf = $_POST['csrf_token'] ?? '';

// CSRF check
if (isset($_SESSION['csrf_token']) && !hash_equals($_SESSION['csrf_token'], $csrf)) {
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid appointment ID']);
    exit;
}

$stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => $conn->error]);
    exit;
}

$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No rows updated (maybe already cancelled?)']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'DB error: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
exit;
