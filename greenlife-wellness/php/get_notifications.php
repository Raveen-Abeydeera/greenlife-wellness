<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$sql = "SELECT id, title, message, is_read, created_at, appointment_id FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 200";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;

echo json_encode(['status'=>'success','notifications'=>$rows]);

$stmt->close();
$conn->close();
