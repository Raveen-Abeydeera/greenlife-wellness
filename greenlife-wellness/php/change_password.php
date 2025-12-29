<?php
session_start();
require_once __DIR__ . '/config.php'; // adjust path if needed
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$cur = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (empty($cur) || empty($new) || empty($confirm)) {
    echo json_encode(['status'=>'error','message'=>'All fields required']);
    exit;
}
if ($new !== $confirm) {
    echo json_encode(['status'=>'error','message'=>'New passwords do not match']);
    exit;
}

// Add password complexity check
if (strlen($new) < 8) {
    echo json_encode(['status'=>'error','message'=>'Password must be at least 8 characters long']);
    exit;
}
if (!preg_match('/[A-Z]/', $new)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one uppercase letter']);
    exit;
}
if (!preg_match('/[a-z]/', $new)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one lowercase letter']);
    exit;
}
if (!preg_match('/[0-9]/', $new)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one number']);
    exit;
}
if (!preg_match('/[^A-Za-z0-9]/', $new)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one special character']);
    exit;
}

// fetch current password hash
$stmt = $conn->prepare('SELECT password FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($hash);
if (!$stmt->fetch()) {
    echo json_encode(['status'=>'error','message'=>'User not found']);
    $stmt->close();
    exit;
}
$stmt->close();

if (!password_verify($cur, $hash)) {
    echo json_encode(['status'=>'error','message'=>'Current password is incorrect']);
    exit;
}

$new_hash = password_hash($new, PASSWORD_DEFAULT);
$stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
$stmt->bind_param('si', $new_hash, $user_id);
if ($stmt->execute()) {
    echo json_encode(['status'=>'success','message'=>'Password changed']);
} else {
    echo json_encode(['status'=>'error','message'=>'Database error: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
