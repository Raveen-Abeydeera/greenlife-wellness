<?php
// php/update_appointment.php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/storage.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Not authenticated']); exit; }

$user_id = (int)$_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? null;
$notes = $_POST['notes'] ?? null;
$fields = [];
if ($status !== null) $fields['status'] = $status;
if ($notes !== null) $fields['notes'] = $notes;

if (empty($fields) || $id <= 0) {
    http_response_code(400);
    echo json_encode(['error'=>'Invalid request']);
    exit;
}

// Security: Add user_id to the update to prevent IDOR
$conn = get_conn();
if ($conn) {
    $sets = []; $vals = []; $types = "";
    foreach ($fields as $k=>$v) { $sets[] = "`$k` = ?"; $vals[] = $v; $types .= "s"; }
    $vals[] = $id; $types .= "i";
    $vals[] = $user_id; $types .= "i"; // Add user_id to the query
    
    $sql = "UPDATE appointments SET " . implode(", ", $sets) . " WHERE id = ? AND client_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$vals);
    $ok = $stmt->execute();
} else {
    // Fallback for JSON file storage (less secure, but kept for compatibility)
    $apps = read_json('appointments.json');
    $ok = false;
    foreach ($apps as &$a) {
        if ((int)$a['id'] === $id && (int)$a['client_id'] === $user_id) {
            foreach ($fields as $k=>$v) $a[$k] = $v;
            write_json('appointments.json', $apps);
            $ok = true;
            break;
        }
    }
}

if ($ok) echo json_encode(['success'=>true]); else { http_response_code(500); echo json_encode(['error'=>'Update failed']); }
?>