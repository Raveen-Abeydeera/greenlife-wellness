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

$stmt = $conn->prepare("DELETE FROM therapist_availability WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success'=>false,'error'=>$conn->error]);
    exit;
}
$stmt->bind_param('i', $id);
$ok = $stmt->execute();
if ($ok) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>'DB error']);
}
