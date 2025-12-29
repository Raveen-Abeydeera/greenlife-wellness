<?php
// php/respond_inquiry.php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/storage.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
if (empty($_SESSION['client_id'])) { http_response_code(401); echo json_encode(['error'=>'Not authenticated']); exit; }

$inquiry_id = $_POST['inquiry_id'] ?? null;
$message = trim($_POST['message'] ?? '');
if (empty($message)) { http_response_code(400); echo json_encode(['error'=>'Message required']); exit; }

// default recipient (admin) - adjust if you have site admin id
$admin_id = 7; // based on your SQL dump there's an admin with id 7
$msg = [
    'sender_id' => intval($_SESSION['client_id']),
    'receiver_id' => $admin_id,
    'message' => $message,
    'is_read' => 0,
    'created_at' => date('Y-m-d H:i:s')
];
$ok = add_message($msg);
if ($ok) echo json_encode(['success'=>true]); else { http_response_code(500); echo json_encode(['error'=>'Failed to send']); }
