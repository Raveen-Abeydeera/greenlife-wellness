<?php
session_start();
header('Content-Type: application/json');
include_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'error'=>'POST required']); exit; }
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) { echo json_encode(['success'=>false,'error'=>'Invalid CSRF']); exit; }
$id = intval($_POST['id'] ?? 0);
$name = $_POST['name'] ?? '';
$duration = intval($_POST['duration_weeks'] ?? 0);
$price = floatval($_POST['price'] ?? 0);
$description = $_POST['description'] ?? '';
if ($id<=0) { echo json_encode(['success'=>false,'error'=>'Invalid id']); exit; }
$stmt = $conn->prepare('UPDATE wellness_programs SET name=?, duration_weeks=?, price=?, description=? WHERE id=?');
$stmt->bind_param('sidsi', $name, $duration, $price, $description, $id);
$ok = $stmt->execute();
if ($ok) { echo json_encode(['success'=>true]); } else { echo json_encode(['success'=>false,'error'=>$conn->error]); }
