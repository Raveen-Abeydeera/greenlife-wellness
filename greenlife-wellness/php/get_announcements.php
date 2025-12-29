<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/pdo.php';

try {
    $stmt = $pdo->query("SELECT id, title, message, DATE_FORMAT(created_at, '%Y-%m-%d') as created_at FROM announcements WHERE target_audience IN ('all','clients') ORDER BY created_at DESC LIMIT 10");
    $ann = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status'=>'success','announcements'=>$ann]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'DB error']);
}
