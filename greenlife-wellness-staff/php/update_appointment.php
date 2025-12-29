<?php
session_start();
header('Content-Type: application/json');
include_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'error'=>'POST required']); exit; }
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) { echo json_encode(['success'=>false,'error'=>'Invalid CSRF']); exit; }
$id = intval($_POST['id'] ?? 0);
$date = $_POST['date'] ?? '';
$status = $_POST['status'] ?? '';
$notes = $_POST['notes'] ?? '';
if ($id<=0) { echo json_encode(['success'=>false,'error'=>'Invalid id']); exit; }
$stmt = $conn->prepare('UPDATE appointments SET date=?, status=?, notes=? WHERE id=?');
$stmt->bind_param('sssi', $date, $status, $notes, $id);
$ok = $stmt->execute();
if ($ok) { echo json_encode(['success'=>true]); } else { echo json_encode(['success'=>false,'error'=>$conn->error]); }
