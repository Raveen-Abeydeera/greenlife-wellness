<?php
session_start();
header('Content-Type: application/json');
include_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'error'=>'POST required']); exit; }
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) { echo json_encode(['success'=>false,'error'=>'Invalid CSRF']); exit; }
$id = intval($_POST['id'] ?? 0);
$content = $_POST['content'] ?? '';
if ($id<=0) { echo json_encode(['success'=>false,'error'=>'Invalid id']); exit; }
$stmt = $conn->prepare('UPDATE client_notes SET content=? WHERE id=?');
$stmt->bind_param('si', $content, $id);
$ok = $stmt->execute();
if ($ok) { echo json_encode(['success'=>true]); } else { echo json_encode(['success'=>false,'error'=>$conn->error]); }
