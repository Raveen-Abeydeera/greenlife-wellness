<?php
session_start();
header('Content-Type: application/json');
include_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'error'=>'POST required']); exit; }
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) { echo json_encode(['success'=>false,'error'=>'Invalid CSRF']); exit; }
$id = intval($_POST['id'] ?? 0);
$day = intval($_POST['day_of_week'] ?? 0);
$start = $_POST['start_time'] ?? '';
$end = $_POST['end_time'] ?? '';
if ($id<=0) { echo json_encode(['success'=>false,'error'=>'Invalid id']); exit; }
$stmt = $conn->prepare('UPDATE therapist_availability SET day_of_week=?, start_time=?, end_time=? WHERE id=?');
$stmt->bind_param('issi', $day, $start, $end, $id);
$ok = $stmt->execute();
if ($ok) { echo json_encode(['success'=>true]); } else { echo json_encode(['success'=>false,'error'=>$conn->error]); }
