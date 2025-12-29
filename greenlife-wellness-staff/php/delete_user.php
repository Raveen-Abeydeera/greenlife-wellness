<?php
session_start();
header('Content-Type: application/json');
include_once 'config.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$csrf = $_POST['csrf_token'] ?? '';

if (isset($_SESSION['csrf_token']) && !hash_equals($_SESSION['csrf_token'], $csrf)) {
    echo json_encode(['success'=>false,'error'=>'Invalid CSRF token']);
    exit;
}

if ($id <= 0) {
    echo json_encode(['success'=>false,'error'=>'Invalid id']);
    exit;
}

// If user is a therapist, remove therapist record first
$stmt = $conn->prepare("DELETE FROM therapists WHERE user_id = ?");
if ($stmt) {
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

// Delete user
$stmt2 = $conn->prepare("DELETE FROM users WHERE id = ?");
if (!$stmt2) {
    echo json_encode(['success'=>false,'error'=>$conn->error]);
    exit;
}
$stmt2->bind_param('i', $id);
$ok = $stmt2->execute();
if ($ok) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>'DB error']);
}
